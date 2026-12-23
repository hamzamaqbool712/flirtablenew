<?php

namespace App\Http\Controllers;

use App\Models\ContactProfile;
use App\Models\Interest;
use App\Models\Payment;
use App\Models\Profile;
use App\Models\ProfilePhoto;
use App\Models\SavedProfile;
use App\Models\SavedStory;
use App\Models\Story;
use App\Models\StoryView;
use App\Models\Subscriber;
use App\Models\UserProfile;
use App\Models\UserPurchase;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AccountController extends Controller
{
    private function profileData(): array
    {
        return ['user' => auth()->user()->loadCount(['followers', 'following'])->load(['followers.follower', 'following.followed']), 'profile' => Profile::firstOrCreate(['user_id' => auth()->id()])->refresh(), 'onboardingProfile' => UserProfile::with(['contacts', 'interests'])->firstOrCreate(['user_id' => auth()->id()]), 'current' => UserPurchase::current(auth()->id()), 'savedProfiles' => SavedProfile::with(['profileUser.contactProfile'])->where('user_id', auth()->id())->latest()->get(), 'profilePhotos' => ProfilePhoto::where('user_id', auth()->id())->orderBy('sort_order')->get()];
    }

    public function profile(): View
    {
        $views = StoryView::where('story_views.user_id', auth()->id())->join('stories', 'stories.id', '=', 'story_views.story_id')->where('stories.status', 'published')->whereNull('stories.deleted_at');
        $recent = Story::visible()->with('category')->whereIn('id', (clone $views)->latest('story_views.updated_at')->take(3)->pluck('story_id'))->get();

        return view('profile', $this->profileData() + ['title' => 'My profile', 'recent' => $recent, 'count' => (clone $views)->count(), 'minutes' => (clone $views)->sum('minutes'), 'month' => $views->where('story_views.updated_at', '>=', now()->startOfMonth())->count(), 'saved' => SavedStory::whereUserId(auth()->id())->whereIn('story_id', Story::visible()->select('id'))->count()]);
    }

    public function profilePhoto(ProfilePhoto $photo): StreamedResponse
    {
        abort_unless(auth()->user()?->is_admin || $photo->user_id === auth()->id() || $photo->moderation_status === 'approved', 403);

        return Storage::disk('local')->response($photo->path, null, ['Cache-Control' => 'private, max-age=3600']);
    }

    public function uploadProfilePhoto(Request $request): RedirectResponse
    {
        $data = $request->validate(['photos' => 'required|array|min:1|max:10', 'photos.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120|dimensions:min_width=200,min_height=200,max_width=5000,max_height=5000']);
        $photos = ProfilePhoto::where('user_id', auth()->id())->count();
        $maxPhotos = $this->profilePhotoLimit();
        abort_if($photos + count($data['photos']) > $maxPhotos, 422, "Your current package allows up to {$maxPhotos} profile photo".($maxPhotos === 1 ? '.' : 's.'));
        foreach ($data['photos'] as $photo) {
            ProfilePhoto::create(['user_id' => auth()->id(), 'path' => $photo->store('profile-photos', 'local'), 'sort_order' => $photos, 'is_primary' => $photos === 0]);
            $photos++;
        }

        return back()->with('notice', 'Profile photo(s) uploaded.');
    }

    public function deleteProfilePhoto(ProfilePhoto $photo): RedirectResponse
    {
        abort_unless($photo->user_id === auth()->id(), 403);
        Storage::disk('local')->delete($photo->path);
        $photo->delete();

        return back()->with('notice', 'Profile photo removed.');
    }

    public function makePrimaryProfilePhoto(ProfilePhoto $photo): RedirectResponse
    {
        abort_unless($photo->user_id === auth()->id(), 403);
        DB::transaction(function () use ($photo): void {
            ProfilePhoto::where('user_id', auth()->id())->update(['is_primary' => false]);
            $photo->update(['is_primary' => true]);
        });

        return back()->with('notice', 'Primary profile photo updated.');
    }

    private function profilePhotoLimit(): int
    {
        $purchase = UserPurchase::current(auth()->id());
        $feature = $purchase?->package?->features()
            ->where('package_features.key', 'multiple_profile_photos')
            ->where('package_features.enabled', true)
            ->wherePivot('enabled', true)
            ->first();

        if (! $feature) {
            return 10;
        }

        return min(12, max(2, (int) ($feature->pivot->limit_value ?: 12)));
    }

    public function savedProfiles(): View
    {
        return view('saved-profiles', [
            'title' => 'Saved profiles',
            'savedProfiles' => SavedProfile::with(['profileUser.contactProfile'])
                ->where('user_id', auth()->id())
                ->latest()
                ->get(),
        ]);
    }

    public function settings(): View
    {
        return view('settings', $this->profileData() + ['title' => 'Account settings', 'interests' => Interest::where('active', true)->orderBy('name')->get(), 'payments' => Payment::whereUserId(auth()->id())->latest()->get(),
            'sections' => ['profile' => ['user-round', 'Profile', 'Update your personal information and how you appear on VibeStories.'],
                'notifications' => ['bell', 'Email notifications', 'Choose which updates you want to receive by email.'],
                'privacy' => ['lock', 'Privacy', 'Control how your name appears on stories.'],
                'security' => ['shield-check', 'Security', 'Keep your account safe with a strong password.'],
                'subscription' => ['crown', 'Subscription', 'Manage your premium package, benefits and billing.'],
                'delete' => ['trash', 'Delete account', 'Permanently delete your account and all associated data.']]]);
    }

    public function avatar(): StreamedResponse
    {
        $path = Profile::whereUserId(auth()->id())->value('avatar');
        abort_unless($path, 404);

        return Storage::disk('local')->response($path, null, ['Cache-Control' => 'private,no-store', 'X-Content-Type-Options' => 'nosniff']);
    }

    public function update(Request $request, string $section): RedirectResponse
    {
        $user = $request->user();
        $profile = Profile::firstOrCreate(['user_id' => $user->id]);
        switch ($section) {
            case 'profile':
                $data = $request->validate(['name' => 'required|string|max:60', 'email' => ['nullable', 'email', 'max:190', Rule::unique('users', 'email')->ignore($user->id)], 'username' => ['nullable', 'alpha_dash:ascii', 'max:40', Rule::unique('profiles')->ignore($profile)], 'bio' => 'nullable|string|max:600', 'gender' => 'nullable|in:man,woman', 'gender_preference' => 'nullable|in:men,women,everyone', 'age' => 'nullable|integer|min:18|max:120', 'age_confirmed' => 'nullable|boolean', 'country' => 'nullable|string|max:80', 'city_region' => 'nullable|string|max:120', 'profile_visibility' => 'nullable|in:public,members,private', 'available_to_connect' => 'nullable|boolean', 'show_in_discover' => 'nullable|boolean', 'contact_methods' => 'nullable|array', 'contact_methods.*.value' => 'nullable|string|max:190', 'contact_methods.*.visible' => 'nullable|boolean', 'interest_ids' => 'nullable|array|max:3', 'interest_ids.*' => 'integer|exists:interests,id', 'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048|dimensions:max_width=4000,max_height=4000']);
                if ($request->hasFile('avatar')) {
                    $old = $profile->avatar;
                    $profile->avatar = $request->file('avatar')->store('avatars', 'local');
                    if ($old) {
                        Storage::disk('local')->delete($old);
                    }
                }
                $user->update(array_filter(['name' => $data['name'], 'email' => $data['email'] ?? null], static fn (?string $value): bool => filled($value)));
                $profile->update($request->only('username', 'bio'));
                $onboarding = UserProfile::updateOrCreate(['user_id' => $user->id], array_intersect_key($data, array_flip(['username', 'bio', 'gender', 'gender_preference', 'age', 'age_confirmed', 'country', 'city_region', 'profile_visibility', 'available_to_connect', 'show_in_discover'])) + [
                    'profile_visibility' => $data['profile_visibility'] ?? $user->userProfile?->profile_visibility ?? 'members',
                    'available_to_connect' => $request->boolean('available_to_connect'),
                    'show_in_discover' => $request->boolean('show_in_discover'),
                ]);
                $onboarding->contacts()->delete();
                foreach ($data['contact_methods'] ?? [] as $method => $contact) {
                    if (filled($contact['value'] ?? null)) {
                        $onboarding->contacts()->create(['method' => $method, 'value' => $contact['value'], 'visible' => (bool) ($contact['visible'] ?? false)]);
                    }
                }
                $onboarding->interests()->sync($data['interest_ids'] ?? []);
                $legacyContact = ContactProfile::updateOrCreate(['user_id' => $user->id], [
                    'display_name' => $user->name,
                    'country' => $onboarding->country,
                    'bio' => $onboarding->bio,
                    'show_in_directory' => $onboarding->show_in_discover,
                    'availability_status' => $onboarding->available_to_connect ? 'online' : 'offline',
                ]);
                foreach (['whatsapp', 'phone'] as $method) {
                    $contact = $data['contact_methods'][$method] ?? [];
                    $legacyContact->update([$method.'_enabled' => (bool) ($contact['visible'] ?? false), $method.'_number' => ($contact['visible'] ?? false) ? ($contact['value'] ?? null) : null]);
                }
                break;
            case 'anonymous':
            case 'privacy':
            case 'notifications':
                if ($section === 'notifications') {
                    $request->validate([
                        'updates' => 'nullable|boolean',
                        'email_messages' => 'nullable|boolean',
                        'email_product_updates' => 'nullable|boolean',
                    ]);
                    $profile->update(['updates' => $request->boolean('updates')]);
                    $preferences = $user->userProfile()->firstOrCreate(['user_id' => $user->id])->notification_preferences ?? [];
                    $user->userProfile()->update(['notification_preferences' => array_merge($preferences, [
                        'email_messages' => $request->boolean('email_messages'),
                        'email_product_updates' => $request->boolean('email_product_updates'),
                    ])]);
                } else {
                    $request->validate(['anonymous' => 'sometimes|accepted']);
                    $profile->update(['anonymous' => $request->boolean('anonymous')]);
                }
                break;
            case 'security':
                $request->validate(['current_password' => 'required|current_password', 'password' => 'required|string|min:10|max:128|confirmed']);
                $user->forceFill(['password' => $request->password, 'remember_token' => Str::random(60)])->save();
                DB::table('sessions')->where('user_id', $user->id)->where('id', '!=', $request->session()->getId())->delete();
                $request->session()->regenerate();
                break;
            case 'delete':
                $request->validate(['current_password' => 'required|current_password', 'confirm' => 'accepted']);
                DB::transaction(function () use ($user): void {
                    DB::table('sessions')->where('user_id', $user->id)->delete();
                    DB::table('password_reset_tokens')->where('email', $user->email)->delete();
                    Subscriber::whereEmail($user->email)->delete();
                    $user->notifications()->delete();
                    $user->delete();
                });
                if ($profile->avatar) {
                    Storage::disk('local')->delete($profile->avatar);
                }
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect('/');
            default:abort(404);
        }

        return back()->with('notice', 'Changes saved.');
    }
}
