@extends('admin.layout')

@section('admin-content')
    <div class="admin-page-head">
        <div>
            <div class="admin-breadcrumb">VibeStories <span>/</span> Live Chat</div>
            <h1>Live Chat</h1>
            <p>Review conversations, reply to users, and manage moderation actions.</p>
        </div>
    </div>

    <form class="admin-toolbar" method="get" role="search">
        <label class="admin-search-inline">
            <i data-lucide="search"></i>
            <input name="q" value="{{ $search }}" placeholder="Search name or email…" aria-label="Search conversations">
        </label>
        <select class="select-like" name="status" aria-label="Conversation status">
            @foreach(['active' => 'Active', 'unread' => 'Unread', 'archived' => 'Archived', 'all' => 'All'] as $value => $label)
                <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <button class="btn" type="submit"><i data-lucide="search"></i> Search</button>
    </form>

    <section class="admin-card table-card">
        <div class="responsive-table">
            <table>
                <thead>
                    <tr>
                        <th>Conversation ID</th>
                        <th>Participants</th>
                        <th>Last message</th>
                        <th>Last activity</th>
                        <th>Unread</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($conversations as $conversation)
                        @php
                            $latestMessage = $conversation->messages->first();
                            $chatUserId = $conversation->user_one_id === auth()->id() ? $conversation->user_two_id : $conversation->user_one_id;
                        @endphp
                        <tr>
                            <td><strong>#{{ $conversation->id }}</strong></td>
                            <td>
                                <div class="admin-chat-participants">
                                    @foreach([$conversation->userOne, $conversation->userTwo] as $participant)
                                        @if($participant)
                                            <div class="admin-chat-participant">
                                                @if($participant->contactProfile?->profile_image)
                                                    <img class="admin-chat-avatar" src="{{ asset($participant->contactProfile->profile_image) }}" alt="">
                                                @else
                                                    <span class="admin-chat-avatar">{{ Str::upper(Str::substr($participant->name ?: 'U', 0, 1)) }}</span>
                                                @endif
                                                <span>
                                                    <a class="admin-chat-user-link" href="#user-{{ $participant->id }}" data-admin-drawer-open data-admin-existing="1" data-admin-user-id="{{ $participant->id }}" data-admin-action="{{ route('admin.users.details', $participant) }}">{{ $participant->name ?: 'User' }}</a>
                                                    <small>{{ \App\Support\CountryFlags::emoji($participant->contactProfile?->country, $participant->contactProfile?->country_code) }} {{ $participant->contactProfile?->country ?: 'Country unavailable' }} · {{ $participant->contactProfile?->availability_status === 'online' ? 'Online' : 'Offline' }}</small>
                                                    <small>{{ $participant->email }}</small>
                                                </span>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </td>
                            <td>{{ Str::limit($latestMessage?->body ?: 'No messages yet', 58) }}</td>
                            <td>{{ $conversation->last_message_at?->diffForHumans() ?: '—' }}</td>
                            <td><span class="status-badge {{ $conversation->unread_messages ? 'pending' : 'paid' }}">{{ $conversation->unread_messages }}</span></td>
                            <td><span class="status-badge {{ $conversation->archived_at ? 'rejected' : 'published' }}">{{ $conversation->archived_at ? 'Archived' : 'Active' }}</span></td>
                            <td class="conversation-actions">
                                <a class="outlineBtn" href="{{ route('admin.chat.show', $conversation) }}">View conversation</a>
                                <a class="outlineBtn" href="{{ route('admin.chat.show', $conversation) }}">Open chat</a>
                                @if($conversation->unread_messages)
                                    <form method="post" action="{{ route('admin.chat.read', $conversation) }}">@csrf<button class="outlineBtn" type="submit">Mark read</button></form>
                                @endif
                                @if(!$conversation->archived_at)
                                    <form method="post" action="{{ route('admin.chat.archive', $conversation) }}">@csrf<button class="outlineBtn danger-btn" type="submit">Archive</button></form>
                                @endif
                                @if($chatUserId)
                                    <form method="post" action="{{ route('admin.chat.block', $conversation) }}">@csrf<button class="outlineBtn" type="submit">Block</button></form>
                                    <form method="post" action="{{ route('admin.chat.report', $conversation) }}">@csrf<button class="outlineBtn danger-btn" type="submit">Report</button></form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="admin-empty">No conversations match these filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $conversations->links() }}
    </section>
    <aside class="admin-drawer admin-user-drawer" data-admin-drawer data-admin-section="users" aria-hidden="true">
        <div class="drawer-header"><div><h2>User details</h2><p>Profile, photos, activity, and account information.</p></div><button type="button" data-admin-drawer-close aria-label="Close user details">×</button></div>
        <div class="drawer-body"><div class="user-detail-panel" data-user-detail hidden><div class="user-detail-intro"><strong>User overview</strong><span>Member details from the database</span></div><section data-user-tab="account"><div class="detail-avatar-row"><img class="detail-avatar-image" data-user-avatar hidden alt=""><span class="initial-avatar" data-user-avatar-letter>U</span><div><strong data-user-detail-value="name">—</strong><small data-user-detail-value="display_name">—</small><small data-user-detail-value="email">—</small></div></div><dl class="detail-grid"><div><dt>User ID</dt><dd data-user-detail-value="id">—</dd></div><div><dt>Status</dt><dd data-user-detail-value="status">—</dd></div><div><dt>Country</dt><dd data-user-detail-value="country">—</dd></div><div><dt>Joined</dt><dd data-user-detail-value="joined">—</dd></div><div><dt>Last login</dt><dd data-user-detail-value="last_login">—</dd></div><div><dt>Followers</dt><dd data-user-detail-value="followers">—</dd></div><div><dt>Following</dt><dd data-user-detail-value="following">—</dd></div></dl></section><section data-user-tab="profile"><dl class="detail-grid"><div><dt>Bio</dt><dd data-user-detail-value="bio">—</dd></div><div><dt>Location</dt><dd data-user-detail-value="location">—</dd></div><div><dt>Profile visibility</dt><dd data-user-detail-value="visibility">—</dd></div></dl></section></div></div>
    </aside>
@endsection
