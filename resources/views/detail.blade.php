@extends('layout')
@push('head')
<meta property="og:type" content="article">
<meta property="og:url" content="{{ url('/stories/'.$story->slug) }}">
<meta name="robots" content="{{ $story->seo?->robots ?: 'index,follow' }}">
@if($story->status==='published')
<meta name="keywords" content="{{ $story->seo?->keyword }}, {{ $story->seo?->secondary }}">
<script type="application/ld+json">{!! json_encode(['@context'=>'https://schema.org','@type'=>$story->seo?->schema_type ?: 'Article','headline'=>$story->title,'description'=>$story->excerpt,'url'=>url('/stories/'.$story->slug),'datePublished'=>$story->published_at?->toAtomString(),'dateModified'=>$story->updated_at?->toAtomString(),'image'=>$story->coverImage ? asset($story->coverImage->path) : asset('photos/'.$photo.'.webp'),'author'=>['@type'=>'Person','name'=>$story->byline],'isAccessibleForFree'=>!$story->premium], JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT) !!}</script>
@endif
@endpush
@section('content')
<div class="split reading">
<article><a href="/stories">Stories</a> / <a href="/categories/{{ $story->category->slug }}">{{ $story->category->name }}</a>
<h1>{{ $story->title }}</h1><em>{{ $story->excerpt }}</em>
<div class="pills my-5">@if($photo==='lake')<img src="/photos/elena.webp" class="rounded-full" alt="">@endif<b>By {{ $story->byline }}</b>　<i data-lucide="calendar-days"></i>{{ $story->published_at?->format('M j, Y') ?? 'Private preview' }}　<i data-lucide="book-open"></i>{{ $story->minutes }} min read
@auth<form method="post" action="/save/{{ $story->id }}" class="story-save-form">@csrf<button class="story-save-button {{ $saved ? 'is-saved' : '' }}" type="submit" aria-label="{{ $saved ? 'Remove story from saved stories' : 'Save story' }}" title="{{ $saved ? 'Remove from saved stories' : 'Save story' }}"><i data-lucide="heart"></i></button></form>@endauth</div>
<img @if($story->coverImage) data-lightbox-source="{{ asset($story->coverImage->path) }}" data-lightbox-alt="{{ $story->coverImage->alt_text ?: $story->title }}" @elseif(is_numeric($photo)&&$photo<=6) data-inset @endif class="cover" src="{{ $story->coverImage ? asset($story->coverImage->path) : '/photos/'.$photo.'.webp' }}" alt="{{ $story->coverImage?->alt_text ?: $story->title }}" loading="lazy">
@if(($galleryImages ?? collect())->isNotEmpty())<section class="story-detail-gallery" aria-label="Story gallery">@foreach($galleryImages as $galleryImage)<img src="{{ asset($galleryImage->path) }}" data-lightbox-source="{{ asset($galleryImage->path) }}" data-lightbox-alt="{{ $galleryImage->alt_text ?: $galleryImage->title }}" alt="{{ $galleryImage->alt_text ?: $galleryImage->title }}" loading="lazy">@endforeach</section>@endif
@if($allowed)<div class="prose">{!! $story->html() !!}</div>
@elseif(session('adult')||auth()->check())<div class="box blush"><h2>Premium story</h2><a href="/premium" class="btn">Unlock this story →</a></div>@endif
@if($story->status==='published')
<div class="pills border-t pt-4 mt-6"><b>Share this story</b><button id="copy" class="badge" aria-label="Copy link"><i data-lucide="link"></i></button>
@foreach(['facebook'=>'https://www.facebook.com/sharer/sharer.php?u=','X'=>'https://twitter.com/intent/tweet?url=','Email'=>'mailto:?body='] as $label=>$link)<a class="badge" href="{{ $link.urlencode(url()->current()) }}">{{ $label }}</a>@endforeach
@auth<span class="saved-story-label">{{ $saved ? 'Saved to your stories' : 'Save this story from the heart icon above' }}</span>@endauth</div>
@endif
</article>
<aside><div class="box blush flex gap-3 items-center"><i data-lucide="shield-check"></i><strong>18+ community • Consent and respect • Privacy protected</strong></div>
<h2>Related Stories</h2>@foreach($related->take(3) as $item)<x-card :story="$item" compact/>@endforeach</aside></div>
@if($related->count()>3)<section><h2 class="rule">Read Next</h2><div class="grid3">@foreach($related->skip(3) as $item)<x-card :story="$item"/>@endforeach</div></section>@endif
@endsection
