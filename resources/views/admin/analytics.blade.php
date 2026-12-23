@extends('admin.layout')

@section('admin-content')
<div class="admin-page-head">
    <div><div class="admin-breadcrumb">VibeStories <span>/</span> Analytics</div><h1>Analytics</h1><p>Admin-only visitor, engagement, and revenue insights.</p></div>
</div>

<form class="admin-card analytics-filters" method="get" action="{{ route('admin.analytics') }}">
    <label>Period<select class="select-like" name="range"><option value="today" @selected($filters['range'] === 'today')>Today</option><option value="7" @selected($filters['range'] === '7')>Last 7 days</option><option value="30" @selected($filters['range'] === '30')>Last 30 days</option><option value="90" @selected($filters['range'] === '90')>Last 90 days</option><option value="custom" @selected($filters['range'] === 'custom')>Custom range</option></select></label>
    <label>Start date<input type="date" name="start_date" value="{{ $filters['start_date'] }}"></label>
    <label>End date<input type="date" name="end_date" value="{{ $filters['end_date'] }}"></label>
    <label>Country<input name="country" value="{{ $filters['country'] }}" placeholder="All countries"></label>
    <label>Event type<input name="event_type" value="{{ $filters['event_type'] }}" placeholder="All events"></label>
    <button class="btn" type="submit">Apply filters</button>
</form>

<div class="analytics-metrics">@foreach($metrics as [$label, $value])<article class="metric-card"><small>{{ $label }}</small><strong>{{ $value }}</strong></article>@endforeach</div>

<div class="analytics-columns">
    <section class="admin-card"><div class="admin-card-head"><div><h2>Visitor trends</h2><p>Tracked events by date in the selected period.</p></div></div><div class="analytics-bars">@forelse($visitorTrend as $point)<div><span style="height: {{ min(100, max(8, $point['total'] * 100 / max(1, $visitorTrend->max('total')))) }}%"></span><small>{{ $point['day'] }}</small></div>@empty<p class="admin-empty">No events recorded for this period.</p>@endforelse</div></section>
    <section class="admin-card"><div class="admin-card-head"><div><h2>Device breakdown</h2><p>Devices reported by tracked events.</p></div></div><div class="analytics-list">@forelse($deviceBreakdown as $row)<div><span>{{ Str::headline($row->name) }}</span><strong>{{ number_format($row->total) }}</strong></div>@empty<p class="admin-empty">No device data.</p>@endforelse</div></section>
</div>

<div class="analytics-columns">
<section class="admin-card"><div class="admin-card-head"><div><h2>Visitors by country</h2><p>Country totals are visible only to administrators.</p></div></div><div class="responsive-table"><table class="analytics-table"><thead><tr><th>Country</th><th>Visitors</th><th>Profile views</th><th>Story views</th></tr></thead><tbody>@forelse($countryRows as $row)<tr><td>{{ \App\Support\CountryFlags::emoji($row->name) }} {{ $row->name }}</td><td>{{ number_format($row->visitors) }}</td><td>{{ number_format($row->profile_views) }}</td><td>{{ number_format($row->story_views) }}</td></tr>@empty<tr><td colspan="4">No country data.</td></tr>@endforelse</tbody></table></div></section>
    <section class="admin-card"><div class="admin-card-head"><div><h2>Traffic sources</h2><p>Referrers and tracked entry points.</p></div></div><div class="analytics-list">@forelse($sourceBreakdown as $row)<div><span>{{ $row->name }}</span><strong>{{ number_format($row->total) }}</strong></div>@empty<p class="admin-empty">No source data.</p>@endforelse</div></section>
</div>

<div class="analytics-columns">
    <section class="admin-card"><div class="admin-card-head"><div><h2>Top profiles</h2><p>Most viewed profiles in this period.</p></div></div><div class="analytics-list">@forelse($topProfiles as $profile)<div><span>{{ $profile->name }}</span><strong>{{ number_format($profileCounts->get($profile->id)) }}</strong></div>@empty<p class="admin-empty">No profile views.</p>@endforelse</div></section>
    <section class="admin-card"><div class="admin-card-head"><div><h2>Top stories</h2><p>Most viewed stories in this period.</p></div></div><div class="analytics-list">@forelse($topStories as $story)<div><span>{{ Str::limit($story->title, 42) }}</span><strong>{{ number_format($storyCounts->get($story->id)) }}</strong></div>@empty<p class="admin-empty">No story views.</p>@endforelse</div></section>
</div>
@endsection
