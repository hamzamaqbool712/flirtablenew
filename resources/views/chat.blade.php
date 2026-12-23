@extends('layout')

@section('content')
@php($chatName = $chatUser->contactProfile?->display_name ?: $chatUser->name)
<div class="chat-page">
    <a class="back-link" href="{{ url('/discover/'.$chatUser->id) }}">← Back to profile</a>
    <section class="chat-shell box" data-chat data-chat-user="{{ $chatUser->id }}" data-chat-messages-url="{{ route('chat.messages', $chatUser->id) }}" data-chat-send-url="{{ route('chat.send', $chatUser->id) }}" data-chat-read-url="{{ route('chat.read', $chatUser->id) }}">
        <header class="chat-header">
            <div class="chat-user-summary">
                <div class="chat-avatar">
                    @if($chatUser->contactProfile?->profile_image)<img src="{{ asset($chatUser->contactProfile->profile_image) }}" alt="{{ $chatName }}">@else<span>{{ Str::substr($chatName, 0, 1) }}</span>@endif
                </div>
                <div><h1>{{ $chatName }}</h1><p>{{ \App\Support\CountryFlags::emoji($chatUser->contactProfile?->country, $chatUser->contactProfile?->country_code) }} {{ $chatUser->contactProfile?->country ?: 'VibeStories member' }} · <span class="availability-dot"></span>{{ $chatUser->contactProfile?->availability_status === 'online' ? 'Online now' : 'Available soon' }}</p></div>
            </div>
            <div class="chat-header-actions"><a class="outlineBtn" href="{{ route('discover.profile', $chatUser->id) }}">View profile</a><a class="icon-action" href="{{ url('/discover/'.$chatUser->id) }}" aria-label="Close chat" title="Close chat">×</a></div>
        </header>
        @if(!$chatAllowed)
            <div class="chat-upgrade-state"><i data-lucide="lock-keyhole"></i><h2>Chat is part of Premium</h2><p>Upgrade your package to send messages and keep conversation history.</p><a class="btn" href="{{ route('premium') }}">View packages →</a></div>
        @else
            <div class="chat-messages" data-chat-messages aria-live="polite"><p class="chat-loading">Loading messages…</p></div>
            <form class="chat-composer" data-chat-form><label class="sr-only" for="chat-message">Message</label><textarea id="chat-message" name="body" rows="2" maxlength="2000" placeholder="Write a message…" required></textarea><button class="btn" type="submit"><i data-lucide="send"></i> Send</button></form>
            <p class="chat-status" data-chat-status></p>
        @endif
    </section>
</div>
@push('scripts')
<script>
(() => {
    const shell = document.querySelector('[data-chat]');
    if (!shell) return;
    const messages = shell.querySelector('[data-chat-messages]');
    const form = shell.querySelector('[data-chat-form]');
    const status = shell.querySelector('[data-chat-status]');
    form?.elements.body?.addEventListener('keydown', event => { if (event.key === 'Enter' && !event.shiftKey) { event.preventDefault(); form.requestSubmit(); } });
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
    let newest = 0;
    const render = (items) => {
        if (!items.length && !newest) { messages.innerHTML = '<p class="chat-empty">No messages yet. Start the conversation.</p>'; return; }
        items.filter((message) => message.id > newest).forEach((message) => {
            const item = document.createElement('article');
            item.className = `chat-message ${message.mine ? 'mine' : ''}`;
            item.dataset.messageId = message.id;
            item.innerHTML = `<p></p><small>${new Date(message.created_at).toLocaleTimeString([], {hour:'numeric', minute:'2-digit'})}${message.mine && message.read_at ? ' · Read' : ''}</small>`;
            item.querySelector('p').textContent = message.body;
            messages.append(item);
            newest = Math.max(newest, message.id);
        });
        messages.scrollTop = messages.scrollHeight;
    };
    const load = async () => {
        try { const response = await fetch(shell.dataset.chatMessagesUrl, {headers: {'Accept': 'application/json'}}); if (!response.ok) throw new Error(); const data = await response.json(); render(data.messages || []); await fetch(shell.dataset.chatReadUrl, {method: 'POST', headers: {'X-CSRF-TOKEN': csrf, 'Accept': 'application/json'}}); } catch { if (status) status.textContent = 'Unable to load messages. Please try again.'; }
    };
    form?.addEventListener('submit', async (event) => { event.preventDefault(); const input = form.elements.body; const body = input.value.trim(); if (!body) return; const button = form.querySelector('button'); button.disabled = true; try { const response = await fetch(shell.dataset.chatSendUrl, {method: 'POST', headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json'}, body: JSON.stringify({body})}); if (!response.ok) throw new Error(); const data = await response.json(); render([data.message]); input.value = ''; if (status) status.textContent = ''; } catch { if (status) status.textContent = 'Your message could not be sent.'; } finally { button.disabled = false; input.focus(); } });
    load();
    window.setInterval(load, 5000);
})();
</script>
@endpush
@endsection
