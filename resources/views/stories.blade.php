@extends('layout')
@section('content')
<div class="intro center"><h1>{{ $title }}</h1><p>{{ $description }}</p></div>
@if(isset($categories))
<div class="browse-toolbar category-tabs"><div class="chip-scroller-wrap"><button class="scroll-control" data-scroll="left" aria-label="Scroll category tabs left">‹</button><div class="chip-scroller" id="category-tabs"><a class="chip selected" href="/categories">All categories</a>@foreach($filters as $cat)<a class="chip" href="/categories#{{ $cat->slug }}">{{ $cat->name }}</a>@endforeach</div><button class="scroll-control" data-scroll="right" aria-label="Scroll category tabs right">›</button></div><a class="filter-trigger" href="/stories"><i data-lucide="sliders-horizontal"></i> Filters</a></div>
<div class="grid3 categories">@foreach($categories as $category)
<a class="card" href="/categories/{{ $category->slug }}"><div class="picture"><img @if(str_starts_with($category->photo,"c") && strlen($category->photo)==2) srcset="/photos/{{ $category->photo }}-sm.webp 320w, /photos/{{ $category->photo }}.webp 358w" sizes="(max-width:700px) 91vw,30vw" @endif src="/photos/{{ $category->photo }}.webp" alt=""></div>
<div class="copy"><h2>{{ $category->name }}</h2><p>{{ $category->description }}</p><div class="row">{{ $category->stories_count }} {{ Str::plural('story',$category->stories_count) }} <strong>Explore →</strong></div></div></a>
@endforeach</div>
{{ $categories->links() }}
<section><div class="row"><h2>Popular this week</h2><a href="/stories">View all stories →</a></div>
<div class="grid3">@foreach($popular as $story)<x-card :story="$story" compact/>@endforeach</div></section>
<div class="box blush row"><div><h2>Have a story to share?</h2>Share your experience, confession, advice, or relationship story — completely anonymously.</div><a class="btn" href="/submit-story">Submit Your Story →</a></div>
@else
<div class="browse-toolbar"><div class="chip-scroller-wrap"><button class="scroll-control" data-scroll="left" aria-label="Scroll categories left">‹</button><div class="chip-scroller" id="story-chips"><a class="chip {{ !request('category')?'selected':'' }}" href="/stories">All stories</a>@foreach($filters as $cat)<a class="chip {{ request('category')===$cat->slug?'selected':'' }}" href="/stories?category={{ $cat->slug }}">{{ $cat->name }}</a>@endforeach</div><button class="scroll-control" data-scroll="right" aria-label="Scroll categories right">›</button></div><button class="filter-trigger" type="button" data-filter-open><i data-lucide="sliders-horizontal"></i> Filters</button></div>
<div id="story-results"><div class="grid3">@forelse($stories as $story)<x-card :story="$story"/>@empty<p>No stories here yet. <a href="/submit-story">Share yours →</a></p>@endforelse</div>{{ $stories->links() }}</div>
<div class="filter-backdrop" data-filter-close hidden></div><aside class="filter-drawer" data-filter-drawer aria-hidden="true"><div class="drawer-head"><div><strong class="eyebrow">Refine the collection</strong><h2>Filters</h2></div><button type="button" class="drawer-close" data-filter-close aria-label="Close filters">×</button></div><form id="story-filters" class="filter-form">
<label>Category<select name="category"><option value="">All categories</option>@foreach($filters as $cat)<option value="{{ $cat->slug }}" @selected(request('category')===$cat->slug)>{{ $cat->name }}</option>@endforeach</select></label>
<fieldset><legend>Story type</legend><label class="choice"><input type="radio" name="type" value="" checked> All stories</label><label class="choice"><input type="radio" name="type" value="featured"> Featured</label><label class="choice"><input type="radio" name="type" value="community"> Community</label></fieldset>
<label>Reading time<select name="reading"><option value="">Any length</option><option value="short">Under 8 minutes</option><option value="medium">8–12 minutes</option><option value="long">13+ minutes</option></select></label>
<fieldset><legend>Access</legend><label class="choice"><input type="radio" name="premium" value="" checked> All stories</label><label class="choice"><input type="radio" name="premium" value="free"> Free to read</label><label class="choice"><input type="radio" name="premium" value="premium"> Premium stories</label></fieldset>
<label>Sort by<select name="sort"><option value="latest">Latest</option><option value="popular">Most popular</option><option value="shortest">Shortest read</option></select></label><div class="drawer-actions"><button type="button" class="outlineBtn" data-filter-clear>Clear filters</button><button type="submit" class="btn">Apply filters</button></div></form></aside>
@endif
@endsection
