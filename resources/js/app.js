import { createIcons, Feather, HeartHandshake, Video, CircleUserRound, Menu, ArrowLeft, ArrowRight, ArrowUpRight, BookOpen, Clock, UserRound, UserPlus, UserCheck, ChevronRight, ChevronDown, Megaphone, Pencil, Users, UsersRound, Star, CalendarDays, ShieldCheck, Link, Eye, Heart, Calendar, MessageCircle, Phone, Lightbulb, Bold, Italic, Underline, List, ListOrdered, Quote, Undo, Redo, Save, Settings, Search, Lock, LockKeyhole, EyeOff, CircleCheck, Crown, Mail, Bookmark, Bell, BellRing, Minus, X, Trash, Camera, Images, Upload, LayoutDashboard, Inbox, CreditCard, BarChart3, ChartNoAxesCombined, ExternalLink, House, SlidersHorizontal, Share2, Moon, Send } from 'lucide';
import Alpine from 'alpinejs';
window.Alpine=Alpine;
document.addEventListener('DOMContentLoaded', () => Alpine.start(), { once: true });
const iconSet = {Feather,HeartHandshake,Video,CircleUserRound,Menu,ArrowLeft,ArrowRight,ArrowUpRight,BookOpen,Clock,UserRound,UserPlus,UserCheck,ChevronRight,ChevronDown,Megaphone,Pencil,Users,UsersRound,Star,CalendarDays,ShieldCheck,Link,Eye,Heart,Calendar,MessageCircle,Phone,Lightbulb,Bold,Italic,Underline,List,ListOrdered,Quote,Undo,Redo,Save,Settings,Search,Lock,LockKeyhole,EyeOff,CircleCheck,Crown,Mail,Bookmark,Bell,BellRing,Minus,X,Trash,Camera,Images,Upload,LayoutDashboard,Inbox,CreditCard,BarChart3,ChartNoAxesCombined,ExternalLink,House,SlidersHorizontal,Share2,Moon,Send};
createIcons({icons:iconSet});
const find = selector => document.querySelector(selector);
const toggle = find('#toggle');
const nav = find('#nav');
const storiesMenu = find('[data-stories-menu]');
const notificationCenter = find('[data-notification-center]');
const notificationPopover = find('[data-notification-popover]');
const notificationList = find('[data-notification-list]');
const notificationCount = find('[data-notification-count]');
let notificationItems = [];
let notificationFilter = 'all';
const notificationType = item => String(item.type || '').toLowerCase();
function renderNotifications(){
    if (!notificationList) return;
    const items = notificationItems.filter(item => notificationFilter === 'all' || (notificationFilter === 'unread' && item.unread) || (notificationFilter === 'offers' && notificationType(item).includes('offer')) || (notificationFilter === 'important' && (notificationType(item).includes('important') || notificationType(item).includes('announcement'))));
    notificationList.replaceChildren();
    if (!items.length) { const empty = document.createElement('p'); empty.className='site-notification-status'; empty.textContent='No notifications yet.'; notificationList.append(empty); return; }
    items.forEach(item => { const button=document.createElement('button'); button.type='button'; button.className=`site-notification-item${item.unread?' is-unread':''}`; button.dataset.notificationId=item.id; const icon=document.createElement('i'); icon.dataset.lucide=item.icon || 'bell'; const body=document.createElement('span'); const title=document.createElement('strong'); title.textContent=item.title; const message=document.createElement('small'); message.textContent=item.message || ''; const time=document.createElement('time'); time.textContent=item.created_at || ''; body.append(title,message); button.append(icon,body,time); button.addEventListener('click',async()=>{ await fetch(`/notifications/${encodeURIComponent(item.id)}/read`,{method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]')?.content||'',Accept:'application/json'}}); item.unread=false; if(item.url) window.location.href=item.url; else renderNotifications(); }); notificationList.append(button); }); createIcons({icons:iconSet});
}
async function loadNotifications(){
    if (!notificationList || document.body.dataset.authenticated !== 'true') return;
    try { const response=await fetch('/notifications',{headers:{Accept:'application/json'}}); if(!response.ok) throw new Error(); const data=await response.json(); notificationItems=data.notifications||[]; if(notificationCount){ notificationCount.textContent=data.unread_count>9?'9+':data.unread_count; notificationCount.hidden=!data.unread_count; } renderNotifications(); } catch { notificationList.replaceChildren(Object.assign(document.createElement('p'),{className:'site-notification-status',textContent:'Unable to load notifications.'})); }
}
notificationCenter?.querySelector('[data-notification-toggle]')?.addEventListener('click',()=>{ const open=notificationPopover.hidden; notificationPopover.hidden=!open; notificationCenter.querySelector('[data-notification-toggle]').setAttribute('aria-expanded',String(open)); if(open) loadNotifications(); });
notificationCenter?.querySelector('[data-notification-close]')?.addEventListener('click',()=>{notificationPopover.hidden=true;});
notificationCenter?.querySelector('[data-notification-read-all]')?.addEventListener('click',async()=>{await fetch('/notifications/read-all',{method:'POST',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]')?.content||'',Accept:'application/json'}}); notificationItems.forEach(item=>item.unread=false); if(notificationCount) notificationCount.hidden=true; renderNotifications();});
notificationCenter?.querySelectorAll('[data-notification-tab]').forEach(tab=>tab.addEventListener('click',()=>{notificationCenter.querySelectorAll('[data-notification-tab]').forEach(button=>button.classList.remove('active')); tab.classList.add('active'); notificationFilter=tab.dataset.notificationTab; renderNotifications();}));
loadNotifications();
setInterval(loadNotifications, 30000);
function closeMenu(){
    nav?.classList.remove('open');
    toggle?.setAttribute('aria-expanded','false');
    find('.menu')?.removeAttribute('open');
}
if (toggle && nav) toggle.onclick = () => toggle.setAttribute('aria-expanded', nav.classList.toggle('open'));
document.addEventListener('keydown',event=>{
    if(event.key==='Escape'){
        closeMenu();
        storiesMenu?.removeAttribute('open');
    }
});
document.addEventListener('click',event=>{
    if(!(event.target instanceof Element)) return;
    if(!event.target.closest('header')) closeMenu();
    if(!event.target.closest('[data-stories-menu]')) storiesMenu?.removeAttribute('open');
    if(!event.target.closest('[data-notification-center]') && notificationPopover) notificationPopover.hidden=true;
    if(!event.target.closest('.site-navbar-account')) document.querySelectorAll('.site-navbar-account[open]').forEach(item => item.removeAttribute('open'));
});
storiesMenu?.addEventListener('toggle', () => {
    storiesMenu.querySelector('summary')?.setAttribute('aria-expanded', String(storiesMenu.open));
});
document.querySelectorAll('[data-modal]').forEach(button=>button.onclick=()=>document.getElementById(button.dataset.modal).showModal());
document.querySelectorAll('[data-auto]').forEach(input=>input.onchange=()=>input.form.requestSubmit());
const age=find('#age');
if(age){
    age.showModal();
    age.oncancel=e=>{e.preventDefault();location.href='/'};
}
find('#eye')?.addEventListener('click',()=>{
    const field=find('[name=password]');
    field.type=field.type==='password'?'text':'password';
});
find('#copy')?.addEventListener('click',async event=>{
    const button=event.currentTarget;
    try{await navigator.clipboard.writeText(location.href);button.textContent='Copied!'}
    catch{button.textContent=location.href}
});
function activate(){
    const selected=document.getElementById(location.hash.slice(1))||find('.settings details');
    if(!selected?.matches('.settings details')) return;
    document.querySelectorAll('.settings details').forEach(panel=>panel.open=selected===panel);
    document.querySelectorAll('.side a').forEach(link=>link.classList.toggle('selected',link.hash==='#'+selected.id));
}
activate();
window.addEventListener('hashchange',activate);
document.querySelectorAll('.side a').forEach(link=>link.onclick=()=>{document.getElementById(link.hash.slice(1)).open=true});
const avatar=find('[name=avatar]');
const profilePhotoInput=find('.profile-photo-upload input[type=file]');
if (profilePhotoInput) { profilePhotoInput.name='photos[]'; profilePhotoInput.multiple=true; }
avatar?.addEventListener('change',()=>{
    if(!avatar.files.length) return;
    const img=avatar.parentElement.querySelector('img')||new Image();
    img.src=URL.createObjectURL(avatar.files[0]);
    avatar.parentElement.prepend(img);
});
if(find('#writer')) import('./writer.js');

const chipScroller = find('#story-chips') || find('.browse-toolbar .chip-scroller') || find('.discover-toolbar .chip-scroller');
document.querySelectorAll('[data-scroll]').forEach(button => button.addEventListener('click', () => chipScroller?.scrollBy({left: button.dataset.scroll === 'left' ? -260 : 260, behavior: 'smooth'})));
const drawer = find('[data-filter-drawer]');
const backdrop = find('.filter-backdrop');
const setDrawer = open => {
    if (!drawer) return;
    drawer.classList.toggle('is-open', open);
    drawer.setAttribute('aria-hidden', String(!open));
    if (backdrop) { backdrop.hidden = !open; backdrop.classList.toggle('is-open', open); }
    document.body.classList.toggle('drawer-open', open);
};
document.querySelectorAll('[data-filter-open]').forEach(button => button.addEventListener('click', () => setDrawer(true)));
document.querySelectorAll('[data-filter-close]').forEach(button => button.addEventListener('click', () => setDrawer(false)));
document.addEventListener('keydown', event => { if (event.key === 'Escape') setDrawer(false); });
const filterForm = find('#story-filters');
filterForm?.addEventListener('submit', async event => {
    event.preventDefault();
    const params = new URLSearchParams(new FormData(filterForm));
    const response = await fetch(`/stories?${params}`, {headers: {Accept: 'application/json'}});
    if (!response.ok) return;
    const data = await response.json();
    find('#story-results').innerHTML = data.html;
    history.replaceState(null, '', `/stories?${params}`);
    setDrawer(false);
    createIcons({icons:iconSet});
});
find('[data-filter-clear]')?.addEventListener('click', () => {
    filterForm?.reset();
    const sort = filterForm?.querySelector('[name=sort]');
    if (sort) sort.value = 'latest';
    document.querySelectorAll('[data-modern-select]').forEach(select => { select.classList.remove('is-open'); const trigger = select.querySelector('[data-modern-trigger]'); if (trigger) trigger.firstChild.textContent = `${select.dataset.name === 'country' ? 'All countries' : select.dataset.name === 'method' ? 'Any method' : 'Everyone'} `; });
    document.querySelectorAll('[data-radio-group]').forEach(button => button.classList.toggle('selected', button.dataset.value === ''));
    document.querySelectorAll('[data-toggle-filter]').forEach(button => { button.setAttribute('aria-pressed', 'false'); button.classList.remove('is-on'); });
});
const discoverForm = find('#discover-filters');
const discoverResults = find('#discover-results');
document.addEventListener('submit', async event => {
    const form = event.target.closest?.('[data-follow-form]');
    if (!(form instanceof HTMLFormElement)) return;
    event.preventDefault();
    const button = form.querySelector('[data-follow]');
    if (!(button instanceof HTMLButtonElement)) return;
    button.disabled = true;
    try {
        const response = await fetch(form.action, {method: 'POST', headers: {'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '', Accept: 'application/json'}});
        if (response.status === 401) { window.location.href = '/login'; return; }
        if (!response.ok) throw new Error();
        const data = await response.json();
        button.dataset.following = String(data.following);
        button.classList.toggle('is-following', data.following);
        button.dataset.tooltip = data.following ? 'Following' : 'Follow';
        button.setAttribute('aria-label', data.following ? 'Following' : 'Follow');
        button.setAttribute('title', data.following ? 'Following' : 'Follow');
        const icon = button.querySelector('[data-lucide]');
        if (icon) {
            icon.setAttribute('data-lucide', data.following ? 'user-check' : 'user-plus');
            createIcons({icons:iconSet});
        }
        const label = button.querySelector('[data-follow-label]');
        if (label) label.textContent = data.following ? 'Following' : 'Follow';
        form.closest('.contact-card, .contact-detail')?.querySelectorAll('[data-follow-count]').forEach(element => { element.textContent = `${Number(data.followers_count).toLocaleString()} followers`; });
    } catch { window.alert('Unable to update this follow right now.'); }
    finally { button.disabled = false; }
});
async function applyDiscover(params) {
    const endpoint = location.pathname.startsWith('/video-calls') ? '/video-calls' : '/discover';
    const response = await fetch(`${endpoint}?${params}`, {headers: {Accept: 'application/json'}});
    if (!response.ok) return;
    const data = await response.json();
    discoverResults.innerHTML = data.html;
    createIcons({icons:iconSet});
}
discoverForm?.addEventListener('submit', event => { event.preventDefault(); applyDiscover(new URLSearchParams(new FormData(discoverForm))); setDrawer(false); });
document.querySelectorAll('[data-discover-filter]').forEach(button => button.addEventListener('click', () => { document.querySelectorAll('[data-discover-filter], .discover-toolbar .chip').forEach(chip => chip.classList.remove('selected')); button.classList.add('selected'); const params = new URLSearchParams(); params.set(button.dataset.discoverFilter, button.dataset.value); applyDiscover(params); }));
document.querySelectorAll('[data-modern-select]').forEach(select => {
    const trigger = select.querySelector('[data-modern-trigger]');
    trigger?.addEventListener('click', event => { event.stopPropagation(); document.querySelectorAll('[data-modern-select].is-open').forEach(item => item !== select && item.classList.remove('is-open')); select.classList.toggle('is-open'); });
    select.querySelectorAll('.modern-options button').forEach(option => option.addEventListener('click', () => {
        const field = discoverForm?.querySelector(`[name="${select.dataset.name}"]`);
        if (field) field.value = option.dataset.value;
        if (trigger) trigger.firstChild.textContent = `${option.textContent.trim()} `;
        select.querySelectorAll('.modern-options button').forEach(item => item.classList.toggle('selected', item === option));
        select.classList.remove('is-open');
    }));
});
document.querySelectorAll('[data-radio-group]').forEach(button => button.addEventListener('click', () => {
    const group = button.dataset.radioGroup;
    discoverForm?.querySelector(`[name="${group}"]`)?.setAttribute('value', button.dataset.value);
    document.querySelectorAll(`[data-radio-group="${group}"]`).forEach(item => item.classList.toggle('selected', item === button));
}));
document.querySelectorAll('[data-toggle-filter]').forEach(button => button.addEventListener('click', () => {
    const active = button.getAttribute('aria-pressed') !== 'true';
    button.setAttribute('aria-pressed', String(active));
    const field = discoverForm?.querySelector(`[name="${button.dataset.toggleFilter}"]`);
    if (field) field.value = active ? 'online' : '';
    button.classList.toggle('is-on', active);
}));
document.querySelectorAll('[data-settings-tab]').forEach(button => button.addEventListener('click', () => {
    const tab = button.dataset.settingsTab;
    document.querySelectorAll('[data-settings-tab]').forEach(item => item.classList.toggle('active', item === button));
    document.querySelectorAll('[data-settings-panel]').forEach(panel => { panel.hidden = panel.dataset.settingsPanel !== tab; });
    const url = new URL(window.location.href);
    url.searchParams.set('tab', tab);
    window.history.replaceState({}, '', url);
}));
const settingsTab = new URLSearchParams(window.location.search).get('tab');
if (settingsTab) document.querySelector(`[data-settings-tab="${settingsTab}"]`)?.click();
document.querySelector('[data-test-email]')?.addEventListener('click', async event => {
    const button = event.currentTarget;
    button.disabled = true;
    button.textContent = 'Testing…';
    const response = await fetch('/admin/settings/test-email', {method: 'POST', headers: {'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content, Accept: 'application/json'}});
    const data = await response.json().catch(() => ({message: 'Unable to test email configuration.'}));
    button.disabled = false;
    button.textContent = data.message;
    button.classList.toggle('is-error', !response.ok);
});
document.querySelectorAll('[data-age-range]').forEach(range => range.addEventListener('input', () => { const output = range.closest('.range-field')?.querySelector('[data-age-output]'); if (output) output.textContent = `18–${range.value}${range.value === '65' ? '+' : ''}`; }));
document.addEventListener('click', event => { if (!event.target.closest('[data-modern-select]')) document.querySelectorAll('[data-modern-select].is-open').forEach(item => item.classList.remove('is-open')); });
const accessContact = async button => {
    if (button.disabled) return;
    button.disabled = true;
    try {
        const csrfToken = window.csrfToken || document.querySelector('meta[name="csrf-token"]')?.content || '';
        const response = await fetch(`/discover/${button.dataset.user}/contact-access`, {method:'POST', headers:{'Content-Type':'application/json','X-CSRF-TOKEN':csrfToken,'Accept':'application/json'}, body:JSON.stringify({method:button.dataset.contactAccess})});
        if (response.status === 401) { window.location.href = '/login'; return; }
        if (!response.ok) {
            const data = await response.json().catch(() => ({}));
            window.alert(data.message || 'This contact method is not available yet.');
            return;
        }
        const data = await response.json();
        if (button.dataset.contactAccess === 'whatsapp') window.location.href = `https://wa.me/${data.value.replace(/[^0-9]/g,'')}`;
        else window.location.href = `tel:${data.value}`;
    } finally {
        button.disabled = false;
    }
};
document.addEventListener('click', event => {
    const button = event.target.closest?.('[data-contact-access]');
    if (button instanceof HTMLButtonElement) accessContact(button);
});
document.querySelectorAll('[data-share-profile]').forEach(button => button.addEventListener('click', async () => {
    const url = button.dataset.shareUrl;
    const title = (button.dataset.shareName || 'VibeStories profile') + ' on VibeStories';
    try {
        if (navigator.share) await navigator.share({title, url});
        else {
            await navigator.clipboard.writeText(url);
            button.setAttribute('data-tooltip', 'Profile link copied');
            setTimeout(() => button.removeAttribute('data-tooltip'), 1800);
        }
    } catch (error) {
        if (error.name !== 'AbortError') window.alert('Could not share this profile.');
    }
}));
const lightboxPortal = find('[data-lightbox-portal]');
const lightboxSourceSelector = '[data-lightbox-source], [data-gallery-image]';
if (lightboxPortal) {
    const lightbox = document.createElement('div');
    lightbox.className = 'site-lightbox';
    lightbox.setAttribute('role', 'dialog');
    lightbox.setAttribute('aria-modal', 'true');
    lightbox.setAttribute('aria-label', 'Image preview');
    lightbox.innerHTML = '<div class="site-lightbox-backdrop" data-lightbox-backdrop></div><div class="site-lightbox-frame"><button type="button" class="site-lightbox-close" data-lightbox-close aria-label="Close image preview">×</button><button type="button" class="site-lightbox-arrow site-lightbox-prev" data-lightbox-prev aria-label="Previous image">‹</button><img class="site-lightbox-image" data-lightbox-image alt=""><button type="button" class="site-lightbox-arrow site-lightbox-next" data-lightbox-next aria-label="Next image">›</button></div>';
    lightboxPortal.append(lightbox);
    let lightboxSources = [];
    let lightboxIndex = 0;
    let savedScrollPosition = 0;
    let savedBodyStyles = {};
    const lightboxImage = lightbox.querySelector('[data-lightbox-image]');
    const getSourceUrl = source => source.dataset.lightboxSource || source.dataset.galleryImage;
    const getSourceAlt = source => source.dataset.lightboxAlt || source.dataset.galleryAlt || source.querySelector('img')?.alt || '';
    const refreshSources = () => { lightboxSources = [...document.querySelectorAll(lightboxSourceSelector)]; };
    const renderLightboxImage = () => {
        const source = lightboxSources[lightboxIndex];
        if (!source) return;
        lightboxImage.src = getSourceUrl(source);
        lightboxImage.alt = getSourceAlt(source);
    };
    const lockPage = () => {
        savedScrollPosition = window.scrollY;
        savedBodyStyles = {position: document.body.style.position, top: document.body.style.top, width: document.body.style.width, overflow: document.body.style.overflow};
        document.body.style.position = 'fixed';
        document.body.style.top = `-${savedScrollPosition}px`;
        document.body.style.width = '100%';
        document.body.style.overflow = 'hidden';
    };
    const unlockPage = () => {
        document.body.style.position = savedBodyStyles.position || '';
        document.body.style.top = savedBodyStyles.top || '';
        document.body.style.width = savedBodyStyles.width || '';
        document.body.style.overflow = savedBodyStyles.overflow || '';
        window.scrollTo(0, savedScrollPosition);
    };
    const closeLightbox = () => {
        if (!lightbox.classList.contains('is-open')) return;
        lightbox.classList.remove('is-open');
        lightboxImage.removeAttribute('src');
        document.body.classList.remove('site-lightbox-open');
        unlockPage();
    };
    const openLightbox = index => {
        lightboxIndex = index;
        renderLightboxImage();
        lockPage();
        lightbox.classList.add('is-open');
        document.body.classList.add('site-lightbox-open');
        lightbox.querySelector('[data-lightbox-close]').focus();
    };
    const moveLightbox = direction => {
        lightboxIndex = (lightboxIndex + direction + lightboxSources.length) % lightboxSources.length;
        renderLightboxImage();
    };
    document.addEventListener('click', event => {
        const source = event.target.closest?.(lightboxSourceSelector);
        if (!source || lightbox.contains(source)) return;
        event.preventDefault();
        refreshSources();
        openLightbox(lightboxSources.indexOf(source));
    });
    lightbox.querySelector('[data-lightbox-close]').addEventListener('click', closeLightbox);
    lightbox.querySelector('[data-lightbox-backdrop]').addEventListener('click', closeLightbox);
    lightbox.querySelector('[data-lightbox-prev]').addEventListener('click', () => moveLightbox(-1));
    lightbox.querySelector('[data-lightbox-next]').addEventListener('click', () => moveLightbox(1));
    document.addEventListener('keydown', event => {
        if (!lightbox.classList.contains('is-open')) return;
        if (event.key === 'Escape') closeLightbox();
        if (event.key === 'ArrowLeft') moveLightbox(-1);
        if (event.key === 'ArrowRight') moveLightbox(1);
    });
}

const adminDrawer = find('[data-admin-drawer]');
const adminShell = find('[data-admin-shell]');
const adminSidebar = find('[data-admin-sidebar]');
const adminBackdrop = find('.admin-backdrop');
const setAdminOverlay = open => {
    document.body.classList.toggle('admin-overlay-open', open);
    adminBackdrop?.classList.toggle('is-open', open);
};
const setAdminDrawer = open => {
    if (!adminDrawer) return;
    adminDrawer.classList.toggle('is-open', open);
    adminDrawer.setAttribute('aria-hidden', String(!open));
    setAdminOverlay(open || adminSidebar?.classList.contains('is-open'));
};
const renderUserDetails = data => {
    if (!adminDrawer) return;
    const panel = adminDrawer.querySelector('[data-user-detail]');
    if (!panel) return;
    panel.hidden = false;
    const values = {...data.account, ...data.profile};
    if (data.subscription) {
        values.subscription_package = data.subscription.package;
        values.subscription_status = data.subscription.status;
        values.subscription_started = data.subscription.started;
        values.subscription_expires = data.subscription.expires;
    }
    const booleanKeys = ['verified', 'whatsapp', 'phone_visible', 'show_in_discover', 'available_to_connect', 'profile_completed', 'photo_uploaded'];
    Object.entries(values).forEach(([key, value]) => {
        adminDrawer.querySelectorAll(`[data-user-detail-value="${key}"]`).forEach(target => {
            if (key === 'country') target.textContent = `${data.account.country_flag || '🌍'} ${value || '—'}`;
            else if (booleanKeys.includes(key)) target.textContent = value ? 'Visible / Yes' : 'Hidden / No';
            else if (Array.isArray(value)) target.textContent = value.length ? value.join(', ') : '—';
            else if (value && typeof value === 'object') target.textContent = JSON.stringify(value);
            else target.textContent = value ?? '—';
        });
    });
    const letter = adminDrawer.querySelector('[data-user-avatar-letter]');
    if (letter) letter.textContent = (data.account.name || 'U').slice(0, 1).toUpperCase();
    const avatar = adminDrawer.querySelector('[data-user-avatar]');
    if (avatar) {
        avatar.hidden = !data.account.avatar_url;
        if (data.account.avatar_url) avatar.src = data.account.avatar_url;
    }
    const escapeHtml = value => String(value ?? '').replace(/[&<>'"]/g, character => ({'&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#39;', '"': '&quot;'}[character]));
    let photos = adminDrawer.querySelector('[data-user-photos]');
    if (!photos) {
        const accountTab = adminDrawer.querySelector('[data-user-tab="account"]');
        const gallery = document.createElement('div');
        gallery.className = 'admin-user-gallery';
        gallery.innerHTML = '<strong>Profile photos</strong><div class="admin-user-gallery-scroller" data-user-photos></div>';
        accountTab?.querySelector('.detail-grid')?.before(gallery);
        photos = gallery.querySelector('[data-user-photos]');
    }
    if (photos) photos.innerHTML = data.photos?.length ? data.photos.map(photo => `<figure><img src="${escapeHtml(photo.url)}" alt="${escapeHtml(data.account.name || 'User')} profile photo" loading="lazy"><figcaption>${photo.primary ? 'Primary' : escapeHtml(photo.status || 'Photo')}</figcaption></figure>`).join('') : '<p class="form-help">No profile photos uploaded.</p>';
    const stories = adminDrawer.querySelector('[data-user-stories]');
    if (stories) stories.innerHTML = data.stories?.length ? data.stories.map(story => `<li><a href="${escapeHtml(story.url)}" target="_blank">${escapeHtml(story.title)}</a><span>${escapeHtml(story.category || 'Uncategorized')} · ${escapeHtml(story.status)} · SEO ${escapeHtml(story.seo_score)}</span></li>`).join('') : '<li>No stories found.</li>';
    const payments = adminDrawer.querySelector('[data-user-payments]');
    if (payments) payments.innerHTML = data.payments?.length ? data.payments.map(payment => `<li><strong>${escapeHtml(payment.reference)}</strong><span>${escapeHtml(payment.package || 'Package')} · ${escapeHtml(payment.currency)} ${escapeHtml(payment.amount)} · ${escapeHtml(payment.status)}</span><small>${escapeHtml(payment.date || '')}</small></li>`).join('') : '<li>No payments found.</li>';
    const activity = adminDrawer.querySelector('[data-user-activity]');
    if (activity) activity.innerHTML = data.activity?.length ? data.activity.map(item => `<li><strong>${escapeHtml(item.label)}</strong><span>${escapeHtml(item.detail || '')}</span><small>${escapeHtml(item.date || '')}</small></li>`).join('') : '<li>No recent activity.</li>';
};
const loadUserDetails = async userId => {
    if (!adminDrawer || !userId) return;
    const panel = adminDrawer.querySelector('[data-user-detail]');
    if (!panel) return;
    panel.hidden = false;
    const response = await fetch(`/admin/users/${userId}/details`, {headers: {Accept: 'application/json'}});
    if (response.ok) renderUserDetails(await response.json());
};
const fillAdminRecord = data => {
    if (!adminDrawer) return;
    Object.entries(data || {}).forEach(([name, value]) => {
        const field = adminDrawer.querySelector('[name="' + name + '"]');
        if (!field) return;
        if (field.type === 'checkbox') field.checked = Boolean(value);
        else field.value = value ?? '';
    });
};
const loadAdminRecord = async button => {
    const section = adminDrawer?.dataset.adminSection;
    const match = button.dataset.adminAction?.match(/\/(stories|submissions)\/(\d+)$/);
    if (!adminDrawer || !section || !match || button.dataset.adminExisting !== '1') return;
    const response = await fetch('/admin/' + match[1] + '/' + match[2] + '/data', {headers: {Accept: 'application/json'}});
    if (response.ok) fillAdminRecord(await response.json());
};
document.querySelectorAll('[data-admin-drawer-open]').forEach(button => button.addEventListener('click', event => {
    if (!adminDrawer) return;
    if (button.tagName === 'A') event.preventDefault();
    const section = adminDrawer.dataset.adminSection;
    const form = adminDrawer.querySelector('form');
    form?.reset();
    form?.querySelectorAll('input[type="hidden"]').forEach(field => {
        if (field.name !== '_token') field.value = field.defaultValue || '0';
    });
    if (form) form.action = button.dataset.adminAction || `/admin/${location.pathname.split('/')[2] || 'stories'}`;
    Object.entries(button.dataset).forEach(([key, value]) => {
        if (!key.startsWith('admin') || key === 'adminAction') return;
        const fieldName = key.slice(5).replace(/^[A-Z]/, letter => letter.toLowerCase()).replace(/[A-Z]/g, letter => `_${letter.toLowerCase()}`);
        const field = adminDrawer.querySelector(`[name="${fieldName}"]`);
        if (!field) return;
        if (field.type === 'checkbox') field.checked = value === '1' || value === 'true';
        else field.value = value;
    });
    if (section === 'packages') {
        ['active', 'popular'].forEach(name => {
            const toggle = adminDrawer.querySelector(`input.switch[name="${name}"]`);
            if (toggle && button.dataset[name] !== undefined) toggle.checked = button.dataset[name] === '1' || button.dataset[name] === 'true';
        });
    }
    if (section === 'packages') {
        const featureIds = new Set((button.dataset.adminFeatureIds || '').split(',').filter(Boolean));
        let featureLimits = {};
        try { featureLimits = JSON.parse(button.dataset.adminFeatureLimits || '{}'); } catch (error) { featureLimits = {}; }
        adminDrawer.querySelectorAll('input[name="feature_ids[]"]').forEach(field => { field.checked = featureIds.has(field.value); });
        adminDrawer.querySelectorAll('input[name^="feature_limits["]').forEach(field => {
            const featureId = field.name.match(/\[(\d+)\]/)?.[1];
            field.value = featureId && featureLimits[featureId] !== null && featureLimits[featureId] !== undefined ? featureLimits[featureId] : '';
        });
        adminDrawer.querySelectorAll('input[name^="feature_unlimited["]').forEach(field => {
            const featureId = field.name.match(/\[(\d+)\]/)?.[1];
            field.checked = featureId && featureIds.has(featureId) && (featureLimits[featureId] === null || featureLimits[featureId] === undefined);
        });
    }
    const preview = adminDrawer.querySelector('[data-drawer-preview]');
    const recordLabel = button.dataset.adminTitle || button.dataset.adminName || button.dataset.adminDisplayName || button.dataset.adminReference;
    if (preview) preview.textContent = recordLabel || (button.dataset.adminExisting === '1' ? 'Selected record' : 'New record');
    adminDrawer.dataset.existing = button.dataset.adminExisting === '1' ? 'true' : 'false';
    const userPanel = adminDrawer.querySelector('[data-user-detail]');
    const userEdit = adminDrawer.querySelector('[data-user-edit-fields]');
    if (userPanel) userPanel.hidden = button.dataset.adminUserId ? false : true;
    if (userEdit) userEdit.hidden = Boolean(button.dataset.adminUserId);
    const paymentDetails = adminDrawer.querySelector('[data-drawer-details]');
    if (paymentDetails) {
        const isExistingPayment = button.dataset.adminExisting === '1';
        paymentDetails.hidden = !isExistingPayment;
        const details = {
            reference: button.dataset.adminReference ? `#${button.dataset.adminReference}` : '—',
            user: button.dataset.adminName || '—',
            package: button.dataset.adminPackage || '—',
            amount: button.dataset.adminCents ? `$${(Number(button.dataset.adminCents) / 100).toFixed(2)}` : '—',
            date: button.dataset.adminDate || '—',
            method: button.dataset.adminMethod || 'Card',
            providerReference: button.dataset.adminProviderReference || '—',
            invoiceReference: button.dataset.adminInvoiceReference || '—',
        };
        Object.entries(details).forEach(([key, value]) => {
            const targetName = key.replace(/[A-Z]/g, letter => `-${letter.toLowerCase()}`);
            const target = paymentDetails.querySelector(`[data-drawer-${targetName}]`);
            if (target) target.textContent = value;
        });
    }
    setAdminDrawer(true);
    loadAdminRecord(button);
    if (button.dataset.adminUserId) loadUserDetails(button.dataset.adminUserId);
}));
document.querySelectorAll('[data-admin-drawer-close]').forEach(button => button.addEventListener('click', () => setAdminDrawer(false)));
document.querySelectorAll('[data-package-feature-search]').forEach(input => input.addEventListener('input', () => {
    const query = input.value.trim().toLowerCase();
    input.closest('.package-features-fieldset')?.querySelectorAll('[data-package-feature-option]').forEach(option => {
        option.hidden = query !== '' && !option.dataset.featureSearchText.includes(query);
    });
}));
document.querySelectorAll('[data-package-feature-option]').forEach(option => {
    const checkbox = option.querySelector('input[name="feature_ids[]"]');
    if (!checkbox || !option.querySelector('.feature-limit')) return;
    const featureId = checkbox.value;
    const controls = document.createElement('label');
    controls.className = 'feature-limit-controls';
    const unlimited = document.createElement('input');
    unlimited.type = 'checkbox';
    unlimited.name = `feature_unlimited[${featureId}]`;
    unlimited.value = '1';
    const text = document.createElement('span');
    text.textContent = 'Unlimited';
    controls.append(unlimited, text);
    option.append(controls);
    unlimited.addEventListener('change', () => {
        const limit = option.querySelector('.feature-limit');
        if (limit) {
            limit.disabled = unlimited.checked;
            if (unlimited.checked) limit.value = '';
        }
    });
});
document.querySelectorAll('.package-feature-list').forEach(list => {
    const groupNames = {
        Communication: ['chat', 'message', 'emoji', 'phone call', 'video call', 'gift', 'read receipt', 'typing', 'unlimited messages'],
        'Profile & Discovery': ['profile', 'discover', 'follow', 'follower', 'visitor', 'photo', 'lightbox', 'verified', 'priority', 'online status', 'social link'],
        'Stories & Content': ['story', 'publish', 'premium story', 'bookmark', 'early access to stories'],
        Experience: ['advertisement', 'support', 'customization', 'analytics', 'impression', 'engagement', 'expiry', 'early access to new'],
    };
    const options = [...list.querySelectorAll('[data-package-feature-option]')];
    const groups = new Map(Object.keys(groupNames).map(name => [name, []]));
    options.forEach(option => {
        const title = option.querySelector('strong')?.textContent?.toLowerCase() || '';
        const group = Object.entries(groupNames).find(([, terms]) => terms.some(term => title.includes(term)))?.[0] || 'Experience';
        groups.get(group).push(option);
    });
    list.replaceChildren();
    groups.forEach((items, name) => {
        if (!items.length) return;
        const heading = document.createElement('h3');
        heading.className = 'package-feature-group-heading';
        heading.textContent = name;
        list.append(heading, ...items);
    });
});
document.querySelectorAll('input[name^="feature_unlimited["]').forEach(unlimited => unlimited.addEventListener('change', () => {
    const limit = unlimited.closest('.feature-limit-controls')?.querySelector('.feature-limit');
    if (limit) {
        limit.disabled = unlimited.checked;
        if (unlimited.checked) limit.value = '';
    }
}));
document.querySelectorAll('[data-admin-import]').forEach(input => input.addEventListener('change', () => {
    if (input.files?.length) input.closest('form')?.submit();
}));
document.querySelectorAll('[data-user-tab-button]').forEach(button => button.addEventListener('click', () => {
    const tab = button.dataset.userTabButton;
    document.querySelectorAll('[data-user-tab-button]').forEach(item => item.classList.toggle('active', item === button));
    adminDrawer?.querySelectorAll('[data-user-tab]').forEach(panel => { panel.hidden = panel.dataset.userTab !== tab; });
}));
adminDrawer?.querySelector('[data-user-edit]')?.addEventListener('click', () => {
    const fields = adminDrawer.querySelector('[data-user-edit-fields]');
    if (fields) fields.hidden = false;
});
adminDrawer?.querySelectorAll('[data-user-action]').forEach(button => button.addEventListener('click', async () => {
    const userId = adminDrawer.querySelector('[name="email"]')?.closest('form')?.action?.match(/users\/(\d+)/)?.[1];
    if (!userId) return;
    const response = await fetch(`/admin/users/${userId}/${button.dataset.userAction}`, {method: 'POST', headers: {'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content, Accept: 'application/json'}});
    if (response.ok) location.reload();
}));
adminDrawer?.querySelector('[data-user-delete]')?.addEventListener('click', async () => {
    const userId = adminDrawer.querySelector('form')?.action?.match(/users\/(\d+)/)?.[1];
    if (!userId || !window.confirm('Delete this user and their account data?')) return;
    const response = await fetch(`/admin/users/${userId}`, {method: 'DELETE', headers: {'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content, Accept: 'application/json'}});
    if (response.ok) location.reload();
});
const closeAdminSidebar = () => {
    adminSidebar?.classList.remove('is-open');
    setAdminOverlay(adminDrawer?.classList.contains('is-open'));
};
document.querySelectorAll('[data-admin-open]').forEach(button => button.addEventListener('click', () => {
    adminSidebar?.classList.add('is-open');
    setAdminOverlay(true);
}));
document.querySelectorAll('[data-admin-close]').forEach(button => button.addEventListener('click', closeAdminSidebar));
document.querySelector('[data-admin-collapse]')?.addEventListener('click', () => {
    if (window.matchMedia('(max-width: 760px)').matches) {
        closeAdminSidebar();
        return;
    }
    adminShell?.classList.toggle('is-collapsed');
    localStorage.setItem('vibestories-admin-collapsed', adminShell?.classList.contains('is-collapsed') ? '1' : '0');
});
if (localStorage.getItem('vibestories-admin-collapsed') === '1') adminShell?.classList.add('is-collapsed');
document.querySelector('[data-admin-theme]')?.addEventListener('click', () => {
    document.body.classList.toggle('admin-dark');
    localStorage.setItem('vibestories-admin-theme', document.body.classList.contains('admin-dark') ? 'dark' : 'light');
});
if (localStorage.getItem('vibestories-admin-theme') === 'dark') document.body.classList.add('admin-dark');
adminBackdrop?.addEventListener('click', () => { setAdminDrawer(false); closeAdminSidebar(); });
document.addEventListener('pointerdown', event => {
    if (!(event.target instanceof Element)) return;
    if (!adminDrawer?.classList.contains('is-open') || adminDrawer.contains(event.target) || event.target.closest('[data-admin-drawer-open]')) return;
    setAdminDrawer(false);
});
document.addEventListener('click', event => {
    if (!(event.target instanceof Element)) return;
    if (!event.target.closest('.admin-header details')) document.querySelectorAll('.admin-header details[open]').forEach(item => item.removeAttribute('open'));
});
document.addEventListener('keydown', event => { if (event.key === 'Escape') { setAdminDrawer(false); closeAdminSidebar(); document.querySelectorAll('details[open]').forEach(item => item.removeAttribute('open')); } });
adminDrawer?.querySelector('form')?.addEventListener('submit', event => {
    const button = event.currentTarget.querySelector('button[type="submit"]');
    if (button) { button.disabled = true; button.textContent = 'Saving…'; }
});
const adminSection = location.pathname.split('/')[2];
const adminChecks = [...document.querySelectorAll('.admin-check')];
const adminMaster = document.querySelector('thead .admin-check');
const selectedChecks = () => adminChecks.filter(check => check !== adminMaster && check.checked);
const refreshSelectedCount = () => { const count = selectedChecks().length; const label = find('[data-selected-count]'); const bar = find('[data-bulk-bar]'); if (label) label.textContent = `${count} selected`; bar?.classList.toggle('has-selection', count > 0); };
adminMaster?.addEventListener('change', () => { adminChecks.filter(check => check !== adminMaster).forEach(check => { check.checked = adminMaster.checked; }); refreshSelectedCount(); });
adminChecks.forEach(check => check.addEventListener('change', refreshSelectedCount));
refreshSelectedCount();
document.querySelectorAll('[data-bulk-action]').forEach(button => button.addEventListener('click', async () => {
    const selected = selectedChecks();
    if (!selected.length) return;
    if (button.dataset.bulkAction === 'delete' && !window.confirm('Delete the selected records? This cannot be undone.')) return;
    const form = new FormData();
    selected.forEach(check => form.append('ids[]', check.value));
    form.append('action', button.dataset.bulkAction);
    const response = await fetch(`/admin/${adminSection}/bulk`, {method:'POST', headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]')?.content, Accept:'application/json'}, body:form});
    if (response.ok || response.redirected) location.reload();
}));

if (!document.body.classList.contains('admin-app')) {
    const logAnalytics = eventType => fetch('/analytics/events', {method: 'POST', headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content, Accept: 'application/json'}, body: JSON.stringify({event_type: eventType, source: location.pathname})}).catch(() => {});
    logAnalytics('page_view');
    document.addEventListener('click', event => {
        const target = event.target instanceof Element ? event.target.closest('a,button') : null;
        if (!target) return;
        const href = target.getAttribute('href') || '';
        if (target.hasAttribute('data-share-profile')) logAnalytics('share_click');
        else if (target.matches('[data-contact-access="phone"]')) logAnalytics('call_click');
        else if (/\/chat\/\d+/.test(href)) logAnalytics('chat_click');
        else if (/\/video-calls\/\d+/.test(href)) logAnalytics('video_call_click');
    });
}

