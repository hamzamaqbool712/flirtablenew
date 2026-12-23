@props(['story','compact'=>false,'home'=>false])
<a href="/stories/{{ $story->slug }}" {{ $attributes->class(['card','smallcard'=>$compact]) }}>
@php($listingImage = $home ? ($story->coverImage ?: $story->thumbnailImage) : ($story->thumbnailImage ?: $story->coverImage))
<div class="picture"><img @if(!$listingImage && is_numeric($story->photo)&&$story->photo<=6) data-inset @endif src="{{ $listingImage ? asset($listingImage->path) : '/photos/'.$story->photo.'.webp' }}" alt="{{ $listingImage?->alt_text ?: $story->title }}" loading="lazy">
@if($home)<b class="label">{{ $story->category->name }}</b>@endif</div>
<div class="copy">@unless($home)<strong>{{ $story->category->name }}</strong>@endunless
<h3>{{ $story->title }}</h3><p>{{ $story->excerpt }}</p>
<div class="row"><span>@if($home)<i data-lucide="user-round"></i> {{ $story->byline }}@else<i data-lucide="book-open"></i>@endif</span>
<span>@if($story->premium)♛ Premium · @endif<i data-lucide="clock"></i> {{ $story->minutes }} min read</span></div></div></a>
