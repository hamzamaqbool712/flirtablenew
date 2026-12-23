@extends('layout')

@section('content')
@php($displayName = $profile->display_name ?: $user->name)
<a class="back-link" href="{{ url(($videoCalls ?? false) ? '/video-calls' : '/discover') }}">← Back to {{ ($videoCalls ?? false) ? 'Video Calls' : 'Discover' }}</a>

<article class="contact-detail box">
    <div class="contact-hero">
        <div class="detail-avatar">
            @if($profile->profile_image)<img src="{{ asset($profile->profile_image) }}" data-lightbox-source="{{ asset($profile->profile_image) }}" data-lightbox-alt="{{ $displayName }} profile photo" alt="{{ $displayName }}">@else<span class="contact-avatar-initials" aria-hidden="true">{{ collect(preg_split('/\s+/', trim($displayName)))->filter()->take(2)->map(fn ($part) => strtoupper(substr($part, 0, 1)))->implode('') }}</span>@endif
        </div>
        <div>
            <div class="profile-name-row"><h1>{{ $displayName }}</h1>
                @auth
                    <form data-follow-form action="{{ route('discover.follow', $user->id) }}" method="post"><input type="hidden" name="_token" value="{{ csrf_token() }}"><button class="contact-follow {{ $isFollowing ? 'is-following' : '' }}" type="submit" data-follow data-following="{{ $isFollowing ? 'true' : 'false' }}"><span data-follow-label>{{ $isFollowing ? 'Following' : 'Follow' }}</span></button></form>
                @else
                    <a class="contact-follow" href="{{ route('login') }}">Follow</a>
                @endauth
            </div>
            <p class="detail-country"><span aria-hidden="true">{{ \App\Support\CountryFlags::emoji($profile->country, $profile->country_code) }}</span> {{ $profile->country ?: 'VibeStories member' }}</p>
            <span class="availability online">● {{ $profile->availability_status === 'online' ? 'Available' : 'Available soon' }}</span>
            <p class="profile-follow-count"><strong data-follow-count>{{ number_format($user->followers_count ?? 0) }}</strong> followers · {{ number_format($user->following()->count()) }} following</p>
            <p class="detail-bio">{{ $profile->bio ?: ($canSeeProfileDetails && $onboarding?->bio ? $onboarding->bio : 'No bio shared yet.') }}</p>
            <div class="profile-quick-actions" aria-label="Profile actions">
                @auth
                    <a class="icon-action" href="{{ route('chat.show', $user->id) }}" data-tooltip="Send message" title="Send message" aria-label="Send message"><i data-lucide="message-circle" aria-hidden="true"></i></a>
                    <button class="icon-action" type="button" data-user="{{ $user->id }}" data-contact-access="phone" @disabled(!$canSeeProfileDetails || !$profile->phone_enabled) data-tooltip="Start phone call" title="Start phone call" aria-label="Start phone call"><i data-lucide="phone" aria-hidden="true"></i></button>
                @else
                    <a class="icon-action" href="{{ url('/login') }}" data-tooltip="Sign in to message" title="Sign in to message" aria-label="Sign in to message"><i data-lucide="message-circle" aria-hidden="true"></i></a>
                    <a class="icon-action" href="{{ url('/login') }}" data-tooltip="Sign in to call" title="Sign in to call" aria-label="Sign in to call"><i data-lucide="phone" aria-hidden="true"></i></a>
                @endauth
                <a class="icon-action" href="{{ url('/video-calls/'.$user->id) }}" data-tooltip="Start video call" title="Start video call" aria-label="Start video call"><i data-lucide="video" aria-hidden="true"></i></a>
                @auth
                    <form method="post" action="{{ url('/discover/'.$user->id.'/save') }}"><input type="hidden" name="_token" value="{{ csrf_token() }}"><button class="icon-action {{ $isSavedProfile ? 'is-active' : '' }}" type="submit" data-tooltip="{{ $isSavedProfile ? 'Remove saved profile' : 'Save profile' }}" title="{{ $isSavedProfile ? 'Remove saved profile' : 'Save profile' }}" aria-label="{{ $isSavedProfile ? 'Remove saved profile' : 'Save profile' }}"><i data-lucide="bookmark" aria-hidden="true"></i></button></form>
                @endauth
                <button class="icon-action" type="button" data-share-profile data-share-url="{{ url('/discover/'.$user->id) }}" data-share-name="{{ $displayName }}" data-tooltip="Share profile" title="Share profile" aria-label="Share profile"><i data-lucide="share-2" aria-hidden="true"></i></button>
            </div>
        </div>
    </div>

    @if($profilePhotos->isNotEmpty())
        <section class="profile-gallery public-profile-gallery" aria-label="Profile photos"><div class="row"><div><h2>Photo gallery</h2><p>{{ $profilePhotos->count() }} {{ Str::plural('photo', $profilePhotos->count()) }}</p></div></div><div class="profile-gallery-track">@foreach($profilePhotos as $photo)<figure><button type="button" class="profile-gallery-image" data-lightbox-source="{{ url('/profile-photo/'.$photo->id) }}" data-lightbox-alt="{{ $displayName }} profile photo"><img src="{{ url('/profile-photo/'.$photo->id) }}" alt="{{ $displayName }} profile photo"></button></figure>@endforeach</div></section>
    @endif

    @if($canSeeProfileDetails)
        <section class="profile-visibility-card" aria-label="Profile details">
            <h2>About {{ $profile->display_name ?: $user->name }}</h2>
            <div class="profile-visibility-grid">
                @if($onboarding?->gender)<div><strong>Gender</strong><span>{{ ucfirst($onboarding->gender) }}</span></div>@endif
                @if($onboarding?->gender_preference)<div><strong>Looking for</strong><span>{{ ucfirst($onboarding->gender_preference) }}</span></div>@endif
                @if($onboarding?->age)<div><strong>Age</strong><span>{{ $onboarding->age }}</span></div>@endif
                @if($onboarding?->city_region || $onboarding?->country)<div><strong>Location</strong><span>{{ collect([$onboarding->city_region, $onboarding->country])->filter()->implode(', ') }}</span></div>@endif
                @if($onboarding?->interests?->isNotEmpty())<div class="full"><strong>Interests</strong><span>{{ $onboarding->interests->pluck('name')->implode(', ') }}</span></div>@endif
                <div><strong>Availability</strong><span>{{ $onboarding?->available_to_connect ? 'Available to connect' : 'Not currently available' }}</span></div>
            </div>
        </section>
    @endif

    @if($canSeeProfileDetails && $profile->whatsapp_enabled)<div class="contact-method-row"><span><i data-lucide="message-circle"></i> WhatsApp</span><span class="availability online">● Available</span></div>@endif
    @if($canSeeProfileDetails && $profile->phone_enabled)<div class="contact-method-row"><span><i data-lucide="phone"></i> Phone</span><span class="availability online">● Available</span></div>@endif
    @if($canSeeProfileDetails)
        @php($contactLabels = ['x_twitter' => 'X/Twitter', 'personal_website' => 'Personal website', 'custom_social' => 'Custom social link'])
        @foreach(($onboarding?->contacts ?? collect())->where('visible', true) as $method)
            @if(!in_array($method->method, ['whatsapp','phone'], true))<div class="contact-method-row"><span>{{ $contactLabels[$method->method] ?? Str::headline($method->method) }}</span><span class="availability online">● Available</span>@if(filter_var($method->value, FILTER_VALIDATE_URL))<a href="{{ $method->value }}" target="_blank" rel="noopener noreferrer" class="outlineBtn">Open link</a>@else<small>{{ $method->value }}</small>@endif</div>@endif
        @endforeach
    @endif

    <div class="privacy-note"><i data-lucide="lock-keyhole"></i><span><strong>Privacy Notice:</strong> Contact details remain hidden until the user chooses to share them with you.</span></div>

    <div class="detail-actions legacy-detail-actions">
        <button class="{{ $canSeeProfileDetails && $profile->whatsapp_enabled ? 'btn' : 'outlineBtn is-disabled' }}" type="button" data-user="{{ $user->id }}" data-contact-access="whatsapp" @disabled(!$canSeeProfileDetails || !$profile->whatsapp_enabled)><i data-lucide="message-circle" aria-hidden="true"></i> Open WhatsApp</button>
        <button class="{{ $canSeeProfileDetails && $profile->phone_enabled ? 'outlineBtn' : 'outlineBtn is-disabled' }}" type="button" data-user="{{ $user->id }}" data-contact-access="phone" @disabled(!$canSeeProfileDetails || !$profile->phone_enabled)><i data-lucide="phone" aria-hidden="true"></i> Call number</button>
    </div>

    <div class="report-actions">
        <form method="post" action="{{ url('/discover/'.$user->id.'/block') }}">@csrf<button type="submit">⊘ &nbsp; Block</button></form>
        <span aria-hidden="true">|</span>
        <button type="button" onclick="document.getElementById('report-form').showModal()">⚑ &nbsp; Report</button>
    </div>
</article>

<dialog id="report-form"><form method="post" action="{{ url('/discover/'.$user->id.'/report') }}">@csrf<h2>Report profile</h2><label>Reason<input name="reason" required maxlength="100"></label><label>Details<textarea name="details" maxlength="500"></textarea></label><div class="row"><button type="button" onclick="this.closest('dialog').close()">Cancel</button><button class="btn" type="submit">Send report</button></div></form></dialog>

@push('head')
<script>window.csrfToken = @json(csrf_token());</script>
@endpush
@endsection
