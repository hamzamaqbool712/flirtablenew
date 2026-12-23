@extends('layout')
@section('content')
@include('steps',['step'=>3])
<div class="split success"><div class="box center stack"><i data-lucide="circle-check" class="badge"></i><h1>Your story has been submitted</h1><p>Thank you for sharing your experience with the VibeStories community.</p>
<div class="box blush row text-left"><div><h2>{{ $story->title }}</h2>{{ $story->category->name }}　 |　 {{ $story->byline }}　 |　 Submitted just now</div><span class="badge">Pending review</span></div>
<div class="box blush text-left"><h3>Your story is private until it’s approved.</h3>It won’t be visible to other members yet. Our team will review your submission to make sure it meets our community guidelines before it’s published.</div>
<div class="pills justify-center"><a class="btn" href="/submissions">View my submissions</a><a class="outlineBtn" href="/submit-story">Write another story</a></div><a class="underline" href="/stories">Back to Stories</a></div>
<div class="box blush stack"><div><h2>What happens next?</h2>Here’s what to expect after you submit your story.</div>
@foreach(['Review'=>'Our team will read your story and check it meets our community guidelines.','Approval'=>'If it fits, we’ll approve it for publication and get it ready to go live.','Published'=>'Your story will become visible to the community in the chosen category.'] as $stage=>$text)<div class="flex gap-5"><b class="badge self-start">{{ $loop->iteration }}</b><div><h3>{{ $stage }}</h3>{{ $text }}</div></div>@endforeach<hr><div><h3>Your privacy is important</h3>Stories can be shared anonymously, and VibeStories is an 18+ adults-only community.</div></div></div>
@endsection
