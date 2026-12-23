@extends('admin.layout')

@section('admin-content')
<div class="admin-page-head">
    <div><div class="admin-breadcrumb"><a href="{{ route('admin.panel', 'stories') }}">Stories</a> <span>/</span> New story</div><h1>Create story</h1><p>Create the article in the full editor. Nothing is hidden in a drawer.</p></div>
    <a class="outlineBtn" href="{{ route('admin.panel', 'stories') }}">Cancel</a>
</div>
<form class="admin-story-editor" method="post" action="{{ url('/admin/stories') }}">
    @csrf
    <div class="admin-editor-grid">
        <div class="settings-stack">
            <section class="admin-card"><div class="admin-card-head"><div><h2>Article</h2><p>Content shown to readers.</p></div><span class="status-badge draft">Draft</span></div><div class="editor-fields">
                <label>Title<input name="title" required value="{{ old('title') }}"></label>
                <label>Slug<input name="slug" value="{{ old('slug') }}"></label>
                <label>Category<select class="select-like" name="category_id">@foreach($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</select></label>
                <label>Author/display name<input name="alias" value="{{ old('alias') }}"></label>
                <label class="full">Excerpt<textarea name="excerpt" rows="4">{{ old('excerpt') }}</textarea></label>
                <label class="full">Complete content<textarea name="body" rows="18" required>{{ old('body') }}</textarea></label>
                <label>Publication date and time<input name="published_at" type="datetime-local" value="{{ old('published_at') }}"></label>
                <label>Status<select class="select-like" name="status"><option value="draft">Draft</option><option value="pending">Pending review</option><option value="published">Published</option></select></label>
                <label class="toggle-field">Premium <input class="switch" type="checkbox" name="premium" value="1"></label>
                <label class="toggle-field">Anonymous <input class="switch" type="checkbox" name="anonymous" value="1"></label>
            </div></section>
            <section class="admin-card"><div class="admin-card-head"><div><h2>SEO metadata</h2><p>Complete metadata before publishing.</p></div></div><div class="editor-fields">
                <label>SEO title<input name="seo_title" value="{{ old('seo_title') }}"></label><label>Focus keyword<input name="keyword" value="{{ old('keyword') }}"></label><label>Secondary keywords<input name="secondary" value="{{ old('secondary') }}"></label><label>Canonical URL<input name="canonical_url" type="url" value="{{ old('canonical_url') }}"></label><label class="full">Meta description<textarea name="meta_description" rows="3">{{ old('meta_description') }}</textarea></label><label>Open Graph title<input name="og_title"></label><label>Open Graph image<input name="og_image"></label><label class="full">Open Graph description<textarea name="og_description" rows="2"></textarea></label><label>Twitter title<input name="twitter_title"></label><label>Twitter image<input name="twitter_image"></label><label class="full">Twitter description<textarea name="twitter_description" rows="2"></textarea></label><label>Robots<select class="select-like" name="robots"><option value="index,follow">Index, follow</option><option value="noindex,nofollow">No index, no follow</option></select></label><label>Schema type<input name="schema_type" value="Article"></label><label>Image alt text<input name="image_alt"></label><label class="toggle-field">Include in sitemap <input class="switch" type="checkbox" name="sitemap_included" value="1" checked></label>
            </div></section>
        </div>
        <aside class="settings-stack"><section class="admin-card story-summary-card"><h2>Ready to publish?</h2><p>Save the story first. You can continue editing it from the Stories table.</p><button class="btn save-wide" type="submit">Save story</button></section></aside>
    </div>
</form>
@endsection
