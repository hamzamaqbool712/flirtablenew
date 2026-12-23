@extends('layout')
@section('content')
<div class="{{ $simple?'intro center':'row intro' }}"><div><h1>Share your story</h1><p>{{ $simple?'Your experience may help someone feel less alone.':'A safe, respectful space to share real experiences, thoughts, and lessons with a like-minded adult community.' }}</p></div>@include('steps',['step'=>1])</div>
@if($story->exists && $story->status!=='draft')<p class="box blush mb-4">Saving this version will return the story to a private draft for a new review. Autosave is off until you save it.</p>@endif
<form data-autosave="{{ !$story->exists||$story->status==='draft'?'yes':'no' }}" id="writer" class="split writer {{ $simple?'simple':'' }}" method="post" action="{{ $submitAction ?? url('/submit-story') }}">@csrf
<input name="id" type="hidden" value="{{ old('id',$story->id) }}"><input type="hidden" name="revision" value="{{ old('revision',$story->revision??0) }}">
<div class="box stack">
@if($simple)<label>Story Title *<input name="title" placeholder="Give your story a meaningful, engaging title..." value="{{ old('title',$story->title) }}"></label>
<b>Category *</b><details class="selector"><summary data-story-category-summary>{{ $story->category?->name??'Choose a category…' }}</summary>
@else
<a class="badge self-start" href="{{ request()->fullUrlWithQuery(['simple'=>1]) }}"><i data-lucide="pencil"></i> {{ $story->exists?'Edit':'New' }} story</a>
<input aria-label="Title" name="title" class="bigtitle" placeholder="Give your story a title…" value="{{ old('title',$story->title) }}">
<b>Category</b>
@endif
<div class="story-category-picker" data-story-category-picker><input type="search" placeholder="Search categories…" aria-label="Search story categories" data-story-category-search><div class="pills choices">@foreach($categories as $cat)<label class="outlineBtn" data-story-category-option data-category-name="{{ Str::lower($cat->name) }}"><input class="sr-only" type="radio" name="category_id" value="{{ $cat->id }}" @checked(old('category_id',$story->category_id??1)==$cat->id)><i data-lucide="{{ ['heart','calendar','message-circle','users','lightbulb'][$loop->index]??'book-open' }}"></i>{{ $cat->name }}</label>@endforeach</div><p class="story-category-empty" data-story-category-empty hidden>No categories match your search.</p></div>
<div class="story-image-selection" data-story-image-selection><input type="hidden" name="cover_image_id" value="{{ old('cover_image_id', $story->cover_image_id) }}" data-media-field="feature"><input type="hidden" name="thumbnail_image_id" value="{{ old('thumbnail_image_id', $story->thumbnail_image_id) }}" data-media-field="thumbnail">@foreach(old('gallery_image_ids', $story->gallery_image_ids ?? []) as $galleryImageId)<input type="hidden" name="gallery_image_ids[]" value="{{ $galleryImageId }}" data-media-gallery-input>@endforeach<div class="story-media-heading"><div><strong>Story media</strong><small>Choose a thumbnail from the approved library.</small></div></div><div class="story-media-slots"><button class="story-media-slot" type="button" data-media-open="thumbnail"><span>Thumbnail</span><small data-media-slot-preview="thumbnail">Choose image</small></button></div><div class="story-image-selected" data-story-image-selected></div></div>
@if($simple)</details><b>Story Content *</b>@endif
<div class="editor"><div class="pills toolbar">@foreach(['toggleBold'=>'bold','toggleItalic'=>'italic','toggleUnderline'=>'underline','toggleBulletList'=>'list','toggleOrderedList'=>'list-ordered','toggleBlockquote'=>'quote','link'=>'link','image'=>'image','undo'=>'undo','redo'=>'redo'] as $action=>$icon)<button type="button" data-command="{{ $action }}" aria-label="{{ $icon }}"><i data-lucide="{{ $icon }}"></i></button>@endforeach</div>
<textarea name="body" placeholder="Start writing your story…">{{ old('body',$story->body) }}</textarea><div id="rich"></div></div>
<div class="row"><span id="words"></span><em id="state" aria-live="polite"></em></div>
@if($simple)@include('identity')@endif
<label><input type="checkbox" name="consent" required> I confirm my story follows the <a href="/info/guidelines">content guidelines</a> and is appropriate for adults.</label>
<div class="row border-t pt-5"><button class="outlineBtn" name="action" value="save" formnovalidate><i data-lucide="save"></i> Save draft</button><button class="btn" name="action" value="review">{{ $simple?'Submit for Review':'Continue to review' }} →</button></div>
</div>
<aside>
@unless($simple)<details open class="blush box"><summary><i data-lucide="settings"></i> Story settings</summary>@include('identity')<hr><div class="row">Estimated reading time <strong id="duration"></strong> <span class="badge">18+ Adults Only</span></div></details>@endunless
<details class="box blush"><summary><i data-lucide="search"></i> SEO Settings</summary><div class="stack">@foreach(['seo_title'=>'SEO title','description'=>'Meta description','keyword'=>'Focus keyword','secondary'=>'Secondary keywords','slug'=>'URL slug'] as $key=>$label)<label>{{ $label }}<input name="{{ $key }}" value="{{ old($key,$key==='slug'?$story->slug:$story->seo?->$key) }}"></label>@endforeach</div></details>
<details open class="box blush"><summary><i data-lucide="book-open"></i> {{ $simple?'Before you submit':'Writing guidelines' }}</summary>
@foreach(['Keep it consensual'=>'Share experiences that are mutual and respectful.','Protect your privacy'=>'Keep your identity and others’ identities private.','Be respectful'=>'Be kind and considerate in your tone. Adults only, no explicit content.','No identifying details'=>'Avoid real names, addresses and social media handles.'] as $name=>$desc)
<div class="guide"><i data-lucide="{{ ['shield-check','lock','heart','eye-off'][$loop->index] }}"></i><div><b>{{ $name }}</b><p>{{ $desc }}</p></div></div>@endforeach</details>
<details open style="--journal:url(/photos/journal.webp)" class="box blush {{ $simple?'journal':'' }}"><summary>{{ $simple?'Your privacy matters':'Your story is private until approved' }}</summary>Only you can see your draft. It will be reviewed before it’s published on VibeStories.</details>
<a href="{{ request()->fullUrlWithQuery(['simple'=>!$simple?1:0]) }}">Switch to {{ $simple?'full':'compact' }} editor →</a></aside></form>
<dialog id="linkModal"><form method="dialog" class="stack"><label>Link URL<input type="url" placeholder="https://" name="url"></label><button class="btn" value="apply">Apply link</button><button value="cancel" formnovalidate>Cancel</button></form></dialog>
<dialog class="story-image-picker" data-story-image-picker><form method="dialog"><header><div><h2>Choose from media library</h2><p>Use approved images already stored in VibeStories.</p></div><button value="cancel" aria-label="Close">×</button></header><div class="story-media-picker-toolbar"><div class="story-media-tabs" data-story-media-tabs><button type="button" class="active" data-media-category="all">All images</button></div><input type="search" placeholder="Search library images…" data-story-image-search aria-label="Search library images"></div><div class="story-image-picker-grid" data-story-image-grid><p>Loading images…</p></div><footer><button class="outlineBtn" value="cancel">Cancel</button><button class="btn" type="button" data-story-image-apply>Use selected images</button></footer></form></dialog>
@push('scripts')
<script>
(() => {
    const root = document.querySelector('[data-story-image-selection]');
    const picker = document.querySelector('[data-story-image-picker]');
    if (!root || !picker) return;
    const categoryInputs = [...document.querySelectorAll('input[name="category_id"]')];
    const categorySearch = document.querySelector('[data-story-category-search]');
    const categoryOptions = [...document.querySelectorAll('[data-story-category-option]')];
    const categoryEmpty = document.querySelector('[data-story-category-empty]');
    const categorySummary = document.querySelector('[data-story-category-summary]');
    const filterCategories = () => {
        const term = (categorySearch?.value || '').trim().toLowerCase();
        let visible = 0;
        categoryOptions.forEach(option => {
            const matches = !term || option.dataset.categoryName.includes(term);
            option.hidden = !matches;
            if (matches) visible += 1;
        });
        if (categoryEmpty) categoryEmpty.hidden = visible > 0;
    };
    categorySearch?.addEventListener('input', filterCategories);
    categoryInputs.forEach(input => input.addEventListener('change', () => {
        if (categorySummary) categorySummary.textContent = input.closest('label')?.textContent.trim() || 'Choose a category…';
    }));
    const grid = picker.querySelector('[data-story-image-grid]');
    const selected = root.querySelector('[data-story-image-selected]');
    const featureInput = root.querySelector('[data-media-field="feature"]');
    const thumbnailInput = root.querySelector('[data-media-field="thumbnail"]');
    const galleryInputs = () => [...root.querySelectorAll('[data-media-gallery-input]')];
    const tabs = picker.querySelector('[data-story-media-tabs]');
    let library = [];
    let categories = [];
    let activeCategory = 'all';
    let mode = 'feature';
    let inlineMode = false;
    const choices = {feature: new Set(featureInput.value ? [featureInput.value] : []), thumbnail: new Set(thumbnailInput.value ? [thumbnailInput.value] : []), gallery: new Set(galleryInputs().map(input => input.value).filter(Boolean))};
    let draftChoices = {feature: new Set(choices.feature), thumbnail: new Set(choices.thumbnail), gallery: new Set(choices.gallery)};
    const currentChoices = () => draftChoices[mode];
    const findImage = id => library.find(image => String(image.id) === String(id));
    const renderSelected = () => {
        selected.replaceChildren();
        const slots = [['thumbnail', thumbnailInput.value, 'Thumbnail']];
        slots.forEach(([slot, id, label]) => {
            const image = findImage(id);
            if (!image) return;
            const item = document.createElement('span');
            item.className = 'story-image-selected-item';
            const imageElement = document.createElement('img');
            imageElement.src = image.url;
            imageElement.alt = image.alt;
            const title = document.createElement('small');
            title.textContent = `${label}: ${image.title}`;
            const remove = document.createElement('button');
            remove.type = 'button'; remove.textContent = '×'; remove.setAttribute('aria-label', `Remove ${label.toLowerCase()}`);
            remove.addEventListener('click', () => { choices[slot].delete(String(id)); syncInputs(); renderSelected(); renderSlotLabels(); });
            item.append(imageElement, title, remove);
            selected.append(item);
        });
        renderSlotLabels();
    };
    const renderSlotLabels = () => {
        [['thumbnail', thumbnailInput.value, 'Choose image']].forEach(([slot, id, empty]) => {
            const image = findImage(id);
            const label = root.querySelector(`[data-media-slot-preview="${slot}"]`);
            if (label) label.textContent = image ? image.title : empty;
        });
    };
    const syncInputs = () => {
        featureInput.value = [...choices.feature][0] || '';
        thumbnailInput.value = [...choices.thumbnail][0] || '';
        galleryInputs().forEach(input => input.remove());
        choices.gallery.forEach(id => { const input = document.createElement('input'); input.type = 'hidden'; input.name = 'gallery_image_ids[]'; input.value = id; input.dataset.mediaGalleryInput = ''; root.append(input); });
    };
    const renderTabs = () => {
        tabs.replaceChildren();
        [['all', 'All images'], ...categories.map(category => [String(category.id), category.name])].forEach(([id, name], index) => {
            const button = document.createElement('button'); button.type = 'button'; button.textContent = name; button.dataset.mediaCategory = id; button.className = (activeCategory === id || (index === 0 && activeCategory === 'all')) ? 'active' : '';
            button.addEventListener('click', () => { activeCategory = id; renderTabs(); renderGrid(); }); tabs.append(button);
        });
    };
    const renderGrid = () => {
        const term = picker.querySelector('[data-story-image-search]').value.toLowerCase();
        grid.replaceChildren();
        const matches = library.filter(image => image.title.toLowerCase().includes(term) && (activeCategory === 'all' || image.category_ids?.map(String).includes(activeCategory)));
        if (!matches.length) { grid.innerHTML = '<p class="admin-empty">No approved images for this category.</p>'; return; }
        matches.forEach(image => {
            const button = document.createElement('button');
            button.type = 'button'; button.className = 'story-image-option' + (currentChoices().has(String(image.id)) ? ' selected' : '');
            const imageElement = document.createElement('img');
            imageElement.src = image.url;
            imageElement.alt = image.alt || image.title;
            const title = document.createElement('span');
            title.textContent = image.title;
            button.append(imageElement, title);
            button.addEventListener('click', () => { const id = String(image.id); if (mode === 'gallery') { currentChoices().has(id) ? currentChoices().delete(id) : currentChoices().add(id); } else { currentChoices().clear(); currentChoices().add(id); } renderGrid(); });
            grid.append(button);
        });
    };
    const loadImages = async () => {
        try {
            const response = await fetch('/story-images', {headers: {Accept: 'application/json'}});
            const payload = response.ok ? await response.json() : {};
            library = payload.images || [];
            categories = payload.categories || [];
        } catch (error) {
            library = [];
        }
        renderTabs();
        renderGrid();
        renderSelected();
    };
    categoryInputs.forEach(input => input.addEventListener('change', loadImages));
    root.querySelectorAll('[data-media-open]').forEach(button => button.addEventListener('click', async () => { inlineMode = false; mode = button.dataset.mediaOpen; draftChoices = {feature: new Set(choices.feature), thumbnail: new Set(choices.thumbnail), gallery: new Set(choices.gallery)}; activeCategory = 'all'; await loadImages(); picker.showModal(); }));
    document.querySelector('[data-command="image"]')?.addEventListener('click', async () => { inlineMode = true; mode = 'gallery'; draftChoices = {feature: new Set(), thumbnail: new Set(), gallery: new Set()}; activeCategory = 'all'; await loadImages(); picker.showModal(); });
    picker.querySelector('[data-story-image-search]').addEventListener('input', renderGrid);
    picker.querySelector('[data-story-image-apply]').addEventListener('click', () => { if (inlineMode) { window.dispatchEvent(new CustomEvent('story-inline-images-selected', {detail: [...draftChoices.gallery].map(findImage).filter(Boolean)})); inlineMode = false; picker.close(); return; } choices.thumbnail = new Set(draftChoices.thumbnail); syncInputs(); renderSelected(); picker.close(); });
    renderSelected();
    loadImages();
})();
</script>
@endpush
@endsection
