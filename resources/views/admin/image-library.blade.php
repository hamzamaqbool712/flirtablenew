@extends('admin.layout')

@section('admin-content')
    <div class="admin-page-head image-library-page-head">
        <div><div class="admin-breadcrumb">VibeStories <span>/</span> Image Library</div><h1>Image Library</h1><p>Upload images for story covers, thumbnails, and galleries.</p></div>
    </div>
    <form class="admin-card image-library-upload" method="post" action="{{ route('admin.image-library.store') }}" enctype="multipart/form-data" hidden>
        @csrf
        <div class="image-library-form-heading"><div><h2>Add library image</h2><p>Upload an image to the approved media library.</p></div><span class="image-library-safe-badge"><i data-lucide="shield-check"></i> JPG, PNG, WebP, animated WebP or GIF · {{ $maxFileSizeMb }} MB max</span></div>
        <div class="image-library-form-grid">
            <div class="image-library-file-field"><label class="image-library-file-drop" for="library-image-input"><i data-lucide="upload-cloud"></i><strong>Choose an image</strong><small>Click to browse or drag a file here</small><input id="library-image-input" type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif" required></label><div class="image-library-file-meta" data-library-file-meta hidden><img data-library-preview alt="Selected image preview"><div><strong data-library-file-name></strong><small class="image-library-file-details" data-library-file-details></small><button class="outlineBtn" type="button" data-library-file-remove>Remove / replace</button></div></div></div>
            <label>Title<input name="title" maxlength="180" placeholder="Give this image a title" required></label>
            <label>Alt text<input name="alt_text" maxlength="255" placeholder="Describe the image for accessibility"></label>
            <label>Display order<input type="number" name="display_order" min="0" value="0"></label>
            <label class="image-library-active-toggle"><input type="checkbox" name="is_active" value="1" checked> <span>Active</span></label>
        </div>
        <div class="image-library-form-actions"><button class="btn" type="submit"><i data-lucide="upload"></i> Add image</button><button class="outlineBtn" type="button" data-bulk-upload-open><i data-lucide="layers"></i> Upload images</button></div>
    </form>
    <section class="admin-card image-library-bulk-card" data-bulk-panel>
        <div class="image-library-form-heading"><div><h2>Upload images</h2><p>Choose hundreds of images at once or drag and drop them here.</p></div><span class="image-library-safe-badge"><i data-lucide="shield-check"></i> JPG, PNG, WebP, GIF · {{ $maxFileSizeMb }} MB max</span></div>
        <button class="image-library-bulk-drop" type="button" data-bulk-drop aria-controls="library-bulk-input"><i data-lucide="upload-cloud"></i><strong>Select multiple images</strong><small>Choose hundreds of images at once or drag and drop</small></button><input id="library-bulk-input" class="image-library-hidden-input" type="file" accept="image/jpeg,image/png,image/webp,image/gif" multiple data-bulk-input><button class="image-library-folder-button" type="button" data-folder-open aria-controls="library-bulk-folder"><i data-lucide="folder-open"></i> Choose a folder</button><input id="library-bulk-folder" class="image-library-hidden-input" type="file" accept="image/jpeg,image/png,image/webp,image/gif" multiple webkitdirectory directory data-bulk-folder-input>
        <div class="image-library-bulk-controls">
            <div class="image-library-bulk-actions"><button class="btn" type="button" data-bulk-start disabled><i data-lucide="upload-cloud"></i> Upload images</button><button class="outlineBtn" type="button">Import CSV</button><button class="outlineBtn" type="button">Export CSV</button><button class="outlineBtn" type="button" data-single-upload-open>Single image</button><button class="outlineBtn" type="button" data-bulk-clear>Clear completed</button><button class="outlineBtn danger-btn" type="button" data-bulk-cancel hidden>Cancel</button></div>
        </div>
        <div class="image-library-bulk-summary" data-bulk-summary hidden><span data-bulk-summary-text>0 queued</span><span class="image-library-progress"><i data-bulk-overall-progress></i></span></div>
        <div class="image-library-bulk-grid" data-bulk-grid></div>
    </section>
    @push('scripts')
        <script>
            (() => {
                const input = document.querySelector('#library-image-input');
                const meta = document.querySelector('[data-library-file-meta]');
                const preview = document.querySelector('[data-library-preview]');
                const name = document.querySelector('[data-library-file-name]');
                const details = document.querySelector('[data-library-file-details]');
                const remove = document.querySelector('[data-library-file-remove]');
                const drop = document.querySelector('.image-library-file-drop');
                const form = input?.closest('form');
                if (!input || !meta || !drop) return;
                const maxBytes = {{ $maxFileSizeMb }} * 1024 * 1024;
                const allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
                const allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
                let previewUrl = '';
                const isAllowedFile = file => allowed.includes(file.type) || allowedExtensions.includes(file.name.toLowerCase().split('.').pop());
                const setError = message => {
                    input.setCustomValidity(message);
                    details.textContent = message;
                    details.classList.add('is-error');
                    meta.hidden = false;
                };
                const inspect = file => {
                    input.setCustomValidity('Checking image…');
                    name.textContent = file.name;
                    if (previewUrl) {
                        URL.revokeObjectURL(previewUrl);
                        previewUrl = '';
                    }
                    if (!isAllowedFile(file)) { setError('Unsupported format. Use JPG, PNG, WebP or GIF.'); return; }
                    if (file.size > maxBytes) { setError(`Image exceeds {{ $maxFileSizeMb }} MB.`); return; }
                    previewUrl = URL.createObjectURL(file);
                    preview.src = previewUrl;
                    preview.dataset.lightboxSource = previewUrl;
                    preview.dataset.lightboxAlt = file.name;
                    const image = new Image();
                    image.onload = () => {
                        if (image.width > 4000 || image.height > 4000) {
                            setError('Dimensions cannot exceed 4000 × 4000 pixels.');
                        } else {
                            input.setCustomValidity('');
                            details.textContent = `${image.width} × ${image.height}px · ${(file.size / 1024 / 1024).toFixed(2)} MB`;
                            details.classList.remove('is-error');
                        }
                        meta.hidden = false;
                    };
                    image.onerror = () => setError('The image content could not be read.');
                    image.src = previewUrl;
                };
                const setFile = file => {
                    if (!file) return;
                    const transfer = new DataTransfer();
                    transfer.items.add(file);
                    input.files = transfer.files;
                    inspect(file);
                };
                input.addEventListener('change', () => setFile(input.files?.[0]));
                ['dragenter', 'dragover'].forEach(type => drop.addEventListener(type, event => { event.preventDefault(); drop.classList.add('is-dragging'); }));
                ['dragleave', 'drop'].forEach(type => drop.addEventListener(type, event => { event.preventDefault(); drop.classList.remove('is-dragging'); if (type === 'drop') setFile(event.dataTransfer.files?.[0]); }));
                remove.addEventListener('click', () => { input.value = ''; input.setCustomValidity(''); meta.hidden = true; preview.removeAttribute('src'); preview.removeAttribute('data-lightbox-source'); preview.removeAttribute('data-lightbox-alt'); details.classList.remove('is-error'); if (previewUrl) URL.revokeObjectURL(previewUrl); previewUrl = ''; });
                form?.addEventListener('submit', event => {
                    if (!input.files?.length) {
                        input.setCustomValidity('Choose an image before submitting.');
                    }
                    if (!input.reportValidity()) {
                        event.preventDefault();
                    }
                });
            })();

            (() => {
                const panel = document.querySelector('[data-bulk-panel]');
                const open = document.querySelector('[data-bulk-upload-open]');
                const input = document.querySelector('[data-bulk-input]');
                const folderInput = document.querySelector('[data-bulk-folder-input]');
                const drop = document.querySelector('.image-library-bulk-drop');
                const grid = document.querySelector('[data-bulk-grid]');
                const start = document.querySelector('[data-bulk-start]');
                const clear = document.querySelector('[data-bulk-clear]');
                const cancel = document.querySelector('[data-bulk-cancel]');
                const summary = document.querySelector('[data-bulk-summary]');
                const summaryText = document.querySelector('[data-bulk-summary-text]');
                const overallProgress = document.querySelector('[data-bulk-overall-progress]');
                if (!panel || !input) return;
                const maxBytes = {{ $maxFileSizeMb }} * 1024 * 1024;
                const maxBatch = {{ $maxBatchCount }};
                const allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
                const allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
                let queue = [];
                let requests = [];
                let running = false;
                let queueMessage = '';
                const cardRefs = new Map();
                const statusLabels = {queued: 'Queued', uploading: 'Uploading', done: 'Uploaded', failed: 'Failed'};
                const toast = (text, error = false) => {
                    const node = document.createElement('div');
                    node.className = `admin-toast${error ? ' is-error' : ''}`;
                    node.textContent = text;
                    document.body.append(node);
                    setTimeout(() => node.remove(), 3000);
                };
                const formatSize = bytes => `${(bytes / 1024 / 1024).toFixed(2)} MB`;
                const shortenName = name => name.length > 38 ? `${name.slice(0, 19)}…${name.slice(-15)}` : name;
                const isAllowedFile = file => allowed.includes(file.type) || allowedExtensions.includes(file.name.toLowerCase().split('.').pop());
                const itemIsPending = item => item.status === 'queued';
                const itemHasWork = item => itemIsPending(item) || (item.status === 'failed' && item.retryable);
                const openPicker = picker => {
                    if (!picker) return;
                    picker.value = '';
                    try {
                        if (typeof picker.showPicker === 'function') {
                            picker.showPicker();
                            return;
                        }
                    } catch (error) {
                        // Fall through to the broadly supported click fallback.
                    }
                    picker.click();
                };
                const updateSummary = () => {
                    const done = queue.filter(item => item.status === 'done').length;
                    const failed = queue.filter(item => item.status === 'failed').length;
                    const active = queue.filter(item => item.status === 'queued' || item.status === 'uploading').length;
                    summary.hidden = !queue.length;
                    const progress = queue.length ? queue.reduce((total, item) => total + item.progress, 0) / queue.length : 0;
                    summaryText.textContent = `${done} uploaded · ${failed} failed · ${active} queued${queueMessage ? ` · ${queueMessage}` : ''}`;
                    overallProgress.style.width = `${progress}%`;
                    start.disabled = running || !queue.some(itemHasWork);
                };
                const render = () => {
                    grid.replaceChildren();
                    if (!queue.length) {
                        const empty = document.createElement('p');
                        empty.className = 'image-library-bulk-empty';
                        empty.textContent = 'No images selected yet. Select multiple images to begin.';
                        grid.append(empty);
                    }
                    cardRefs.clear();
                    queue.forEach(item => {
                        const card = document.createElement('article');
                        card.className = 'image-library-bulk-item';
                        card.dataset.key = item.key;
                        card.innerHTML = `<img alt=""><div class="image-library-bulk-item-info"><strong></strong><small></small><span class="image-library-bulk-status"></span><span class="image-library-item-progress"><i></i></span><span class="image-library-item-progress-label">0%</span></div><input class="image-library-bulk-select" type="checkbox" data-bulk-item-select aria-label="Select uploaded image" disabled><button class="outlineBtn" type="button" data-remove-item aria-label="Remove file">×</button><button class="outlineBtn" type="button" data-retry-item hidden>Retry</button>`;
                        card.querySelector('img').src = item.preview;
                        card.querySelector('img').dataset.lightboxSource = item.preview;
                        card.querySelector('img').dataset.lightboxAlt = item.file.name;
                        card.querySelector('strong').textContent = shortenName(item.file.name);
                        card.querySelector('strong').title = item.file.name;
                        card.querySelector('small').textContent = item.dimensions ? `${item.dimensions} · ${formatSize(item.file.size)}` : formatSize(item.file.size);
                        const status = card.querySelector('.image-library-bulk-status');
                        status.textContent = item.message || statusLabels[item.status] || item.status;
                        status.className = `image-library-bulk-status is-${item.status}`;
                        const itemSelect = card.querySelector('[data-bulk-item-select]');
                        itemSelect.disabled = item.status !== 'done';
                        card.querySelector('.image-library-item-progress i').style.width = `${item.progress}%`;
                        card.querySelector('.image-library-item-progress-label').textContent = `${item.progress}%`;
                        card.querySelector('[data-remove-item]').addEventListener('click', () => { if (item.status === 'uploading') return; queue = queue.filter(entry => entry.key !== item.key); render(); updateSummary(); });
                        const retry = card.querySelector('[data-retry-item]');
                        retry.hidden = item.status !== 'failed' || !item.retryable || running;
                        retry.addEventListener('click', () => { item.status = 'queued'; item.retryable = true; item.message = ''; item.progress = 0; render(); updateSummary(); startQueue(); });
                        cardRefs.set(item.key, card);
                        grid.append(card);
                    });
                    updateSummary();
                };
                const updateItemProgress = item => {
                    const card = cardRefs.get(item.key);
                    if (card) {
                        card.querySelector('.image-library-item-progress i').style.width = `${item.progress}%`;
                        card.querySelector('.image-library-item-progress-label').textContent = `${item.progress}%`;
                    }
                    updateSummary();
                };
                const addFiles = fileList => {
                    const files = [...fileList];
                    const available = Math.max(0, maxBatch - queue.length);
                    if (files.length > available) queueMessage = `${files.length - available} skipped: batch limit is ${maxBatch}`;
                    files.slice(0, available).forEach(file => {
                        const key = `${file.name}-${file.size}-${file.lastModified}`;
                        if (queue.some(item => item.key === key)) { queueMessage = 'Duplicate files skipped'; return; }
                        const item = { file, key, status: 'queued', retryable: true, progress: 0, message: '', dimensions: '', preview: URL.createObjectURL(file) };
                        if (!isAllowedFile(file)) { item.status = 'failed'; item.retryable = false; item.message = 'Unsupported image format.'; }
                        else if (file.size > maxBytes) { item.status = 'failed'; item.retryable = false; item.message = `Image exceeds ${formatSize(maxBytes)}.`; }
                        else {
                            const image = new Image();
                            image.onload = () => {
                                item.dimensions = `${image.width} × ${image.height}px`;
                                if (image.width > 4000 || image.height > 4000) { item.status = 'failed'; item.retryable = false; item.message = 'Dimensions exceed 4000 × 4000 pixels.'; }
                                render();
                            };
                            image.onerror = () => { item.status = 'failed'; item.retryable = false; item.message = 'The image content could not be read.'; render(); };
                            image.src = item.preview;
                        }
                        queue.push(item);
                    });
                    render();
                };
                const uploadItem = item => new Promise(resolve => {
                    item.status = 'uploading'; item.progress = 0; render();
                    try {
                        const xhr = new XMLHttpRequest();
                        requests.push(xhr);
                        xhr.open('POST', '{{ route('admin.image-library.bulk') }}');
                        xhr.setRequestHeader('X-CSRF-TOKEN', '{{ csrf_token() }}');
                        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                        xhr.setRequestHeader('Accept', 'application/json');
                        xhr.upload.addEventListener('progress', event => { if (event.lengthComputable) { item.progress = Math.round((event.loaded / event.total) * 100); updateItemProgress(item); } });
                        xhr.addEventListener('load', () => {
                            requests = requests.filter(request => request !== xhr);
                            let response = {};
                            try { response = JSON.parse(xhr.responseText); } catch (error) { response = {}; }
                            if (xhr.status >= 200 && xhr.status < 300 && response.uploaded?.length) { item.status = 'done'; item.retryable = false; item.progress = 100; item.message = 'Uploaded'; }
                            else { item.status = 'failed'; item.retryable = true; item.message = response.failed?.[0]?.message || response.message || `Upload failed (${xhr.status || 'network error'}).`; }
                            render(); resolve();
                        });
                        xhr.addEventListener('error', () => { item.status = 'failed'; item.retryable = true; item.message = 'Network error. Retry this file.'; render(); resolve(); });
                        xhr.addEventListener('abort', () => { item.status = 'queued'; item.retryable = true; item.message = 'Upload cancelled.'; item.progress = 0; render(); resolve(); });
                        const data = new FormData();
                        data.append('images[]', item.file);
                        xhr.send(data);
                    } catch (error) {
                        item.status = 'failed'; item.retryable = true; item.message = error.message || 'Upload could not be started.'; render(); resolve();
                    }
                });
                const run = async () => {
                    if (running) return;
                    running = true; queueMessage = ''; cancel.hidden = false;
                    const batch = queue.filter(itemIsPending);
                    const worker = async () => { while (running) { const item = queue.find(itemIsPending); if (!item) break; await uploadItem(item); } };
                    await Promise.all(Array.from({length: Math.min(3, batch.length)}, worker));
                    running = false; cancel.hidden = true; render();
                    const failed = batch.filter(item => item.status === 'failed').length;
                    const uploaded = batch.filter(item => item.status === 'done').length;
                    toast(failed ? `${uploaded} image(s) uploaded; ${failed} failed.` : `${uploaded} image(s) uploaded.` , failed > 0);
                };
                const startQueue = () => {
                    if (queue.some(itemIsPending)) {
                        void run();
                    }
                };
                open.addEventListener('click', () => { panel.hidden = !panel.hidden; if (!panel.hidden) panel.scrollIntoView({ behavior: 'smooth', block: 'start' }); });
                drop.addEventListener('click', () => openPicker(input));
                document.querySelector('[data-folder-open]')?.addEventListener('click', () => openPicker(folderInput));
                input.addEventListener('change', event => { addFiles(event.target.files); input.value = ''; startQueue(); });
                folderInput?.addEventListener('change', event => { addFiles(event.target.files); folderInput.value = ''; startQueue(); });
                ['dragenter', 'dragover'].forEach(type => drop.addEventListener(type, event => { event.preventDefault(); drop.classList.add('is-dragging'); }));
                ['dragleave', 'drop'].forEach(type => drop.addEventListener(type, event => { event.preventDefault(); drop.classList.remove('is-dragging'); if (type === 'drop') { addFiles(event.dataTransfer.files); startQueue(); } }));
                start.addEventListener('click', () => {
                    queue.filter(item => item.status === 'failed' && item.retryable).forEach(item => {
                        item.status = 'queued';
                        item.message = '';
                        item.progress = 0;
                    });
                    void run();
                });
                cancel.addEventListener('click', () => { running = false; requests.forEach(xhr => xhr.abort()); requests = []; });
                clear.addEventListener('click', () => { queue.filter(item => item.status === 'done').forEach(item => URL.revokeObjectURL(item.preview)); queue = queue.filter(item => item.status !== 'done'); render(); });
                render();
            })();
        </script>
    @endpush
    <form id="image-library-filter-form" class="admin-toolbar image-library-filter-bar" method="get">
        <label class="admin-search-inline"><i data-lucide="search"></i><input name="q" value="{{ $search }}" placeholder="Search images…"></label>
        <select class="select-like" name="status"><option value="all" @selected($status === 'all')>All</option><option value="active" @selected($status === 'active')>Active</option><option value="inactive" @selected($status === 'inactive')>Inactive</option><option value="pending" @selected($status === 'pending')>Pending</option><option value="rejected" @selected($status === 'rejected')>Rejected</option></select>
        <button class="btn" type="submit">Filter</button>
    </form>
    <div class="image-library-selection-bar" data-library-selection-bar hidden><span><strong data-library-selected-count>0</strong> selected</span><button class="danger-btn" type="button" data-library-delete-selected>Delete selected</button></div>
    <section class="admin-card table-card image-library-table-card"><div class="responsive-table"><table><thead><tr><th><input type="checkbox" data-library-select-all aria-label="Select all images"></th><th>Thumbnail</th><th>Filename</th><th>Size</th><th>Status</th><th>Uploaded</th><th>Actions</th></tr></thead><tbody>
        @forelse($images as $image)
            <tr data-library-row="{{ $image->id }}"><td><input type="checkbox" value="{{ $image->id }}" data-library-select aria-label="Select {{ $image->title }}"></td><td><img class="image-library-thumb" src="{{ asset($image->thumbnail_path ?: $image->path) }}" data-lightbox-source="{{ asset($image->path) }}" data-lightbox-alt="{{ $image->alt_text ?: $image->title }}" alt="{{ $image->alt_text ?: $image->title }}" loading="lazy"></td><td><strong>{{ basename($image->path) }}</strong><small class="table-subtitle">{{ $image->title }}</small></td><td>{{ $image->file_size ? number_format($image->file_size / 1048576, 2).' MB' : '—' }}</td><td><span class="status-badge {{ $image->is_active && $image->moderation_status === 'approved' ? 'published' : ($image->moderation_status === 'rejected' ? 'rejected' : 'pending') }}">{{ $image->is_active ? Str::headline($image->moderation_status) : 'Inactive' }}</span></td><td>{{ optional($image->created_at)->format('M d, Y') }}</td><td class="image-library-row-actions"><a class="outlineBtn" href="{{ asset($image->path) }}" download>Download</a><button class="outlineBtn danger-btn" type="button" data-library-delete data-image-id="{{ $image->id }}" data-image-name="{{ $image->title }}" data-delete-url="{{ route('admin.image-library.destroy', $image) }}">Delete</button></td></tr>
        @empty
            <tr><td colspan="7" class="admin-empty">No library images yet.</td></tr>
        @endforelse
    </tbody></table></div>{{ $images->links() }}</section>
    <div class="image-library-delete-modal" data-library-delete-modal hidden><div class="image-library-delete-backdrop" data-delete-cancel></div><section role="dialog" aria-modal="true" aria-labelledby="image-delete-title"><button class="image-library-delete-close" type="button" data-delete-cancel aria-label="Close">×</button><h2 id="image-delete-title">Delete images?</h2><p data-delete-message></p><div class="image-library-delete-used" data-delete-used hidden></div><div class="image-library-delete-actions"><button class="outlineBtn" type="button" data-delete-cancel>Cancel</button><button class="danger-btn" type="button" data-delete-confirm>Delete</button></div></section></div>
    @push('scripts')
        <script>
            (() => {
                const modal = document.querySelector('[data-library-delete-modal]');
                const message = modal?.querySelector('[data-delete-message]');
                const used = modal?.querySelector('[data-delete-used]');
                const confirmButton = modal?.querySelector('[data-delete-confirm]');
                const selectionBar = document.querySelector('[data-library-selection-bar]');
                const selectedCount = document.querySelector('[data-library-selected-count]');
                const selectAll = document.querySelector('[data-library-select-all]');
                let pending = null;
                if (!modal || !message || !confirmButton) return;
                const csrf = '{{ csrf_token() }}';
                const selected = () => [...document.querySelectorAll('[data-library-select]:checked')].map(input => Number(input.value));
                const updateSelection = () => {
                    const ids = selected();
                    selectedCount.textContent = ids.length;
                    selectionBar.hidden = ids.length === 0;
                    if (selectAll) selectAll.checked = ids.length > 0 && ids.length === document.querySelectorAll('[data-library-select]').length;
                };
                const toast = (text, error = false) => {
                    const node = document.createElement('div');
                    node.className = `admin-toast${error ? ' is-error' : ''}`;
                    node.textContent = text;
                    document.body.append(node);
                    setTimeout(() => node.remove(), 3000);
                };
                const openModal = (ids, url, bulk = false) => {
                    pending = {ids, url, baseUrl: url, bulk, force: false};
                    message.textContent = `You are about to delete ${ids.length} image${ids.length === 1 ? '' : 's'}. This action removes them from the media selector.`;
                    used.hidden = true; used.textContent = '';
                    confirmButton.textContent = 'Delete';
                    modal.hidden = false;
                    document.body.classList.add('modal-open');
                };
                const closeModal = () => { modal.hidden = true; pending = null; document.body.classList.remove('modal-open'); };
                const requestDelete = async () => {
                    if (!pending) return;
                    const options = {headers: {'X-CSRF-TOKEN': csrf, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest'}};
                    if (pending.bulk) {
                        options.method = 'POST'; options.headers['Content-Type'] = 'application/json'; options.body = JSON.stringify({ids: pending.ids, force: pending.force});
                    } else {
                        options.method = 'DELETE'; options.body = null;
                    }
                    confirmButton.disabled = true;
                    try {
                        const endpoint = pending.bulk ? pending.baseUrl : `${pending.baseUrl}${pending.baseUrl.includes('?') ? '&' : '?'}force=${pending.force ? '1' : '0'}`;
                        const response = await fetch(endpoint, options);
                        const data = await response.json().catch(() => ({}));
                        if (response.status === 409 && data.used_by?.length && !pending.force) {
                            pending.force = true;
                            used.hidden = false;
                            used.textContent = `Used by: ${data.used_by.map(story => story.title).join(', ')}. Delete anyway?`;
                            message.textContent = 'These images are currently referenced by stories.';
                            confirmButton.textContent = 'Force delete';
                            confirmButton.disabled = false;
                            return;
                        }
                        if (!response.ok) throw new Error(data.message || 'Could not delete the selected images.');
                        pending.ids.forEach(id => document.querySelector(`[data-library-row="${id}"]`)?.remove());
                        document.querySelectorAll('[data-library-select]:checked').forEach(input => { if (pending.ids.includes(Number(input.value))) input.checked = false; });
                        updateSelection(); closeModal(); toast(data.message || 'Images deleted successfully.');
                    } catch (error) {
                        confirmButton.disabled = false;
                        toast(error.message || 'Could not delete the selected images.', true);
                    }
                };
                document.querySelectorAll('[data-delete-cancel]').forEach(button => button.addEventListener('click', closeModal));
                confirmButton.addEventListener('click', requestDelete);
                document.querySelectorAll('[data-library-delete]').forEach(button => button.addEventListener('click', () => openModal([Number(button.dataset.imageId)], button.dataset.deleteUrl)));
                document.querySelector('[data-library-delete-selected]')?.addEventListener('click', () => {
                    const ids = selected();
                    if (ids.length) openModal(ids, '{{ route('admin.image-library.bulk-destroy') }}', true);
                });
                document.querySelectorAll('[data-library-select]').forEach(input => input.addEventListener('change', updateSelection));
                selectAll?.addEventListener('change', () => { document.querySelectorAll('[data-library-select]').forEach(input => { input.checked = selectAll.checked; }); updateSelection(); });
                document.querySelector('[data-single-upload-open]')?.addEventListener('click', () => {
                    const form = document.querySelector('.image-library-upload');
                    if (form) { form.hidden = !form.hidden; if (!form.hidden) form.scrollIntoView({behavior: 'smooth', block: 'start'}); }
                });
                document.addEventListener('keydown', event => { if (event.key === 'Escape' && !modal.hidden) closeModal(); });
                updateSelection();
            })();
        </script>
    @endpush
@endsection
