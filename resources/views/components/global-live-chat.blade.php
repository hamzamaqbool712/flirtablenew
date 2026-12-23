@php($chatWidgetId = 'global-live-chat')
<div id="{{ $chatWidgetId }}" class="global-live-chat" data-chat-widget data-authenticated="{{ auth()->check() ? 'true' : 'false' }}" data-inbox-url="{{ auth()->check() ? route('chat.inbox') : '' }}" data-login-url="{{ route('login') }}" data-register-url="{{ route('register') }}" data-upgrade-url="{{ route('premium') }}" aria-live="polite">
    <div class="global-live-chat-toast" data-chat-toast hidden><span class="global-live-chat-toast-icon"><i data-lucide="message-circle" aria-hidden="true"></i></span><span data-chat-toast-text>New message</span><button type="button" data-chat-toast-close aria-label="Dismiss notification">×</button></div>
    <section class="global-live-chat-popover" data-chat-popover hidden aria-labelledby="global-chat-title" role="dialog">
        <header class="global-live-chat-header"><div><strong id="global-chat-title">Messages</strong><small data-chat-status>Stay connected with your conversations</small></div><div class="global-live-chat-header-actions"><button type="button" data-chat-minimize aria-label="Minimize messages"><i data-lucide="minus" aria-hidden="true"></i></button><button type="button" data-chat-close aria-label="Close messages"><i data-lucide="x" aria-hidden="true"></i></button></div></header>
        <div class="global-live-chat-body" data-chat-body>
            <div class="global-live-chat-auth-state" data-chat-auth-state hidden><span class="global-live-chat-alert-icon"><i data-lucide="bell-ring" aria-hidden="true"></i></span><strong>Sign in to use live chat</strong><p>Create an account to message users and receive replies.</p><div class="global-live-chat-auth-actions"><a class="btn" data-chat-login href="{{ route('login') }}">Sign in</a><a class="outlineBtn" data-chat-register href="{{ route('register') }}">Register</a></div></div>
            <div class="global-live-chat-upgrade-state" data-chat-upgrade-state hidden><span class="global-live-chat-alert-icon"><i data-lucide="lock-keyhole" aria-hidden="true"></i></span><strong>Live chat is part of Premium</strong><p>Upgrade your package to message users and receive replies.</p><a class="btn" href="{{ route('premium') }}">View packages</a></div>
            <div data-chat-conversation-state><label class="global-live-chat-search"><i data-lucide="search" aria-hidden="true"></i><span class="sr-only">Search messages</span><input type="search" data-chat-search placeholder="Search messages…" autocomplete="off"></label><div class="global-live-chat-list" data-chat-list><p class="global-live-chat-empty">Loading conversations…</p></div></div>
            <div class="global-live-chat-thread" data-chat-thread hidden><header class="global-live-chat-thread-header"><button type="button" data-chat-back aria-label="Back to conversations"><i data-lucide="arrow-left" aria-hidden="true"></i></button><span class="global-live-chat-avatar" data-chat-thread-avatar></span><div><strong data-chat-thread-name></strong><small data-chat-thread-status></small></div></header><div class="global-live-chat-thread-messages" data-chat-thread-messages><p class="global-live-chat-empty">Loading messages…</p></div><form class="global-live-chat-thread-form" data-chat-thread-form><input type="text" name="body" maxlength="2000" placeholder="Write a message…" autocomplete="off" required><button type="submit" aria-label="Send message"><i data-lucide="send" aria-hidden="true"></i></button></form><p class="global-live-chat-thread-error" data-chat-thread-error></p></div>
        </div>
        <footer class="global-live-chat-footer"><a href="{{ auth()->check() ? route('chat.index') : route('login') }}" data-chat-full-link>Open full messages <i data-lucide="arrow-up-right" aria-hidden="true"></i></a></footer>
    </section>
    <button type="button" class="global-live-chat-button" data-chat-toggle aria-expanded="false" aria-controls="global-chat-popover" aria-label="Open live chat"><i data-lucide="message-circle" aria-hidden="true"></i><span class="global-live-chat-badge" data-chat-badge hidden>0</span><span class="global-live-chat-dot" data-chat-dot hidden></span></button>
</div>

@once
@push('scripts')
<script>
(() => {
    const widget = document.querySelector('[data-chat-widget]');
    if (!widget) return;
    const toggle = widget.querySelector('[data-chat-toggle]');
    const popover = widget.querySelector('[data-chat-popover]');
    const list = widget.querySelector('[data-chat-list]');
    const search = widget.querySelector('[data-chat-search]');
    const authState = widget.querySelector('[data-chat-auth-state]');
    const upgradeState = widget.querySelector('[data-chat-upgrade-state]');
    const conversationState = widget.querySelector('[data-chat-conversation-state]');
    const thread = widget.querySelector('[data-chat-thread]');
    const threadMessages = widget.querySelector('[data-chat-thread-messages]');
    const threadForm = widget.querySelector('[data-chat-thread-form]');
    const threadInput = threadForm?.elements.body;
    threadInput?.addEventListener('keydown', event => { if (event.key === 'Enter' && !event.shiftKey) { event.preventDefault(); threadForm.requestSubmit(); } });
    const threadError = widget.querySelector('[data-chat-thread-error]');
    const badge = widget.querySelector('[data-chat-badge]');
    const dot = widget.querySelector('[data-chat-dot]');
    const toast = widget.querySelector('[data-chat-toast]');
    const toastText = widget.querySelector('[data-chat-toast-text]');
    let conversations = [];
    let previousUnread = null;
    let selectedConversation = null;
    let pollTimer;
    const isAuthenticated = widget.dataset.authenticated === 'true';
    const escapeHtml = value => String(value ?? '').replace(/[&<>"']/g, character => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[character]));
    const setVisible = (element, visible) => { if (element) element.hidden = !visible; };
    const setOpen = (open) => {
        setVisible(popover, open);
        toggle?.setAttribute('aria-expanded', String(open));
        widget.classList.toggle('is-open', open);
        if (open && !isAuthenticated) { setVisible(authState, true); setVisible(upgradeState, false); setVisible(conversationState, false); }
        if (open && isAuthenticated) loadInbox();
    };
    const showToast = name => {
        if (!toast) return;
        if (toastText) toastText.textContent = 'New message from ' + name;
        toast.hidden = false;
        window.clearTimeout(toast._timer);
        toast._timer = window.setTimeout(() => { toast.hidden = true; }, 6500);
    };
    const render = () => {
        if (!list) return;
        const query = (search?.value || '').trim().toLowerCase();
        const filtered = conversations.filter(item => !query || (item.name + ' ' + item.preview).toLowerCase().includes(query));
        if (!filtered.length) { list.innerHTML = '<p class="global-live-chat-empty">No conversations yet. Start one from Discover People.</p>'; return; }
        list.innerHTML = filtered.map(item => {
            const avatar = item.avatar ? '<img src="' + escapeHtml(item.avatar) + '" alt="">' : '<span>' + escapeHtml(item.initial || 'V') + '</span>';
            const unread = Number(item.unread || 0);
            return '<button class="global-live-chat-conversation ' + (unread ? 'is-unread' : '') + '" type="button" data-chat-conversation="' + escapeHtml(item.user_id) + '"><span class="global-live-chat-avatar">' + avatar + '<i class="' + (item.online ? 'is-online' : '') + '" aria-hidden="true"></i></span><span class="global-live-chat-conversation-copy"><strong>' + escapeHtml(item.name) + '</strong><small>' + escapeHtml(item.preview) + '</small></span><span class="global-live-chat-conversation-meta"><time>' + escapeHtml(item.timestamp || '') + '</time>' + (unread ? '<b>' + (unread > 99 ? '99+' : unread) + '</b>' : '') + '</span></button>';
        }).join('');
    };
    const renderThreadMessages = messages => {
        if (!threadMessages) return;
        if (!messages.length) { threadMessages.innerHTML = '<p class="global-live-chat-empty">No messages yet. Start the conversation.</p>'; return; }
        threadMessages.innerHTML = messages.map(message => '<div class="global-live-chat-message ' + (message.mine ? 'is-mine' : '') + '"><span>' + escapeHtml(message.body) + '</span><time>' + escapeHtml(new Date(message.created_at).toLocaleTimeString([], {hour: 'numeric', minute: '2-digit'})) + (message.read_at && message.mine ? ' · Read' : '') + '</time></div>').join('');
        threadMessages.scrollTop = threadMessages.scrollHeight;
    };
    const openThread = async item => {
        selectedConversation = item;
        setVisible(conversationState, false); setVisible(thread, true);
        const avatar = thread?.querySelector('[data-chat-thread-avatar]');
        if (avatar) avatar.innerHTML = item.avatar ? '<img src="' + escapeHtml(item.avatar) + '" alt="">' : escapeHtml(item.initial || 'V');
        const name = thread?.querySelector('[data-chat-thread-name]'); if (name) name.textContent = item.name;
        const status = thread?.querySelector('[data-chat-thread-status]'); if (status) status.textContent = `${item.country_flag || '🌍'} ${item.country || 'VibeStories member'} · ${item.online ? 'Online now' : 'Offline'}`;
        if (threadMessages) threadMessages.innerHTML = '<p class="global-live-chat-empty">Loading messages…</p>';
        try {
            const response = await fetch(`/chat/${item.user_id}/messages`, {headers: {Accept: 'application/json'}, credentials: 'same-origin'});
            if (!response.ok) throw new Error();
            const data = await response.json(); renderThreadMessages(data.messages || []);
            await fetch(`/chat/${item.user_id}/read`, {method: 'POST', headers: {'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '', Accept: 'application/json'}, credentials: 'same-origin'});
            item.unread = 0; updateBadge(conversations.reduce((total, conversation) => total + Number(conversation.unread || 0), 0));
        } catch { if (threadError) threadError.textContent = 'Unable to load this conversation. Please retry.'; }
    };
    const updateBadge = count => {
        const unread = Number(count || 0);
        if (badge) { badge.textContent = unread > 99 ? '99+' : unread; badge.hidden = unread === 0; }
        if (dot) dot.hidden = unread === 0;
        if (previousUnread !== null && unread > previousUnread && conversations.length) { const fresh = conversations.find(item => Number(item.unread || 0) > 0); if (fresh) showToast(fresh.name); }
        previousUnread = unread;
    };
    const loadInbox = async () => {
        if (!isAuthenticated) return;
        try {
            const response = await fetch(widget.dataset.inboxUrl, {headers: {Accept: 'application/json'}, credentials: 'same-origin'});
            if (!response.ok) throw new Error();
            const data = await response.json();
            if (data.allowed === false) { setVisible(upgradeState, true); setVisible(authState, false); setVisible(conversationState, false); return; }
            setVisible(upgradeState, false); setVisible(authState, false); setVisible(conversationState, true);
            conversations = data.conversations || []; updateBadge(data.unread_count); render();
        } catch { if (list) list.innerHTML = '<p class="global-live-chat-empty">Messages are temporarily unavailable.</p>'; }
    };
    toggle?.addEventListener('click', () => setOpen(popover?.hidden !== false));
    widget.querySelector('[data-chat-close]')?.addEventListener('click', () => setOpen(false));
    widget.querySelector('[data-chat-minimize]')?.addEventListener('click', () => setOpen(false));
    widget.querySelector('[data-chat-toast-close]')?.addEventListener('click', () => { toast.hidden = true; });
    search?.addEventListener('input', render);
    list?.addEventListener('click', event => { const button = event.target.closest?.('[data-chat-conversation]'); if (!button) return; const item = conversations.find(conversation => String(conversation.user_id) === button.dataset.chatConversation); if (item) openThread(item); });
    widget.querySelector('[data-chat-back]')?.addEventListener('click', () => { selectedConversation = null; setVisible(thread, false); setVisible(conversationState, true); render(); });
    threadForm?.addEventListener('submit', async event => { event.preventDefault(); if (!selectedConversation) return; const input = threadForm.elements.body; const body = input.value.trim(); if (!body) return; const button = threadForm.querySelector('button'); button.disabled = true; if (threadError) threadError.textContent = ''; try { const response = await fetch(`/chat/${selectedConversation.user_id}/messages`, {method: 'POST', headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '', Accept: 'application/json'}, body: JSON.stringify({body}), credentials: 'same-origin'}); if (!response.ok) throw new Error(); input.value = ''; await openThread(selectedConversation); } catch { if (threadError) threadError.textContent = 'Message could not be sent. Please retry.'; } finally { button.disabled = false; input.focus(); } });
    document.addEventListener('pointerdown', event => { if (event.target instanceof Element && !event.target.closest('[data-chat-widget]')) setOpen(false); });
    document.addEventListener('keydown', event => { if (event.key === 'Escape') setOpen(false); });
    if (isAuthenticated) { loadInbox(); pollTimer = window.setInterval(loadInbox, 10000); } else { setVisible(dot, true); }
    window.addEventListener('beforeunload', () => window.clearInterval(pollTimer));
})();
</script>
@endpush
@endonce
