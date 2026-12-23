@extends('layout')

@section('content')
@php($videoCalls = $videoCalls ?? false)
<div class="intro center discover-intro">
    <h1>{{ $videoCalls ? 'Video Calls' : 'Discover people' }}</h1>
    <p>{{ $videoCalls ? 'Connect with like-minded people who are available for a conversation.' : 'Connect only when both people choose to share their contact details.' }}</p>
</div>

<div class="discover-toolbar">
    <div class="chip-scroller-wrap">
        <button class="scroll-control" data-scroll="left" aria-label="Scroll filters left">‹</button>
        <div class="chip-scroller" data-chip-scroller>
            <a class="chip selected" href="{{ url($videoCalls ? '/video-calls' : '/discover') }}">All</a>
            @if($videoCalls)
                <button class="chip" data-discover-filter="online" data-value="online">● Available now</button>
                <button class="chip" data-discover-filter="method" data-value="whatsapp">◉ WhatsApp</button>
                <button class="chip" data-discover-filter="method" data-value="phone">⌕ Phone</button>
                <button class="chip" data-discover-filter="country" data-value="United States">{{ \App\Support\CountryFlags::emoji('United States') }} United States</button>
                <button class="chip" data-discover-filter="country" data-value="United Kingdom">{{ \App\Support\CountryFlags::emoji('United Kingdom') }} United Kingdom</button>
                <button class="chip" data-discover-filter="country" data-value="Canada">{{ \App\Support\CountryFlags::emoji('Canada') }} Canada</button>
                <button class="chip" data-discover-filter="gender" data-value="men">Men</button>
                <button class="chip" data-discover-filter="gender" data-value="women">Women</button>
                <button class="chip" data-discover-filter="online" data-value="online">◷ Recently active</button>
            @else
                <button class="chip" data-discover-filter="method" data-value="whatsapp">◉ WhatsApp</button>
                <button class="chip" data-discover-filter="method" data-value="phone">⌕ Phone</button>
                <button class="chip" data-discover-filter="country" data-value="United States">{{ \App\Support\CountryFlags::emoji('United States') }} United States</button>
                <button class="chip" data-discover-filter="country" data-value="United Kingdom">{{ \App\Support\CountryFlags::emoji('United Kingdom') }} United Kingdom</button>
                <button class="chip" data-discover-filter="country" data-value="Canada">{{ \App\Support\CountryFlags::emoji('Canada') }} Canada</button>
                <button class="chip" data-discover-filter="online" data-value="online">▣ Online</button>
            @endif
        </div>
        <button class="scroll-control" data-scroll="right" aria-label="Scroll filters right">›</button>
    </div>
    <button class="filter-trigger" type="button" data-filter-open><i data-lucide="sliders-horizontal"></i> Filters</button>
</div>

<div id="discover-results">@include('components.contact-results', ['videoCalls' => $videoCalls])</div>

<div class="filter-backdrop" data-filter-close hidden></div>
<aside class="filter-drawer" data-filter-drawer aria-hidden="true">
    <div class="drawer-head"><div><strong class="eyebrow">Find your people</strong><h2>Filters</h2></div><button type="button" class="drawer-close" data-filter-close aria-label="Close filters">×</button></div>
    <form id="discover-filters" class="filter-form">
        <input type="hidden" name="country" value="">
        <input type="hidden" name="method" value="">
        <input type="hidden" name="availability" value="">
        <input type="hidden" name="gender" value="">
        <input type="hidden" name="online" value="">
        <input type="hidden" name="available" value="">
        <div class="modern-select" data-modern-select data-name="country"><span>Country</span><button type="button" data-modern-trigger>All countries <i data-lucide="chevron-down"></i></button><div class="modern-options"><button type="button" data-value="">All countries</button><button type="button" data-value="United States">{{ \App\Support\CountryFlags::emoji('United States') }} United States</button><button type="button" data-value="United Kingdom">{{ \App\Support\CountryFlags::emoji('United Kingdom') }} United Kingdom</button><button type="button" data-value="Canada">{{ \App\Support\CountryFlags::emoji('Canada') }} Canada</button></div></div>
        <div class="modern-select" data-modern-select data-name="method"><span>Contact method</span><button type="button" data-modern-trigger>Any method <i data-lucide="chevron-down"></i></button><div class="modern-options"><button type="button" data-value="">Any method</button><button type="button" data-value="whatsapp">◉ WhatsApp</button><button type="button" data-value="phone">⌕ Phone</button></div></div>
        <div class="modern-select" data-modern-select data-name="availability"><span>Availability</span><button type="button" data-modern-trigger>Everyone <i data-lucide="chevron-down"></i></button><div class="modern-options"><button type="button" data-value="">Everyone</button><button type="button" data-value="available">Available to connect</button><button type="button" data-value="online">Online now</button></div></div>
        <fieldset class="custom-fieldset"><legend>Gender preference</legend><div class="pill-options"><button type="button" class="selected" data-radio-group="gender" data-value="">Everyone</button><button type="button" data-radio-group="gender" data-value="women">Women</button><button type="button" data-radio-group="gender" data-value="men">Men</button></div></fieldset>
        <label class="custom-toggle-row"><span><b>Online status</b><small>Show people online now</small></span><button type="button" class="custom-toggle" data-toggle-filter="online" aria-pressed="false"><span></span></button></label>
        <label class="range-field"><span><b>Age range</b><output data-age-output>18–65+</output></span><input type="range" min="18" max="65" value="65" data-age-range aria-label="Maximum age"></label>
        <div class="drawer-actions"><button type="button" class="outlineBtn" data-filter-clear>Clear filters</button><button type="submit" class="btn">Apply filters</button></div>
    </form>
</aside>
@endsection
