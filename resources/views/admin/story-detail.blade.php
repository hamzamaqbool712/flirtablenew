@extends('admin.layout')

@section('admin-content')
<div class="admin-page-head">
    <div>
        <div class="admin-breadcrumb"><a href="{{ route('admin.panel', 'stories') }}">Stories</a> <span>/</span> {{ $story->title }}</div>
        <h1>Edit story</h1>
        <p>Update the article, publication settings, and search metadata.</p>
    </div>
    <a class="outlineBtn" href="{{ route('story', $story->slug) }}" target="_blank">View story</a>
</div>
<form class="admin-story-editor" method="post" action="{{ url('/admin/stories/'.$story->id) }}">
    @csrf
    <div class="admin-editor-grid">
        <div class="settings-stack">
            <section class="admin-card">
                <div class="admin-card-head"><div><h2>Article</h2><p>Content shown to readers.</p></div><span class="status-badge {{ $story->status }}">{{ Str::headline($story->status) }}</span></div>
                <div class="editor-fields">
                    <label>Title<input name="title" required value="{{ old('title', $story->title) }}"></label>
                    <label>Slug<input name="slug" value="{{ old('slug', $story->slug) }}"></label>
                    <label>Category ID<input name="category_id" type="number" value="{{ old('category_id', $story->category_id) }}"></label>
                    <label>Author/display name<input name="alias" value="{{ old('alias', $story->alias) }}"></label>
                    <label>Publication date and time<input name="published_at" type="datetime-local" value="{{ old('published_at', $story->published_at?->format('Y-m-d\\TH:i')) }}"></label>
                    <label class="full">Excerpt<textarea name="excerpt" rows="3">{{ old('excerpt', $story->excerpt) }}</textarea></label>
                    <label class="full">Content<textarea name="body" rows="14">{{ old('body', $story->body) }}</textarea></label>
                    <label>Status<select class="select-like" name="status"><option value="draft" @selected($story->status === 'draft')>Draft</option><option value="pending" @selected($story->status === 'pending')>Pending</option><option value="published" @selected($story->status === 'published')>Published</option><option value="rejected" @selected($story->status === 'rejected')>Rejected</option><option value="archived" @selected($story->status === 'archived')>Archived</option></select></label>
                    <label class="toggle-field">Premium <input class="switch" type="checkbox" name="premium" value="1" @checked($story->premium)></label>
                </div>
            </section>
            <section class="admin-card">
                <div class="admin-card-head"><div><h2>SEO metadata</h2><p>Score updates whenever the article is saved.</p></div><strong class="seo-score-large">{{ $story->seo?->score ?? 0 }}/100</strong></div>
                <div class="seo-progress"><span style="width: {{ $story->seo?->score ?? 0 }}%"></span></div>
                <div class="editor-fields">
                    <label>SEO title<input name="seo_title" value="{{ old('seo_title', $story->seo?->seo_title ?: $story->title) }}"></label>
                    <label>Focus keyword<input name="keyword" value="{{ old('keyword', $story->seo?->keyword) }}"></label>
                    <label>Secondary keywords<input name="secondary" value="{{ old('secondary', $story->seo?->secondary) }}"></label>
                    <label>Canonical URL<input name="canonical_url" type="url" value="{{ old('canonical_url', $story->seo?->canonical_url ?: route('story', $story->slug)) }}"></label>
                    <label class="full">Meta description<textarea name="meta_description" rows="3">{{ old('meta_description', $story->seo?->description ?: $story->excerpt) }}</textarea></label>
                    <label>Open Graph title<input name="og_title" value="{{ old('og_title', $story->seo?->og_title ?: $story->title) }}"></label>
                    <label>Open Graph image<input name="og_image" value="{{ old('og_image', $story->seo?->og_image) }}"></label>
                    <label class="full">Open Graph description<textarea name="og_description" rows="2">{{ old('og_description', $story->seo?->og_description ?: $story->excerpt) }}</textarea></label>
                    <label>Twitter title<input name="twitter_title" value="{{ old('twitter_title', $story->seo?->twitter_title ?: $story->title) }}"></label>
                    <label>Twitter image<input name="twitter_image" value="{{ old('twitter_image', $story->seo?->twitter_image) }}"></label>
                    <label class="full">Twitter description<textarea name="twitter_description" rows="2">{{ old('twitter_description', $story->seo?->twitter_description ?: $story->excerpt) }}</textarea></label>
                    <label>Robots<select class="select-like" name="robots"><option value="index,follow" @selected(($story->seo?->robots ?: 'index,follow') === 'index,follow')>Index, follow</option><option value="noindex,nofollow" @selected($story->seo?->robots === 'noindex,nofollow')>No index, no follow</option></select></label>
                    <label>Schema type<input name="schema_type" value="{{ old('schema_type', $story->seo?->schema_type ?: 'Article') }}"></label>
                    <label>Image alt text<input name="image_alt" value="{{ old('image_alt', $story->seo?->image_alt ?: $story->title) }}"></label>
                    <label class="toggle-field">Include in sitemap <input class="switch" type="checkbox" name="sitemap_included" value="1" @checked($story->seo?->sitemap_included ?? true)></label>
                </div>
                @if($story->seo)
                    <ul class="seo-missing-list">@forelse($story->seo->missingItems($story) as $item)<li>{{ $item }}</li>@empty<li class="good">SEO metadata is complete.</li>@endforelse</ul>
                @endif
            </section>
        </div>
        <aside class="settings-stack">
            <section class="admin-card story-summary-card"><img src="{{ asset('photos/'.$story->photo.'.webp') }}" alt="{{ $story->seo?->image_alt ?: $story->title }}"><h2>{{ $story->title }}</h2><p>By {{ $story->byline }}</p><dl><div><dt>Published</dt><dd>{{ optional($story->published_at)->format('M d, Y') ?: 'Not published' }}</dd></div><div><dt>Views</dt><dd>{{ number_format($story->popularity) }}</dd></div><div><dt>Reading time</dt><dd>{{ $story->minutes }} min</dd></div></dl></section>
            <button class="btn save-wide" type="submit">✓ Save story</button>
        </aside>
    </div>
</form>
@endsection
