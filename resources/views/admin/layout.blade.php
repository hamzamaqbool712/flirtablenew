<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $meta[0] ?? 'Admin' }} · VibeStories</title><meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
@php
    // Account pages do not come through AdminController::panel, so provide the
    // navigation context here instead of letting an undefined variable break
    // the whole admin layout.
    $section = $section ?? (request()->segment(2) === 'profile' ? 'settings' : (request()->segment(2) ?: 'overview'));
    $adminNotifications = auth()->user()?->notifications()->latest()->limit(6)->get() ?? collect();
    $adminUnreadNotifications = auth()->user()?->unreadNotifications()->count() ?? 0;
@endphp
<body class="admin-app">
<div id="lightbox-portal" data-lightbox-portal></div>
<div class="admin-shell" data-admin-shell>
    <div class="admin-backdrop" data-admin-close></div>
    <aside class="admin-sidebar" data-admin-sidebar>
        <div class="admin-brand"><a href="/admin" class="brand"><span>♡</span><span class="admin-brand-label">VibeStories</span></a><small>Admin Panel</small><button type="button" class="admin-collapse" data-admin-collapse aria-label="Collapse sidebar">‹</button></div>
        <nav class="admin-menu" aria-label="Admin navigation">
            @foreach([
                ['overview','Overview','house'], ['stories','Stories','book-open'], ['image-library','Image Library','images'], ['submissions','Submissions','inbox'], ['discover','Discover Directory','users-round'], ['users','Users','users'], ['chat','Live Chat','message-circle'], ['analytics','Analytics','chart-no-axes-combined'], ['packages','Premium Packages','crown'], ['payments','Payments','credit-card'], ['seo','SEO Settings','search'], ['reports','Reports','bar-chart-3'], ['settings','Settings','settings']
            ] as [$path,$label,$icon])
                <a href="{{ url('/admin/'.$path) }}" @class(['selected' => $section === $path])><i data-lucide="{{ $icon }}"></i><span>{{ $label }}</span></a>
            @endforeach
        </nav>
        <div class="admin-sidebar-art"><span>♡</span><p>Manage stories, users, and grow your platform.</p></div>
    </aside>
    <div class="admin-main">
        <header class="admin-header">
            <button class="admin-mobile-toggle" type="button" data-admin-open aria-label="Open menu">☰</button>
            <strong class="admin-header-title">{{ $meta[0] ?? 'Admin' }}</strong>
            <form class="admin-search" method="get" action="{{ url('/admin/stories') }}"><i data-lucide="search"></i><input name="q" type="search" value="{{ request('q') }}" placeholder="Search stories, users, submissions..." aria-label="Global search"><kbd>⌘ K</kbd></form>
            <div class="admin-header-actions"><details class="admin-notification-menu"><summary class="icon-btn" aria-label="Notifications"><i data-lucide="bell"></i>@if($adminUnreadNotifications)<b>{{ $adminUnreadNotifications > 9 ? '9+' : $adminUnreadNotifications }}</b>@endif</summary><div class="admin-notification-popover"><strong>Notifications</strong>@forelse($adminNotifications as $notification)<a href="{{ url('/admin/notifications/'.$notification->id.'/read') }}" data-admin-notification-read>{{ data_get($notification->data, 'message', 'New platform activity') }}<small>{{ optional($notification->created_at)->diffForHumans() }}</small></a>@empty<a href="{{ url('/admin/submissions?status=pending') }}">Review pending submissions</a><a href="{{ url('/admin/payments?status=pending') }}">Check pending payments</a>@endforelse<a class="notification-all" href="{{ url('/admin/notifications') }}">View all notifications</a></div></details><button class="icon-btn admin-theme-toggle" type="button" data-admin-theme aria-label="Toggle dark mode"><i data-lucide="moon"></i></button><a class="outlineBtn" href="/" target="_blank"><i data-lucide="external-link"></i> View site</a><button class="btn publish-btn" type="button" data-publish-open>✓ Publish changes</button><details class="admin-profile-menu"><summary><span class="admin-avatar">{{ Str::substr(auth()->user()->name ?? 'A', 0, 1) }}</span><strong>{{ auth()->user()->name ?? 'Admin' }}</strong><span>⌄</span></summary><div class="admin-profile-popover"><a href="{{ route('admin.profile') }}">Profile</a><a href="{{ route('admin.profile', 'password') }}">Password</a><a href="{{ route('admin.profile', 'security') }}">Security</a><a href="{{ route('admin.profile', 'sessions') }}">Sessions</a><a href="{{ route('admin.profile', 'notifications') }}">Notifications</a><a href="{{ route('admin.profile', 'activity') }}">Activity</a><a href="{{ url('/admin/settings') }}">Settings</a><form method="post" action="{{ url('/logout') }}">@csrf<button type="submit">Sign out</button></form></div></details></div>
        </header>
        <main class="admin-content-area">
            @if(session('notice'))<div role="alert" class="admin-toast" data-app-toast>{{ session('notice') }}</div>@endif
            @yield('admin-content')
        </main>
    </div>
</div>
<dialog id="admin-confirm"><form method="dialog"><h2>Are you sure?</h2><p>This action cannot be undone.</p><div class="row"><button>Cancel</button><button class="btn" value="confirm">Continue</button></div></form></dialog>
<dialog id="admin-publish"><form method="post" action="{{ url('/admin/publish') }}">@csrf<h2>Publish changes?</h2><p>This will persist all pending editorial changes.</p><div class="row"><button type="button" data-publish-close>Cancel</button><button class="btn" type="submit">Publish changes</button></div></form></dialog>
<script>document.querySelector('[data-publish-open]')?.addEventListener('click',()=>document.getElementById('admin-publish')?.showModal());document.querySelector('[data-publish-close]')?.addEventListener('click',()=>document.getElementById('admin-publish')?.close());</script>
@stack('scripts')
<script>document.querySelectorAll('[data-app-toast]').forEach(toast => { window.setTimeout(() => toast.remove(), 3000); });</script>
</body>
</html>
