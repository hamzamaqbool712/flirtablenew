@extends('layout')

@section('content')
<div class="messages-page" data-full-messages data-conversations="{{ e(json_encode($conversations)) }}">
    <div class="intro"><div><h1>Messages</h1><p>Stay connected with your VibeStories conversations.</p></div></div>
    @if(!$chatAllowed)
        <section class="box blush center stack"><i data-lucide="lock-keyhole"></i><h2>Live chat is part of Premium</h2><p>Upgrade your package to send messages and keep conversation history.</p><a class="btn" href="{{ route('premium') }}">View packages</a></section>
    @else
        <section class="messages-shell box">
            <aside class="messages-list-panel"><h2>Conversations</h2><label class="global-live-chat-search"><i data-lucide="search"></i><span class="sr-only">Search messages</span><input type="search" data-full-search placeholder="Search messages…"></label><div data-full-list><p class="global-live-chat-empty">No conversations yet.</p></div></aside>
            <section class="messages-thread-panel" data-full-thread><div class="messages-thread-empty"><i data-lucide="message-circle"></i><h2>Select a conversation</h2><p>Choose someone from the list to start messaging.</p></div></section>
        </section>
    @endif
</div>
@push('scripts')
<script>
(() => {
    const page = document.querySelector('[data-full-messages]'); if (!page) return;
    let conversations = JSON.parse(page.dataset.conversations || '[]'); let selected;
    const list = page.querySelector('[data-full-list]'); const thread = page.querySelector('[data-full-thread]'); const search = page.querySelector('[data-full-search]'); const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const esc = value => String(value ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[c]));
    const renderList = () => { const query = (search?.value || '').toLowerCase(); const filtered = conversations.filter(item => !query || `${item.name} ${item.preview}`.toLowerCase().includes(query)); list.innerHTML = filtered.length ? filtered.map(item => `<button type="button" class="messages-list-item ${item.unread ? 'is-unread' : ''}" data-full-user="${item.user_id}"><span class="global-live-chat-avatar">${item.avatar ? `<img src="${esc(item.avatar)}" alt="">` : esc(item.initial)}<i class="${item.online ? 'is-online' : ''}"></i></span><span><strong>${esc(item.name)}</strong><small>${esc(item.preview)}</small></span><time>${esc(item.timestamp || '')}</time></button>`).join('') : '<p class="global-live-chat-empty">No conversations found.</p>'; };
    const open = async item => { selected = item; thread.innerHTML = `<header class="messages-thread-header"><button type="button" class="mobile messages-back" data-full-back aria-label="Back to conversations">←</button><span class="global-live-chat-avatar">${item.avatar ? `<img src="${esc(item.avatar)}" alt="">` : esc(item.initial)}<i class="${item.online ? 'is-online' : ''}"></i></span><div><h2>${esc(item.name)}</h2><p>${esc(item.country_flag || '🌍')} ${esc(item.country || 'VibeStories member')} · ${item.online ? 'Online now' : 'Offline'}</p></div></header><div class="messages-thread-history" data-full-history><p class="global-live-chat-empty">Loading messages…</p></div><form class="messages-composer" data-full-form><input name="body" maxlength="2000" placeholder="Write a message…" required><button class="btn" type="submit">Send</button></form><p class="messages-error" data-full-error></p>`; const history = thread.querySelector('[data-full-history]'); try { const response = await fetch(`/chat/${item.user_id}/messages`, {headers: {Accept: 'application/json'}}); const data = await response.json(); history.innerHTML = (data.messages || []).map(message => `<div class="global-live-chat-message ${message.mine ? 'is-mine' : ''}"><span>${esc(message.body)}</span><time>${new Date(message.created_at).toLocaleString()}${message.read_at && message.mine ? ' · Read' : ''}</time></div>`).join('') || '<p class="global-live-chat-empty">No messages yet. Start the conversation.</p>'; await fetch(`/chat/${item.user_id}/read`, {method: 'POST', headers: {'X-CSRF-TOKEN': csrf, Accept: 'application/json'}}); item.unread = 0; renderList(); } catch { history.innerHTML = '<p class="messages-error">Unable to load messages. Please retry.</p>'; } thread.querySelector('[data-full-form]')?.addEventListener('submit', async event => { event.preventDefault(); const form = event.currentTarget; const input = form.elements.body; const body = input.value.trim(); if (!body) return; const response = await fetch(`/chat/${item.user_id}/messages`, {method:'POST', headers:{'Content-Type':'application/json','X-CSRF-TOKEN':csrf,Accept:'application/json'}, body:JSON.stringify({body})}); if (!response.ok) { thread.querySelector('[data-full-error]').textContent = 'Unable to send message.'; return; } input.value = ''; open(item); }); thread.querySelector('[data-full-back]')?.addEventListener('click', () => { thread.innerHTML = '<div class="messages-thread-empty"><h2>Select a conversation</h2><p>Choose someone from the list to start messaging.</p></div>'; }); };
    list?.addEventListener('click', event => { const button = event.target.closest('[data-full-user]'); const item = conversations.find(conversation => String(conversation.user_id) === button?.dataset.fullUser); if (item) open(item); }); search?.addEventListener('input', renderList); renderList();
})();
</script>
@endpush
@endsection
