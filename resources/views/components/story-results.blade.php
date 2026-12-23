<div class="grid3">@forelse($stories as $story)<x-card :story="$story"/>@empty<p>No stories match those filters. <a href="/submit-story">Share yours →</a></p>@endforelse</div>{{ $stories->links() }}
