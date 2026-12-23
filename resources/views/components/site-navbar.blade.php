@php($navbarAvatar = auth()->user()?->profile?->avatar)
@php($siteLogo = \App\Models\SiteSetting::query()->where('name', 'branding_logo')->value('value'))
@php($siteName = \App\Models\SiteSetting::query()->where('name', 'general_site_name')->value('value') ?: 'VibeStories')
<header class="site-navbar">
    <div class="site-navbar-shell wrap">
        <a href="{{ url('/') }}" class="site-navbar-brand" aria-label="VibeStories home">
            @if($siteLogo)<img class="site-navbar-logo-image" src="{{ asset($siteLogo) }}" alt="{{ $siteName }}"><span class="site-navbar-brand-name">{{ $siteName }}</span>@else<i data-lucide="heart-handshake" aria-hidden="true"></i><span class="site-navbar-brand-name">{{ $siteName }}</span>@endif
        </a>
        <nav id="nav" class="site-navbar-nav" aria-label="Primary navigation">
            <a href="{{ url('/') }}" @class(['active' => request()->is('/')])>Home</a>
            <details class="site-navbar-stories" data-stories-menu>
                <summary role="button" aria-haspopup="true" @class(['active' => request()->is('stories*','categories*')])>Stories <i data-lucide="chevron-down" aria-hidden="true"></i></summary>
                <div class="site-navbar-stories-menu">
                    <a href="{{ url('/stories') }}">All stories</a>
                    @foreach($navCategories as $category)
                        <a href="{{ url('/categories/'.$category->slug) }}">{{ $category->name }}</a>
                    @endforeach
                </div>
            </details>
            <a href="{{ url('/discover') }}" @class(['active' => request()->is('discover*')])>Discover People</a>
            <a href="{{ url('/premium') }}" @class(['active' => request()->is('premium*')])>Pricing</a>
            <a class="site-navbar-submit" href="{{ url('/submit-story') }}" @class(['active' => request()->is('submit-story*')])>Submit Story</a>
            <a class="mobile" href="{{ url('/premium') }}">Premium</a>
            <a class="mobile" href="{{ url('/video-calls') }}">Join 18+ Call</a>
            <a class="mobile" href="{{ url('/profile') }}">{{ auth()->check() ? 'My profile' : 'Log in' }}</a>
        </nav>
        <div class="site-navbar-actions">
            <div class="site-notification-center" data-notification-center>
                <button type="button" class="site-notification-button" data-notification-toggle aria-label="Notifications" aria-expanded="false"><i data-lucide="bell" aria-hidden="true"></i><b data-notification-count hidden></b></button>
                <section class="site-notification-popover" data-notification-popover hidden aria-label="Notifications">
                    <header><h2>Notifications</h2><button type="button" data-notification-read-all>Mark all as read</button><button type="button" data-notification-close aria-label="Close notifications"><i data-lucide="x"></i></button></header>
                    <nav class="site-notification-tabs" aria-label="Notification filters"><button class="active" data-notification-tab="all">All</button><button data-notification-tab="unread">Unread</button><button data-notification-tab="offers">Offers</button><button data-notification-tab="important">Important</button></nav>
                    <div class="site-notification-list" data-notification-list><p class="site-notification-status">{{ auth()->check() ? 'Loading notifications…' : 'Sign in to view notifications.' }}</p></div>
                    @guest
                        <div class="site-notification-guest"><p>Sign in to see your notifications.</p><a href="{{ route('login') }}">Sign in</a><a href="{{ route('register') }}">Register</a></div>
                    @endguest
                </section>
            </div>
            <a href="{{ url('/video-calls') }}" class="btn site-navbar-call"><i data-lucide="video" aria-hidden="true"></i><span>Join 18+ Call</span></a>
            @guest
                <a href="{{ url('/login') }}" class="outlineBtn site-navbar-profile"><i data-lucide="user-round"></i><span>My profile</span></a>
            @else
                <a href="{{ url('/profile') }}" class="outlineBtn site-navbar-profile">
                    @if($navbarAvatar)<img class="site-navbar-profile-avatar" src="{{ url('/avatar') }}" alt="">@else<i data-lucide="user-round"></i>@endif
                    <span>My profile</span>
                </a>
            @endguest
            <details class="site-navbar-account">
                <summary aria-label="Account">
                    @auth
                        @if($navbarAvatar)<img class="site-navbar-account-avatar" src="{{ url('/avatar') }}" alt="">@else<i data-lucide="circle-user-round"></i>@endif
                    @else
                        <i data-lucide="circle-user-round"></i>
                    @endauth
                </summary>
                <div class="box">
                    @auth
                        @foreach(['profile'=>'My profile','submissions'=>'My submissions','settings'=>'Settings','premium'=>'Premium'] as $path=>$name)<a href="{{ url('/'.$path) }}">{{ $name }}</a>@endforeach
                        <form method="post" action="{{ url('/logout') }}">@csrf<button type="submit">Log out</button></form>
                    @else
                        <a href="{{ url('/login') }}">Log in</a><a href="{{ url('/register') }}">Sign up</a><a href="{{ route('admin.login') }}">Admin login</a>
                    @endauth
                </div>
            </details>
            <button class="mobile site-navbar-toggle" id="toggle" aria-expanded="false" aria-controls="nav" aria-label="Open navigation"><i data-lucide="menu"></i></button>
        </div>
    </div>
</header>
