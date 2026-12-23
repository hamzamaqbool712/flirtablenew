<?php

namespace App\Http\Controllers;

use App\Models\AnalyticsEvent;
use App\Models\ContactAccessLog;
use App\Models\ContactBlock;
use App\Models\ContactProfile;
use App\Models\ContactReport;
use App\Models\Follow;
use App\Models\ProfilePhoto;
use App\Models\SavedProfile;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DiscoverController extends Controller
{
    public function index(Request $request, bool $videoCalls = false): View|JsonResponse
    {
        $filters = $request->validate([
            'country' => 'nullable|string|max:60',
            'method' => 'nullable|in:phone,whatsapp',
            'online' => 'nullable|in:online',
            'availability' => 'nullable|in:available,online',
            'gender' => 'nullable|in:women,men',
            'available' => 'nullable|boolean',
        ]);
        $query = ContactProfile::query()
            ->where('show_in_directory', true)
            ->whereHas('user', fn ($userQuery) => $userQuery
                ->where('is_admin', false)
                ->where('email', 'not like', '%@directory.example.invalid'))
            ->when(auth()->id(), fn ($q, $id) => $q->where('user_id', '!=', $id))
            ->with(['user' => fn ($userQuery) => $userQuery->withCount('followers')]);
        $query->when($filters['country'] ?? null, fn ($q, $country) => $q->where('country', $country))
            ->when($filters['method'] ?? null, fn ($q, $method) => $q->where($method.'_enabled', true))
            ->when($filters['gender'] ?? null, fn ($q, $gender) => $q->where('gender', $gender))
            ->when(($filters['online'] ?? null) === 'online', fn ($q) => $q->where('availability_status', 'online'))
            ->when($filters['availability'] ?? null, fn ($q, $availability) => $q->where('availability_status', $availability))
            ->when(($filters['available'] ?? null), fn ($q) => $q->whereIn('availability_status', ['online', 'available']));
        $contacts = $query
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString();
        $followingIds = auth()->check()
            ? Follow::where('follower_id', auth()->id())->whereIn('followed_id', $contacts->getCollection()->pluck('user_id'))->pluck('followed_id')->all()
            : [];
        if ($request->expectsJson()) {
            return response()->json(['html' => view('components.contact-results', compact('contacts', 'videoCalls', 'followingIds'))->render()]);
        }

        return view('discover', ['title' => $videoCalls ? 'Video Calls' : 'Discover people', 'contacts' => $contacts, 'videoCalls' => $videoCalls, 'followingIds' => $followingIds]);
    }

    public function videoCalls(Request $request): View|JsonResponse
    {
        return $this->index($request, true);
    }

    public function show(Request $request, User $user, bool $videoCalls = false): View|RedirectResponse
    {
        $profile = ContactProfile::query()
            ->where('user_id', $user->id)
            ->where('show_in_directory', true)
            ->whereHas('user', fn ($userQuery) => $userQuery
                ->where('is_admin', false)
                ->where('email', 'not like', '%@directory.example.invalid'))
            ->first();
        if (! $profile) {
            return redirect($videoCalls ? '/video-calls' : '/discover')
                ->with('notice', 'That profile is no longer available.');
        }
        abort_if(auth()->id() && $user->id === auth()->id(), 404);
        abort_if(auth()->id() && ContactBlock::where('blocker_id', auth()->id())->where('blocked_id', $user->id)->exists(), 404);

        $onboarding = UserProfile::with(['contacts', 'interests'])->where('user_id', $user->id)->first();
        $canSeeProfileDetails = $onboarding
            && $onboarding->profile_visibility !== 'private'
            && (auth()->check() || $onboarding->profile_visibility === 'public');
        AnalyticsEvent::create(['user_id' => auth()->id(), 'profile_user_id' => $user->id, 'event_type' => 'profile_view', 'session_id' => $request->session()->getId(), 'ip_address' => $request->ip(), 'device' => 'web']);

        return view('contact-detail', ['title' => $profile->display_name ?: $user->name, 'user' => $user->loadCount('followers'), 'profile' => $profile, 'onboarding' => $onboarding, 'profilePhotos' => ProfilePhoto::where('user_id', $user->id)->where('moderation_status', 'approved')->orderBy('sort_order')->get(), 'canSeeProfileDetails' => $canSeeProfileDetails, 'isSavedProfile' => auth()->check() && SavedProfile::where('user_id', auth()->id())->where('profile_user_id', $user->id)->exists(), 'isFollowing' => auth()->check() && Follow::where('follower_id', auth()->id())->where('followed_id', $user->id)->exists(), 'videoCalls' => $videoCalls]);
    }

    public function videoCallProfile(Request $request, User $user): View
    {
        return $this->show($request, $user, true);
    }

    public function access(Request $request, User $user): JsonResponse
    {
        abort_unless(session('adult'), 403);
        $onboarding = UserProfile::where('user_id', $user->id)->first();
        abort_unless($onboarding && $onboarding->profile_visibility !== 'private' && (auth()->check() || $onboarding->profile_visibility === 'public'), 403);
        $profile = ContactProfile::query()
            ->whereUserId($user->id)
            ->whereHas('user', fn ($userQuery) => $userQuery
                ->where('is_admin', false)
                ->where('email', 'not like', '%@directory.example.invalid'))
            ->firstOrFail();
        $method = $request->validate(['method' => 'required|in:phone,whatsapp'])['method'];
        abort_unless($profile->{$method.'_enabled'} && $profile->{$method.'_number'}, 403);
        ContactAccessLog::create(['owner_id' => $user->id, 'viewer_id' => auth()->id(), 'method' => $method]);

        return response()->json(['value' => $profile->{$method.'_number'}]);
    }

    public function save(User $user): RedirectResponse
    {
        abort_unless(ContactProfile::query()
            ->where('user_id', $user->id)
            ->where('show_in_directory', true)
            ->whereHas('user', fn ($userQuery) => $userQuery
                ->where('is_admin', false)
                ->where('email', 'not like', '%@directory.example.invalid'))
            ->exists(), 404);
        abort_if($user->id === auth()->id(), 422);

        $saved = SavedProfile::firstOrCreate(['user_id' => auth()->id(), 'profile_user_id' => $user->id]);
        if (! $saved->wasRecentlyCreated) {
            $saved->delete();
        }

        return back()->with('notice', $saved->wasRecentlyCreated ? 'Profile saved.' : 'Profile removed from saved profiles.');
    }

    public function follow(User $user): JsonResponse|RedirectResponse
    {
        abort_unless($user->is_admin === false && $user->id !== auth()->id(), 422);
        abort_unless(ContactProfile::where('user_id', $user->id)->where('show_in_directory', true)->exists(), 404);
        $follow = Follow::where('follower_id', auth()->id())->where('followed_id', $user->id)->first();
        if ($follow) {
            $follow->delete();
            $following = false;
        } else {
            Follow::create(['follower_id' => auth()->id(), 'followed_id' => $user->id]);
            $following = true;
        }
        $count = Follow::where('followed_id', $user->id)->count();

        if (request()->expectsJson()) {
            return response()->json(['following' => $following, 'followers_count' => $count]);
        }

        return back()->with('notice', $following ? 'You are now following this profile.' : 'You unfollowed this profile.');
    }

    public function block(User $user): RedirectResponse
    {
        ContactBlock::firstOrCreate(['blocker_id' => auth()->id(), 'blocked_id' => $user->id]);

        return redirect('/discover')->with('notice', 'This profile has been blocked.');
    }

    public function report(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate(['reason' => 'required|string|max:100', 'details' => 'nullable|string|max:500']);
        ContactReport::create($data + ['reporter_id' => auth()->id(), 'reported_id' => $user->id]);

        return back()->with('notice', 'Report received.');
    }
}
