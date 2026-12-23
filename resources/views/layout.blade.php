<!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}">
@php($siteName = ($siteSettings ?? collect())['general_site_name'] ?? 'VibeStories')
<title>{{ $title ?? 'Where honest stories find a home' }} | {{ $siteName }}</title>
<meta name="description" content="{{ $description ?? 'Real stories about love, dating and relationships for adults.' }}">
@php($siteFavicon = \App\Models\SiteSetting::query()->where('name', 'branding_favicon')->value('value'))
@if($siteFavicon)<link rel="icon" href="{{ asset($siteFavicon) }}">@endif
<link rel="canonical" href="{{ $canonicalUrl ?? (request()->integer('page')>1 ? url()->current().'?page='.request()->integer('page') : url()->current()) }}">
<meta property="og:title" content="{{ $ogTitle ?? ($title ?? $siteName) }}">
<meta property="og:description" content="{{ $ogDescription ?? ($description ?? 'Real stories about love, dating and relationships for adults.') }}">
<meta property="og:image" content="{{ $ogImage ?? asset('photos/'.($photo??'lake').'.webp') }}">
<meta name="twitter:card" content="summary_large_image"><meta name="twitter:title" content="{{ $twitterTitle ?? ($title ?? $siteName) }}"><meta name="twitter:description" content="{{ $twitterDescription ?? ($description ?? 'Real stories about love, dating and relationships for adults.') }}"><meta name="twitter:image" content="{{ $twitterImage ?? asset('photos/'.($photo??'lake').'.webp') }}">
@unless(request()->is('/','stories','stories/*','categories','categories/*','info/*','premium'))<meta name="robots" content="noindex">@endunless
@stack('head')
@vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body data-authenticated="{{ auth()->check() ? 'true' : 'false' }}" class="{{ request()->is('/')?'home':(request()->is('stories*','categories*','submit-story')?'library':'member') }}">
<div id="lightbox-portal" data-lightbox-portal></div>
<x-site-navbar />
<main class="wrap">
@if(session('notice')||$errors->any())<div role="alert" class="app-toast{{ $errors->any() ? ' is-error' : '' }}" data-app-toast>{{ $errors->first() ?: session('notice') }}</div>@endif
@yield('content')
</main>
<footer class="site-footer"><div class="footer-shell wrap">
<section class="footer-cta"><a href="/" class="brand footer-brand">{{ $siteName }}</a>@if(filled($siteSettings['footer_tagline'] ?? null))<p>{{ $siteSettings['footer_tagline'] }}</p>@endif<a href="/register" class="btn">Create your account</a></section>
<section class="footer-info"><div class="footer-columns">
<div><b>Explore</b><a href="/">Home</a><a href="/stories">Stories</a><a href="/categories">Categories</a></div>
<div><b>Community</b><a href="/submit-story">Submit Story</a><a href="/info/guidelines">Guidelines</a><a href="/info/age">18+ Policy</a></div>
<div><b>Legal</b><a href="/info/privacy">Privacy</a><a href="/info/terms">Terms</a><a href="/info/safety">Safety</a></div>
<div><b>Contact</b>@if(filled($siteSettings['general_contact_email'] ?? null))<a href="mailto:{{ $siteSettings['general_contact_email'] }}">✉ {{ $siteSettings['general_contact_email'] }}</a>@endif<div class="socials">@foreach(['footer_facebook' => ['Facebook', 'f'], 'footer_instagram' => ['Instagram', '◎'], 'footer_x' => ['X', '𝕏'], 'footer_youtube' => ['YouTube', '▶'], 'footer_tiktok' => ['TikTok', '♪'], 'footer_linkedin' => ['LinkedIn', 'in']] as $key => [$label, $icon])@if(filled($siteSettings[$key] ?? null))<a href="{{ $siteSettings[$key] }}" aria-label="{{ $label }}" target="_blank" rel="noopener noreferrer">{{ $icon }}</a>@endif @endforeach</div></div>
</div><div class="footer-bottom"><span>© {{ date('Y') }} VibeStories. All rights reserved.</span><button class="language" type="button">◎ English⌄</button><div class="footer-legal"><a href="/info/privacy">Privacy</a><a href="/info/terms">Terms</a><a href="/info/safety">Safety</a></div></div></section>
</div></footer>
@unless(request()->is('login','register','forgot-password','reset-password*'))
<x-global-live-chat />
@endunless
@if(!session('adult') && !auth()->check() && request()->is('stories/*','premium','video'))
<dialog id="age"><form method="post" action="/age">@csrf<h2>Adults only</h2><p>Confirm you’re 18 or older to continue.</p><div class="row"><a href="/">Go back</a><button class="btn" name="adult" value="1">I’m 18 or older</button></div></form></dialog>
@endif
@stack('scripts')
<script>document.querySelectorAll('[data-app-toast]').forEach(toast => { window.setTimeout(() => toast.remove(), 3000); });</script>
</body></html>
