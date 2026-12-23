@extends('admin.layout')

@section('admin-content')
<div class="admin-page-head">
    <div><div class="admin-breadcrumb">VibeStories <span>/</span> Notifications</div><h1>Notifications</h1><p>Review important activity from your platform.</p></div>
    <form method="post" action="{{ route('admin.notifications.read-all') }}">@csrf<button class="outlineBtn" type="submit">Mark all as read</button></form>
</div>
<section class="admin-card notification-list">
    @forelse($notifications as $notification)
        <article class="notification-row {{ $notification->read_at ? '' : 'unread' }}">
            <div class="notification-icon"><i data-lucide="bell"></i></div>
            <div><strong>{{ data_get($notification->data, 'message', 'New platform activity') }}</strong><small>{{ optional($notification->created_at)->diffForHumans() }}</small></div>
            <div class="notification-actions">
                @if(! $notification->read_at)<a class="outlineBtn" href="{{ route('admin.notifications.read', $notification->id) }}">Mark read</a>@endif
                <form method="post" action="{{ route('admin.notifications.delete', $notification->id) }}">@csrf @method('DELETE')<button class="text-action danger-btn" type="submit">Remove</button></form>
            </div>
        </article>
    @empty
        <div class="admin-empty">No notifications yet.</div>
    @endforelse
    @if($notifications->hasPages())<div class="admin-pagination">{{ $notifications->links() }}</div>@endif
</section>
@endsection
