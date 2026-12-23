@extends('layout')

@section('content')
<div class="intro row saved-profiles-intro">
    <div>
        <h1>Saved profiles</h1>
        <p>People you saved for quick access.</p>
    </div>
    <a class="outlineBtn" href="{{ route('profile') }}">← Back to profile</a>
</div>

<section class="box saved-profiles-page">
    <div class="row saved-profiles-page-heading">
        <div>
            <h2><i data-lucide="bookmark"></i> Your saved profiles</h2>
            <p>Open a profile again or remove it from your saved list.</p>
        </div>
        <a class="btn" href="{{ route('discover') }}">Discover People →</a>
    </div>

    <div class="saved-profile-list">
        @forelse($savedProfiles as $savedProfile)
            @php($savedContact = $savedProfile->profileUser?->contactProfile)
            <div class="saved-profile-list-item">
                <a class="saved-profile-list-link" href="{{ route('discover.profile', $savedProfile->profile_user_id) }}">
                    @if($savedContact?->profile_image)
                        <img src="{{ asset($savedContact->profile_image) }}" alt="">
                    @else
                        <span class="contact-avatar-initials">{{ Str::substr($savedProfile->profileUser?->name ?: 'V', 0, 1) }}</span>
                    @endif
                    <span>
                        <strong>{{ $savedContact?->display_name ?: $savedProfile->profileUser?->name }}</strong>
                        <small>{{ \App\Support\CountryFlags::emoji($savedContact?->country, $savedContact?->country_code) }} {{ $savedContact?->country ?: 'VibeStories member' }}</small>
                    </span>
                </a>
                <div class="saved-profile-list-actions">
                    <a class="outlineBtn" href="{{ route('discover.profile', $savedProfile->profile_user_id) }}">View profile →</a>
                    <form method="post" action="{{ url('/discover/'.$savedProfile->profile_user_id.'/save') }}">
                        @csrf
                        <button class="outlineBtn" type="submit">Remove</button>
                    </form>
                </div>
            </div>
        @empty
            <p class="empty-state">No saved profiles yet. Save someone from Discover People to see them here.</p>
        @endforelse
    </div>
</section>
@endsection
