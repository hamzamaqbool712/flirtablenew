@extends('layout')
@section('content')
<section class="hero"><div><strong class="eyebrow">Issue No. 27 — February 2026</strong>
<h1>Where honest<br>stories find<br>a home.</h1>
<p>A curated collection of mature romance and relationship stories, written by real people, for adults who appreciate authentic, emotionally rich experiences.</p>
<div class="row"><a href="/stories" class="btn">Read Stories <i data-lucide="arrow-right"></i></a><a class="under" href="/categories">Browse Categories</a></div></div>
@php($featuredImage = $featured->coverImage ?: $featured->thumbnailImage)
<a class="feature" href="/stories/{{ $featured->slug }}"><img @if(!$featuredImage && $featured->photo === 'hero') srcset="/photos/hero-sm.webp 320w, /photos/hero.webp 388w" sizes="(max-width:700px) 91vw, 54vw" @endif fetchpriority="high" src="{{ $featuredImage ? asset($featuredImage->path) : '/photos/'.$featured->photo.'.webp' }}" alt="{{ $featuredImage?->alt_text ?: $featured->title }}"><div class="box"><strong class="eyebrow">Featured story</strong><h3>{{ $featured->title }}</h3><small><i data-lucide="book-open"></i> Romance　 •　 <i data-lucide="clock"></i> {{ $featured->minutes }} min read</small></div></a>
</section>
<section id="latest"><strong class="eyebrow">Fresh from our community</strong>
<div class="row"><div><h2>Latest Stories</h2><p>New and noteworthy stories from our community of adult writers.</p></div><a href="/stories">View all stories →</a></div>
<div class="grid3 latest">@foreach($latest as $story)<x-card :story="$story" home/>@endforeach</div>
@if($latest->hasPages())<div class="pills justify-end mt-2 text-sm">
@if(!$latest->onFirstPage())<a href="{{ $latest->previousPageUrl() }}">← Previous</a>@endif
@if($latest->hasMorePages())<a href="{{ $latest->nextPageUrl() }}">Next →</a>@endif
</div>@endif</section>
<section class="trend"><strong class="eyebrow">On the rise</strong><h2>Trending this week</h2><p>The stories our readers are loving right now.</p>
<div class="grid4">@foreach($trending as $story)@php($trendingImage = $story->thumbnailImage ?: $story->coverImage)<a href="/stories/{{ $story->slug }}"><img loading="lazy" src="{{ $trendingImage ? asset($trendingImage->path) : '/photos/'.$story->photo.'.webp' }}" alt="{{ $trendingImage?->alt_text ?: $story->title }}"><h3>{{ $story->title }}</h3><small>{{ $story->category->name }}　 •　 {{ $story->minutes }} min read</small></a>@endforeach</div></section>
<section><strong class="eyebrow">Find your kind of story</strong><h2>Browse by Category</h2><p>Explore stories by theme, mood, and relationship experience.</p>
<div class="grid3 themes">@foreach($themes as $slug=>$desc)<a href="/categories/{{ $slug }}" style="background-image:linear-gradient(transparent,#2b1412ed),url(/photos/{{ $slug }}.webp)"><h3>{{ Str::headline($slug) }}</h3>{{ $desc }}<i data-lucide="chevron-right"></i></a>@endforeach</div></section>
@php($pickImage = $pick?->coverImage ?: $pick?->thumbnailImage)
<section class="pick"><img loading="lazy" src="{{ $pickImage ? asset($pickImage->path) : '/photos/editor.webp' }}" alt="{{ $pickImage?->alt_text ?: $pick?->title ?: 'Editor’s pick' }}"><div><strong class="eyebrow">Editor’s pick</strong><h2>{{ $pick->title }}</h2><p>{{ $pick->excerpt }}</p><small>♛ Premium　 •　 {{ $pick->minutes }} min read</small><br><a href="/stories/{{ $pick->slug }}" class="btn">Read the Full Story →</a></div></section>
<section id="updates"><strong class="eyebrow">The VibeStories community</strong><div class="row"><div><h2>Latest Community Updates</h2><p>News, writing tips, and highlights from around the community.</p></div><a href="/info/updates">View all updates →</a></div>
<div class="box updates">@foreach($updates as $update)<a href="/info/{{ $update->slug }}"><i data-lucide="{{ ['megaphone','pencil','users','star'][$loop->index] }}"></i><strong class="eyebrow">{{ ['Announcement','Writing','Community','Highlight'][$loop->index] }}</strong><h3>{{ $update->title }}</h3><small>{{ $update->updated_at->diffForHumans() }}</small></a>@endforeach</div></section>
@endsection
