<div class="contact-grid">
    @forelse($contacts as $contact)
        @php
            $flag = \App\Support\CountryFlags::emoji($contact->country, $contact->country_code);
            $isFollowing = in_array($contact->user_id, $followingIds ?? [], true);
            $onboarding = $contact->user->userProfile;
            $initials = collect(preg_split('/\s+/', trim($contact->display_name ?: $contact->user->name)))->filter()->take(2)->map(fn ($part) => strtoupper(substr($part, 0, 1)))->implode('');
        @endphp
        <article class="contact-card">
            <a class="contact-card-profile" href="{{ url(($videoCalls ?? false) ? '/video-calls/'.$contact->user_id : '/discover/'.$contact->user_id) }}">
            <div class="contact-avatar">
                @if($contact->profile_image)<img src="{{ asset($contact->profile_image) }}" alt="{{ $contact->display_name }}">@else<span class="contact-avatar-initials" aria-hidden="true">{{ $initials }}</span>@endif
            </div>
            <div class="contact-copy">
                <h2>{{ $contact->display_name ?: $contact->user->name }}</h2>
                <p class="contact-country"><span aria-hidden="true">{{ $flag }}</span> {{ $contact->country ?: 'VibeStories member' }}</p>
                <span class="availability {{ $contact->availability_status === 'online' ? 'online' : '' }}">● {{ $contact->availability_status === 'online' ? 'Online now' : 'Available' }}</span>
                <p class="contact-meta"><span class="age-label">Age</span> <span class="age-tag">{{ $onboarding?->age ?? 18 }}</span>{{ $contact->gender ? ucfirst($contact->gender) : '' }} <span data-follow-count>{{ number_format($contact->user->followers_count ?? 0) }} followers</span></p>
                <p class="contact-bio">{{ Str::limit($contact->bio ?: 'No bio shared yet.', 90) }}</p>
            </div>
            </a>
            <div class="contact-actions">
                @auth
                    <form data-follow-form action="{{ route('discover.follow', $contact->user_id) }}" method="post"><input type="hidden" name="_token" value="{{ csrf_token() }}"><button class="contact-follow {{ $isFollowing ? 'is-following' : '' }}" type="submit" data-follow data-following="{{ $isFollowing ? 'true' : 'false' }}" data-tooltip="{{ $isFollowing ? 'Following' : 'Follow' }}" aria-label="{{ $isFollowing ? 'Following' : 'Follow' }}"><i data-lucide="{{ $isFollowing ? 'user-check' : 'user-plus' }}" aria-hidden="true"></i></button></form>
                    <a class="contact-icon" href="{{ route('chat.show', $contact->user_id) }}" data-tooltip="Send message" title="Send message" aria-label="Send message"><i data-lucide="message-circle" aria-hidden="true"></i></a>
                    <button class="contact-icon {{ $contact->phone_enabled ? '' : 'is-disabled' }}" type="button" data-user="{{ $contact->user_id }}" data-contact-access="phone" @disabled(!$contact->phone_enabled) data-tooltip="Start phone call" title="Start phone call" aria-label="Start phone call"><i data-lucide="phone" aria-hidden="true"></i></button>
                @else
                    <a class="contact-follow" href="{{ route('login') }}" data-tooltip="Follow" aria-label="Follow"><i data-lucide="user-plus" aria-hidden="true"></i></a>
                    <a class="contact-icon" href="{{ url('/login') }}" data-tooltip="Sign in to message" title="Sign in to message" aria-label="Sign in to message"><i data-lucide="message-circle" aria-hidden="true"></i></a>
                    <a class="contact-icon" href="{{ url('/login') }}" data-tooltip="Sign in to call" title="Sign in to call" aria-label="Sign in to call"><i data-lucide="phone" aria-hidden="true"></i></a>
                @endauth
                <a class="contact-icon" href="{{ url('/video-calls/'.$contact->user_id) }}" data-tooltip="Start video call" title="Start video call" aria-label="Start video call"><i data-lucide="video" aria-hidden="true"></i></a>
                <a class="btn contact-view-profile" href="{{ url(($videoCalls ?? false) ? '/video-calls/'.$contact->user_id : '/discover/'.$contact->user_id) }}">View profile</a>
            </div>
        </article>
    @empty
        <div class="empty-contact box blush"><h2>No people match these filters</h2><p>Try clearing a filter and explore again.</p></div>
    @endforelse
</div>
{{ $contacts->links() }}
