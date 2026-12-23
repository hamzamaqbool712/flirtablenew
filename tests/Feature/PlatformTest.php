<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Payment;
use App\Models\PremiumPackage;
use App\Models\Story;
use App\Models\User;
use App\Services\Checkout;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PlatformTest extends TestCase
{
    use RefreshDatabase;

    public function test_age_confirmation_and_authentication(): void
    {
        Notification::fake();
        $data = ['email' => 'reader@example.test', 'name' => 'Reader', 'password' => 'LeafWriter!2026', 'password_confirmation' => 'LeafWriter!2026'];
        $this->post('/register', $data)->assertSessionHasErrors('adult');
        $this->post('/register', $data + ['adult' => 'on'])->assertRedirect('/complete-profile');
        $this->assertAuthenticated();
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
        $this->post('/login', ['email' => $data['email'], 'password' => $data['password'], 'adult' => 'on'])->assertRedirect('/profile');
        $this->get('/profile')->assertOk()->assertSee('Reader');
        $this->get('/settings')->assertOk();
        $this->post('/settings/profile', ['name' => 'Pen Name', 'username' => 'pen'])->assertSessionHasNoErrors();
        $this->get('/profile')->assertSee('Pen Name');
    }

    public function test_draft_autosave_review_and_private_submission(): void
    {
        $user = User::factory()->create();
        $category = Category::create(['slug' => 'dating', 'name' => 'Dating', 'description' => 'First dates', 'photo' => 'c2']);
        $this->get('/submit-story')->assertRedirect('/login');
        $this->actingAs($user)->get('/submit-story')->assertOk();
        $this->get('/submit-story?simple=1')->assertOk();
        $data = ['title' => 'A day by the sea', 'body' => '<p onclick="bad()">I walked along the beach for a long time until I reached the very last house.</p><script>bad()</script>', 'revision' => 0, 'category_id' => $category->id, 'anonymous' => 'on'];
        $id = $this->postJson('/submit-story', $data + ['action' => 'auto'])->assertOk()->json('id');
        $this->post('/review-story', ['id' => $id, 'revision' => 1])->assertConflict();
        $data['revision'] = 1;
        $data['id'] = $id;
        $this->post('/submit-story', $data + ['action' => 'review', 'consent' => 'on'])->assertRedirect('/review-story?id='.$id);
        $this->get('/review-story?id='.$id)->assertOk()->assertSee('Anonymous')->assertDontSee('bad()');
        $this->get('/preview/'.$id)->assertOk();
        $this->postJson('/submit-story', $data + ['action' => 'auto'])->assertConflict();
        $this->post('/review-story', ['id' => $id, 'revision' => 2])->assertRedirect('/submitted?id='.$id);
        $this->get('/submitted?id='.$id)->assertOk()->assertSee('Pending review');
        $this->get('/submissions')->assertOk()->assertSee('A day by the sea');
        $this->assertDatabaseHas('stories', ['status' => 'pending']);
        $this->assertDatabaseCount('submissions', 1);
        $this->get('/stories/a-day-by-the-sea')->assertNotFound();
        $this->actingAs(User::factory()->create());
        foreach (['/preview/'.$id, '/submit-story?id='.$id, '/review-story?id='.$id, '/submitted?id='.$id] as $url) {
            $this->get($url)->assertForbidden();
        }
        $this->delete('/submissions/'.$id)->assertForbidden();
        $this->postJson('/submit-story', $data + ['action' => 'auto'])->assertForbidden();
    }

    public function test_approved_story_is_age_gated_and_can_be_saved(): void
    {
        $story = Story::factory()->create(['status' => 'published', 'published_at' => now(), 'body' => 'A secret picnic']);
        $url = '/stories/'.$story->slug;
        $this->get($url)->assertOk()->assertDontSee('A secret picnic');
        $this->post('/age', ['adult' => 1]);
        $this->get($url)->assertOk()->assertSee('A secret picnic');
        $this->actingAs(User::factory()->create())->post('/save/'.$story->id)->assertRedirect();
        $this->get('/saved')->assertSee($story->title);
        $this->get($url)->assertOk();
        $this->get('/recent')->assertSee($story->title);
        $this->get('/profile')->assertOk();
        $this->assertDatabaseCount('story_views', 1);
    }

    public function test_premium_content_requires_confirmed_unexpired_access(): void
    {
        $story = Story::factory()->create(['status' => 'published', 'published_at' => now(), 'body' => 'Exclusive chapter', 'premium' => true]);
        $plan = PremiumPackage::create(['name' => 'Starter', 'cents' => 499, 'days' => 7]);
        $url = '/stories/'.$story->slug;
        $this->actingAs(User::factory()->create())->get($url)->assertDontSee('Exclusive chapter')->assertSee('Unlock');
        $this->post('/premium/'.$plan->id, ['cents' => 0, 'status' => 'paid'])->assertRedirect('/premium');
        $payment = Payment::sole();
        $this->assertSame(499, $payment->cents);
        app(Checkout::class)->settle($payment->reference, 499);
        $this->assertDatabaseCount('user_purchases', 1);
        $this->get($url)->assertSee('Exclusive chapter');
        $this->assertDatabaseCount('story_access', 1);
        $this->travel(8)->days();
        $this->get($url)->assertDontSee('Exclusive chapter');
    }

    public function test_moderation_requires_the_reviewed_revision_and_publishes_only_once(): void
    {
        $story = Story::factory()->create(['status' => 'pending', 'revision' => 3]);
        $this->artisan('stories:moderate', ['id' => $story->id, 'decision' => 'publish', '--revision' => 2])->assertFailed();
        $this->assertSame('pending', $story->fresh()->status);
        $this->artisan('stories:moderate', ['id' => $story->id, 'decision' => 'publish', '--revision' => 3])->assertSuccessful();
        $this->get('/stories/'.$story->slug)->assertOk();
    }

    public function test_local_payment_driver_cannot_grant_access_in_production(): void
    {
        $user = User::factory()->create();
        $plan = PremiumPackage::create(['name' => 'Starter', 'cents' => 499, 'days' => 7]);
        $this->app->detectEnvironment(fn () => 'production');
        $this->actingAs($user)->withSession(['_token' => 'test-token'])->post('/premium/'.$plan->id, ['_token' => 'test-token'])->assertNotFound();
        $this->assertDatabaseCount('user_purchases', 0);
        $this->assertDatabaseCount('payments', 0);
    }

    public function test_home_displays_the_featured_collections(): void
    {
        $this->seed();
        $this->get('/')->assertOk()->assertSee('A Trip for Two')->assertSee('One More Night')->assertSee('When Comfort Turns to Something More');
    }
}
