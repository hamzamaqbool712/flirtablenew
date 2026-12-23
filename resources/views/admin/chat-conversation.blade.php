@extends('admin.layout')

@section('admin-content')
    @php
        $participants = collect([$conversation->userOne, $conversation->userTwo])->filter();
    @endphp
    <div class="admin-page-head">
        <div>
            <div class="admin-breadcrumb"><a href="{{ route('admin.chat') }}">Live Chat</a> <span>/</span> Conversation #{{ $conversation->id }}</div>
            <h1>Conversation #{{ $conversation->id }}</h1>
            <p>Review the complete message history and respond as an administrator.</p>
        </div>
        <a class="outlineBtn" href="{{ route('admin.chat') }}"><i data-lucide="arrow-left"></i> Back to chat</a>
    </div>

    <section class="admin-chat-view admin-card">
        <header class="admin-chat-view-header">
            <div class="admin-chat-participants admin-chat-participants-inline">
                @foreach($participants as $participant)
                    <div class="admin-chat-participant">
                        @if($participant->contactProfile?->profile_image)
                            <img class="admin-chat-avatar" src="{{ asset($participant->contactProfile->profile_image) }}" alt="">
                        @else
                            <span class="admin-chat-avatar">{{ Str::upper(Str::substr($participant->name ?: 'U', 0, 1)) }}</span>
                        @endif
                        <span><strong>{{ $participant->name ?: 'User' }}</strong><small>{{ \App\Support\CountryFlags::emoji($participant->contactProfile?->country, $participant->contactProfile?->country_code) }} {{ $participant->contactProfile?->country ?: 'Country unavailable' }} · {{ $participant->contactProfile?->availability_status === 'online' ? 'Online' : 'Offline' }} · {{ $participant->email }}</small></span>
                    </div>
                @endforeach
            </div>
            <div class="conversation-actions">
                <form method="post" action="{{ route('admin.chat.archive', $conversation) }}">@csrf<button class="outlineBtn danger-btn" type="submit">Archive</button></form>
                <form method="post" action="{{ route('admin.chat.block', $conversation) }}">@csrf<button class="outlineBtn" type="submit">Block</button></form>
                <form method="post" action="{{ route('admin.chat.report', $conversation) }}">@csrf<button class="outlineBtn danger-btn" type="submit">Report</button></form>
            </div>
        </header>

        <div class="admin-chat-history" aria-live="polite">
            @forelse($conversation->messages as $message)
                <article class="admin-chat-message {{ $message->sender_id === auth()->id() ? 'is-admin' : '' }}">
                    <div class="admin-chat-avatar">{{ Str::upper(Str::substr($message->sender?->name ?: 'U', 0, 1)) }}</div>
                    <div>
                        <div class="admin-chat-message-meta"><strong>{{ $message->sender?->name ?: 'User' }}</strong><time datetime="{{ $message->created_at?->toIso8601String() }}">{{ $message->created_at?->format('M j, Y · g:i A') }}</time></div>
                        <p>{{ $message->body }}</p>
                        <small class="admin-chat-read-status">{{ $message->read_at ? 'Read' : 'Unread' }}</small>
                    </div>
                </article>
            @empty
                <p class="admin-empty">No messages in this conversation yet.</p>
            @endforelse
        </div>

        <form class="admin-chat-reply" method="post" action="{{ route('admin.chat.reply', $conversation) }}">
            @csrf
            <label class="sr-only" for="admin-chat-body">Reply message</label>
            <textarea id="admin-chat-body" name="body" rows="3" maxlength="2000" placeholder="Write an admin reply…" required></textarea>
            <div class="admin-chat-reply-actions">
                <span class="admin-chat-composer-tools" aria-label="Composer options"><i data-lucide="smile"></i><i data-lucide="image"></i><i data-lucide="gift"></i></span>
                <button class="btn" type="submit"><i data-lucide="send"></i> Send reply</button>
            </div>
        </form>
    </section>
@endsection
