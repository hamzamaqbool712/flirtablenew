<?php

namespace App\Http\Controllers;

use App\Models\ContactProfile;
use App\Models\Interest;
use App\Models\ProfileOnboardingProgress;
use App\Models\ProfilePhoto;
use App\Models\UserProfile;
use App\Models\UserPurchase;
use App\Support\CountryFlags;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ProfileOnboardingController extends Controller
{
    /** @var array<string, array{label: string, icon: string, placeholder: string}> */
    private const CONTACT_METHODS = [
        'whatsapp' => ['label' => 'WhatsApp', 'icon' => '◉', 'placeholder' => '+1 555 000 0000'],
        'phone' => ['label' => 'Phone', 'icon' => '☎', 'placeholder' => '+1 555 000 0000'],
        'telegram' => ['label' => 'Telegram', 'icon' => '➤', 'placeholder' => '@username or https://t.me/username'],
        'discord' => ['label' => 'Discord', 'icon' => '◌', 'placeholder' => 'username or invite link'],
        'onlyfans' => ['label' => 'OnlyFans', 'icon' => '★', 'placeholder' => 'https://onlyfans.com/username'],
        'fansly' => ['label' => 'Fansly', 'icon' => '★', 'placeholder' => 'https://fansly.com/username'],
        'patreon' => ['label' => 'Patreon', 'icon' => '♡', 'placeholder' => 'https://patreon.com/username'],
        'manyvids' => ['label' => 'ManyVids', 'icon' => '▶', 'placeholder' => 'https://manyvids.com/username'],
        'justforfans' => ['label' => 'JustForFans', 'icon' => '★', 'placeholder' => 'https://justfor.fans/username'],
        'fancentro' => ['label' => 'FanCentro', 'icon' => '★', 'placeholder' => 'https://fancentro.com/username'],
        'loyalfans' => ['label' => 'LoyalFans', 'icon' => '♡', 'placeholder' => 'https://loyalfans.com/username'],
        'instagram' => ['label' => 'Instagram', 'icon' => '◎', 'placeholder' => '@username or profile link'],
        'tiktok' => ['label' => 'TikTok', 'icon' => '♪', 'placeholder' => '@username or profile link'],
        'youtube' => ['label' => 'YouTube', 'icon' => '▶', 'placeholder' => 'Channel link'],
        'x_twitter' => ['label' => 'X/Twitter', 'icon' => '𝕏', 'placeholder' => '@username or profile link'],
        'snapchat' => ['label' => 'Snapchat', 'icon' => '◇', 'placeholder' => 'username or profile link'],
        'personal_website' => ['label' => 'Personal website', 'icon' => '↗', 'placeholder' => 'https://example.com'],
        'custom_social' => ['label' => 'Custom social link', 'icon' => '🔗', 'placeholder' => 'https://example.com/your-profile'],
    ];

    public function show(Request $r)
    {
        $u = $r->user();
        $p = ProfileOnboardingProgress::firstOrCreate(['user_id' => $u->id]);
        $profile = UserProfile::with(['contacts', 'interests'])->where('user_id', $u->id)->first();
        $interests = Interest::where('active', true)->orderBy('name')->get();
        $photos = ProfilePhoto::where('user_id', $u->id)->orderBy('sort_order')->get();
        $countries = collect(config('countries'))->map(fn (string $country): array => [CountryFlags::emoji($country), $country])->values();
        $contactMethods = collect(self::CONTACT_METHODS)->map(fn (array $meta, string $key): array => ['key' => $key] + $meta)->values();
        $photoLimit = $this->profilePhotoLimit($u->id);

        return view('complete-profile', compact('p', 'profile', 'interests', 'photos', 'countries', 'contactMethods', 'photoLimit'));
    }

    public function saveStep(Request $r, int $step): JsonResponse
    {
        if ($step < 1 || $step > 6) {
            return response()->json(['message' => 'Invalid step'], 422);
        }
        $rules = [1 => ['gender' => 'required|in:man,woman', 'gender_preference' => 'required|in:men,women,everyone'], 2 => ['age' => 'required|integer|min:18|max:120', 'age_confirmed' => 'accepted', 'country' => ['required', 'string', Rule::in(config('countries'))], 'city_region' => 'nullable|string|max:120'], 3 => [], 4 => ['contact_methods' => 'array', 'contact_methods.*.method' => ['required', Rule::in(array_keys(self::CONTACT_METHODS))], 'contact_methods.*.value' => 'nullable|string|max:190'], 5 => ['interests' => 'required|array|size:3', 'interests.*' => 'integer|exists:interests,id'], 6 => ['username' => 'required|string|alpha_dash|min:3|max:30|unique:user_profiles,username,'.optional(UserProfile::where('user_id', $r->user()->id)->first())->id, 'bio' => 'required|string|max:500', 'age_confirmed' => 'accepted', 'terms' => 'accepted']];
        $v = Validator::make($r->all(), $rules[$step] ?? []);
        if ($v->fails()) {
            return response()->json(['errors' => $v->errors()], 422);
        }
        DB::transaction(function () use ($r, $step) {
            $u = $r->user();
            $progress = ProfileOnboardingProgress::firstOrCreate(['user_id' => $u->id]);
            $payload = array_merge($progress->payload ?? [], $r->except(['_token', 'photo']));
            $progress->update(['current_step' => min(6, $step + 1), 'payload' => $payload]);
            $profile = UserProfile::firstOrCreate(['user_id' => $u->id]);
            $profile->fill(array_intersect_key($r->all(), array_flip(['gender', 'gender_preference', 'age', 'age_confirmed', 'country', 'city_region', 'username', 'bio', 'available_to_connect', 'show_in_discover'])))->save();
            if ($step === 4) {
                $profile->contacts()->delete();
                foreach ($r->input('contact_methods', []) as $c) {
                    if (! empty($c['value'])) {
                        $profile->contacts()->create(['method' => $c['method'], 'value' => $c['value'], 'visible' => ! empty($c['visible'])]);
                    }
                }
            }
            if ($step === 5) {
                $profile->interests()->sync($r->input('interests', []));
            }
        });

        return response()->json(['ok' => true, 'next' => min(6, $step + 1)]);
    }

    public function photo(Request $r): JsonResponse
    {
        $data = $r->validate(['photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096|dimensions:min_width=200,min_height=200,max_width=5000,max_height=5000']);
        $user = $r->user();
        $photos = ProfilePhoto::where('user_id', $user->id)->orderBy('sort_order')->get();
        abort_if($photos->count() >= $this->profilePhotoLimit($user->id), 422, 'Your current package has reached its profile photo limit.');
        $path = $data['photo']->store('profile-photos', 'local');
        $photo = ProfilePhoto::create(['user_id' => $user->id, 'path' => $path, 'sort_order' => $photos->count(), 'is_primary' => $photos->isEmpty(), 'moderation_status' => 'approved']);
        $profile = UserProfile::firstOrCreate(['user_id' => $user->id]);
        $profile->update(['photo_path' => route('profile-photo', $photo)]);

        return response()->json(['ok' => true, 'photo' => ['id' => $photo->id, 'url' => route('profile-photo', $photo), 'primary' => $photo->is_primary], 'count' => $photos->count() + 1]);
    }

    public function removePhoto(Request $r): JsonResponse
    {
        $user = $r->user();
        $photos = ProfilePhoto::where('user_id', $user->id)->get();
        foreach ($photos as $photo) {
            Storage::disk('local')->delete($photo->path);
            $photo->delete();
        }
        $profile = UserProfile::where('user_id', $user->id)->first();
        if ($profile?->photo_path) {
            Storage::disk('public')->delete($profile->photo_path);
            $profile->update(['photo_path' => null]);
        }

        return response()->json(['ok' => true]);
    }

    public function removePhotoItem(Request $r, ProfilePhoto $photo): JsonResponse
    {
        abort_unless($photo->user_id === $r->user()->id, 403);
        $wasPrimary = $photo->is_primary;
        Storage::disk('local')->delete($photo->path);
        $photo->delete();
        $next = ProfilePhoto::where('user_id', $r->user()->id)->orderBy('sort_order')->first();
        if ($next && $wasPrimary) {
            ProfilePhoto::where('user_id', $r->user()->id)->update(['is_primary' => false]);
            $next->update(['is_primary' => true]);
        }
        $primary = ProfilePhoto::where('user_id', $r->user()->id)->where('is_primary', true)->first() ?: $next;
        UserProfile::where('user_id', $r->user()->id)->update(['photo_path' => $primary ? route('profile-photo', $primary) : null]);

        return response()->json(['ok' => true, 'primary' => $primary ? ['id' => $primary->id, 'url' => route('profile-photo', $primary)] : null]);
    }

    public function complete(Request $r): JsonResponse
    {
        $r->merge(['age_confirmed' => true]);
        $this->saveStep($r, 6);
        $u = $r->user();
        $profile = UserProfile::where('user_id', $u->id)->firstOrFail();
        $profile->update(['completed' => true]);
        ProfileOnboardingProgress::where('user_id', $u->id)->update(['completed' => true, 'current_step' => 6]);
        $contact = ContactProfile::firstOrCreate(['user_id' => $u->id]);
        $primaryPhoto = ProfilePhoto::where('user_id', $u->id)->where('is_primary', true)->first() ?: ProfilePhoto::where('user_id', $u->id)->orderBy('sort_order')->first();
        $contact->update(['display_name' => $u->name, 'country' => $profile->country, 'bio' => $profile->bio, 'profile_image' => $primaryPhoto ? route('profile-photo', $primaryPhoto) : ($profile->photo_path ?: $contact->profile_image), 'show_in_directory' => $profile->show_in_discover, 'availability_status' => $profile->available_to_connect ? 'online' : 'offline']);
        foreach ($profile->contacts as $method) {
            if (in_array($method->method, ['whatsapp', 'phone'], true)) {
                $contact->update([$method->method.'_enabled' => (bool) $method->visible, $method->method.'_number' => (bool) $method->visible ? $method->value : null]);
            }
        }

        return response()->json(['ok' => true, 'redirect' => route('discover')]);
    }

    public function username(Request $r): JsonResponse
    {
        $name = $r->query('username', '');

        return response()->json(['available' => preg_match('/^[A-Za-z0-9_-]{3,30}$/', $name) === 1 && ! UserProfile::where('username', $name)->where('user_id', '!=', $r->user()->id)->exists()]);
    }

    private function profilePhotoLimit(int $userId): int
    {
        $purchase = UserPurchase::current($userId);
        $feature = $purchase?->package?->features()
            ->where('package_features.key', 'multiple_profile_photos')
            ->where('package_features.enabled', true)
            ->wherePivot('enabled', true)
            ->first();

        if (! $feature) {
            return 1;
        }

        return min(12, max(2, (int) ($feature->pivot->limit_value ?: 12)));
    }
}
