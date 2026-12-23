@extends('layout')
@section('content')
<div class="split mt-8"><div><h1>Review Your Story</h1><p>Review your story, check the details and SEO settings, then continue to submit for approval.</p>
@include('steps',['step'=>2])
<article class="box stack"><span class="badge self-start">{{ $story->category->name }}</span><h1>{{ $story->title }}</h1>
<div>{{ $story->byline }}　 |　 Estimated reading time: {{ $story->minutes }} min</div>
<div class="prose">{!! $story->html() !!}</div>
<form class="row border-t pt-5" method="post" action="/review-story">@csrf<input type="hidden" name="id" value="{{ $story->id }}"><input type="hidden" name="revision" value="{{ $story->revision }}"><a class="outlineBtn" href="/submit-story?id={{ $story->id }}">← Back to editing</a><button class="btn">Continue to submit →</button></form></article></div>
<aside>
<details open class="box blush"><summary>⚙　Story settings</summary>Post anonymously　 {{ $story->anonymous?'Yes':'No' }}<br>Display name　 {{ $story->byline }}<br>Estimated reading time　 {{ $story->minutes }} min<br>Audience　 <span class="badge">18+ Adults Only</span></details>
<details open class="box blush"><summary>SEO Settings</summary>@foreach(['SEO title'=>$story->seo->seo_title,'Meta description'=>$story->seo->description,'Focus keyword'=>$story->seo->keyword,'URL slug'=>$story->slug,'SEO score'=>$story->seo->score.'/100'] as $key=>$value)<div class="grid grid-cols-[35%_1fr] my-2"><b>{{ $key }}</b>{{ $value }}</div>@endforeach</details>
<details class="box blush"><summary>Writing guidelines</summary>Respect privacy, obtain consent and keep stories non-explicit.</details>
<details open class="box blush"><summary>Private until approved</summary>Your story will remain private until it has been reviewed and approved by our team.</details>
<a class="outlineBtn" target="_blank" href="/preview/{{ $story->id }}">Preview on website</a>
<div class="box"><h3>SEO preview</h3><b class="text-blue-800">{{ $story->seo->seo_title }} | VibeStories</b><p class="text-green-800">{{ url('stories/'.$story->slug) }}</p>{{ $story->seo->description }}</div></aside></div>
@endsection
