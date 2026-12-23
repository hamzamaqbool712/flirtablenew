@extends('layout')
@section('content')
<section class="max-w-3xl mx-auto"><strong class="eyebrow">VibeStories</strong><h1>{{ $title }}</h1><p class="whitespace-pre-line my-6">{{ $description }}</p>
@foreach($links??[] as $link)<a class="box block my-3" href="/info/{{ $link->slug }}">{{ $link->title }} →</a>@endforeach
<a class="btn" href="/stories">Explore stories →</a></section>
@endsection
