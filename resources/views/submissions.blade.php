@extends('layout')
@section('content')
<div class="row intro"><div><h1>My submissions</h1><p>Manage your stories, track their review status, and keep them optimized for more readers.</p></div><a class="box blush" href="/premium"><h3>♛ Premium Member</h3>{{ $current?'Active':'Explore premium access →' }}</a></div>
<div class="pills border-b pb-4">@foreach($statuses as $key=>$name)<a href="/submissions?status={{ $key }}" class="{{ $status===$key?'btn':'outlineBtn' }}">{{ $name }} ({{ $key==='all'?$counts->sum():($counts[$key]??0) }})</a>@endforeach</div>
<div class="row my-5">{{ $stories->total() }} submissions<a class="btn" href="/submit-story"><i data-lucide="pencil"></i> Write a new story</a></div>
@if($stories->count())<div class="tablebox"><table><thead class="blush"><tr>@foreach(['Title','Category','Date','Status','SEO Score ⓘ','Actions'] as $name)<th>{{ $name }}</th>@endforeach</tr></thead>
<tbody>@foreach($stories as $story)<tr><td><div class="flex gap-4 items-center"><img src="/photos/{{ $story->photo }}.webp" alt=""><div><h3>{{ $story->title }}</h3>{{ Str::limit($story->excerpt,40) }}</div></div></td>
<td><span class="badge">{{ $story->category->name }}</span></td><td>{{ $story->updated_at->format('M j, Y') }}</td><td><span class="badge {{ $story->status }}">{{ $statuses[$story->status] }}</span></td><td>{{ $story->seo?->score??0 }} / 100</td>
<td><div class="pills"><a class="outlineBtn" href="/submit-story?id={{ $story->id }}">Edit</a><a class="outlineBtn" href="/preview/{{ $story->id }}">View</a><button class="outlineBtn" data-modal="delete{{ $story->id }}">Delete</button></div>
<dialog id="delete{{ $story->id }}"><h3>Delete {{ $story->title }}?</h3><form method="post" action="/submissions/{{ $story->id }}" class="row mt-6">@csrf @method('DELETE')<button formmethod="dialog">Cancel</button><button class="btn">Delete story</button></form></dialog></td></tr>@endforeach</tbody></table></div>{{ $stories->links() }}
@else<div class="box blush center py-12"><h2>No submissions yet</h2><p>Share your first story with the VibeStories community.</p><a class="btn mt-5" href="/submit-story">Write a new story</a></div>@endif
@endsection
