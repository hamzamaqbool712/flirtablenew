@extends('layout')

@section('content')
@php
    $initial = [
        'step' => $p->current_step,
        'payload' => $p->payload ?? [],
        'profile' => $profile,
        'contacts' => $profile?->contacts ?? [],
        'interests' => $interests,
        'countries' => $countries,
        'contactMethods' => $contactMethods,
        'photos' => $photos->map(fn ($photo): array => ['id' => $photo->id, 'url' => route('profile-photo', $photo), 'primary' => (bool) $photo->is_primary])->values(),
        'photoLimit' => $photoLimit,
    ];
@endphp
<main class="onboarding-page" x-data='profileOnboarding({!! str_replace("'", "&#039;", json_encode($initial)) !!})' x-init="if(completed){localStorage.removeItem('vibestories-onboarding-step')}else{const savedStep=Number(localStorage.getItem('vibestories-onboarding-step')||0);if(savedStep>=1&&savedStep<=6&&savedStep<=step)step=savedStep}$watch('step',value=>localStorage.setItem('vibestories-onboarding-step',value));$watch('completed',value=>{if(value)localStorage.removeItem('vibestories-onboarding-step')})">
    <section class="onboarding-card" x-show="!completed" x-transition>
        <div class="onboarding-progress"><div><b>Profile setup</b><strong x-text="`Step ${step} of 6`"></strong></div><div class="progress-track"><i :style="`width:${step/6*100}%`"></i></div></div>
        <div class="onboarding-body">
            <template x-if="step===1"><div><h1>About you</h1><p>Who are you and who would you like to connect with?</p><h3>I am</h3><div class="choice-grid two"><button type="button" :class="{selected:gender==='man'}" @click="gender='man'">Man</button><button type="button" :class="{selected:gender==='woman'}" @click="gender='woman'">Woman</button></div><h3>Looking for</h3><div class="choice-grid"><template x-for="v in [['men','Men'],['women','Women'],['everyone','Everyone']]" :key="v[0]"><button type="button" :class="{selected:genderPreference===v[0]}" @click="genderPreference=v[0]" x-text="v[1]"></button></template></div></div></template>
            <template x-if="step===2"><div><h1>The basics</h1><p>Your age and where you are.</p><label>Age<input type="number" min="18" max="120" x-model.number="age" placeholder="18 or older"></label><button type="button" class="select-card" :class="{selected:ageConfirmed}" @click="ageConfirmed=!ageConfirmed">18+ &nbsp; I confirm I am an adult</button><label>Country<div class="custom-country"><button type="button" class="country-trigger" @click="countryOpen=!countryOpen" :aria-expanded="countryOpen"><span x-text="countryFlag(country)"></span><span x-text="country||'Select your country'"></span></button><div x-show="countryOpen" x-transition @click.outside="countryOpen=false"><input class="country-search" type="search" x-model="countryQuery" placeholder="Search countries…" @click.stop><div class="country-options"><template x-for="c in filteredCountries()" :key="c[1]"><button type="button" @click="country=c[1];countryQuery='';countryOpen=false"><span x-text="c[0]"></span> <span x-text="c[1]"></span></button></template><p class="country-empty" x-show="filteredCountries().length===0">No countries found.</p></div></div></div></label><label>City or region<input x-model="cityRegion" maxlength="120" placeholder="Optional"></label></div></template>
            <template x-if="step===3"><div><h1>Add your photos</h1><p>Add more than one photo so people can get to know you.</p><div class="photo-picker"><div class="photo-frame"><img :src="primaryPhotoUrl()" x-on:error="$event.target.src=placeholder" alt="Primary profile photo"><label for="profile-photo-input" class="camera-button" aria-label="Add profile photo">📷</label></div></div><div class="onboarding-photo-strip" x-show="photos.length" aria-label="Uploaded profile photos"><template x-for="photo in photos" :key="photo.id"><figure><img :src="photo.url" alt="Uploaded profile photo"><button type="button" @click="removePhoto(photo.id)" :aria-label="`Remove photo ${photo.id}`">×</button><span x-show="photo.primary">Primary</span></figure></template></div><input id="profile-photo-input" class="profile-photo-input" type="file" accept="image/jpeg,image/png,image/webp" multiple @change="uploadPhoto($event)"><label for="profile-photo-input" class="choose-photo">⇧ <span x-text="photos.length?'Add more photos':'Choose photos'"></span></label><div class="photo-progress" x-show="uploading"><i></i></div><small>JPG, PNG or WebP · maximum 4 MB each · up to <span x-text="photoLimit"></span> photos</small><button type="button" class="text-action" x-show="photos.length" @click="removeAllPhotos">Remove all photos</button></div></template>
            <template x-if="step===4"><div><h1>Where can people contact you?</h1><p>Choose the apps and links where people can reach you.</p><div class="method-grid"><template x-for="m in methods" :key="m.key"><button type="button" :class="{selected:methodSelected(m.key)}" @click="toggleMethod(m.key)"><span x-text="m.icon"></span> <span x-text="m.label"></span></button></template></div><template x-for="m in selectedMethods" :key="m"><div class="contact-field"><label><span x-text="methodMeta(m).icon"></span> <span x-text="methodMeta(m).label"></span><button type="button" class="remove-method" @click="toggleMethod(m)">Remove</button></label><input :type="m==='phone'||m==='whatsapp'?'tel':'text'" :placeholder="methodMeta(m).placeholder" :value="contacts[m]?.value||''" @input="setContact(m,$event.target.value)"><div class="visibility-row"><span x-text="`Show ${methodMeta(m).label} on my profile`"></span><button type="button" class="switch" :class="{on:contacts[m]?.visible}" @click="toggleVisibility(m)"><i></i></button></div></div></template><div class="privacy-note">🔒 Your contact details stay hidden until you choose to share them.</div></div></template>
            <template x-if="step===5"><div><h1>Pick 3 interests</h1><p>They help the right people find you.</p><div class="interest-grid"><template x-for="i in allInterests" :key="i.id"><button type="button" :class="{selected:interests.includes(i.id)}" @click="toggleInterest(i.id)" x-text="i.name"></button></template></div><strong x-text="`${interests.length} of 3 selected`"></strong></div></template>
            <template x-if="step===6"><div><h1>Almost done</h1><p>Choose your username and tell people a little about yourself.</p><label>Username<input x-model="username" @input.debounce.400ms="checkUsername" maxlength="30" placeholder="your-name"></label><label>Bio<textarea x-model="bio" maxlength="500" rows="4" placeholder="Tell people a little about yourself"></textarea><small x-text="`${bio.length}/500`"></small></label><div class="settings-rows"><div><span>Available to connect</span><button type="button" class="switch" :class="{on:available}" @click="available=!available"><i></i></button></div><div><span>Show me in Discover</span><button type="button" class="switch" :class="{on:showDiscover}" @click="showDiscover=!showDiscover"><i></i></button></div></div><label class="agreement"><input type="checkbox" x-model="terms"><span>I agree to the Terms of Service, Privacy Policy and Community Guidelines.</span></label></div></template>
            <p class="form-error" x-show="error" x-text="error"></p>
        </div>
        <div class="onboarding-actions"><button type="button" class="secondary" @click="back" x-show="step>1">Back</button><button type="button" class="primary" @click="continueStep" :disabled="loading" x-text="loading?'Saving…':(step===6?'Create my profile':'Continue')"></button></div>
    </section>
    <section class="onboarding-card completion-card" x-show="completed" x-transition><div class="completion-icon">✓</div><h1>Your profile is ready</h1><p>Your profile has been saved and is ready to discover.</p><div class="onboarding-actions"><a class="secondary" href="{{ route('profile') }}">Preview profile</a><button type="button" class="secondary" @click="completed=false">Edit profile</button><a class="primary" href="{{ route('discover') }}">Discover people</a></div></section>
</main>
@endsection

@push('scripts')
<script>
function profileOnboarding(source) {
    const contacts = {};
    (source.contacts || []).forEach(contact => { contacts[contact.method] = {value: contact.value || '', visible: Boolean(contact.visible)}; });
    const payload = source.payload || {};
    const storedPhoto = source.profile?.photo_path || '';
    const legacyPhotoUrl = storedPhoto.startsWith('http') || storedPhoto.startsWith('/') ? storedPhoto : (storedPhoto ? `/storage/${storedPhoto}` : '');
    const csrf = () => document.querySelector('meta[name="csrf-token"]')?.content || '';
    const parseResponse = async response => { const text = await response.text(); try { return text ? JSON.parse(text) : {}; } catch { return {message: 'The server returned an unexpected response.'}; } };

    return {
        step: source.step || 1, allInterests: source.interests || [], countries: source.countries || [], methods: source.contactMethods || [], photos: source.photos || [], photoLimit: source.photoLimit || 1, legacyPhotoUrl, placeholder: '/photos/portrait.webp',
        gender: payload.gender || source.profile?.gender || '', genderPreference: payload.gender_preference || source.profile?.gender_preference || '', age: payload.age || source.profile?.age || 18, ageConfirmed: Boolean(payload.age_confirmed || source.profile?.age_confirmed), country: payload.country || source.profile?.country || '', countryQuery: '', cityRegion: payload.city_region || source.profile?.city_region || '', countryOpen: false,
        selectedMethods: Object.keys(contacts), contacts, interests: (source.profile?.interests || []).map(interest => interest.id), username: source.profile?.username || '', bio: source.profile?.bio || '', available: source.profile?.available_to_connect ?? true, showDiscover: source.profile?.show_in_discover ?? true, terms: false, uploading: false, loading: false, error: '', completed: Boolean(source.profile?.completed),
        filteredCountries() { const query = this.countryQuery.trim().toLowerCase(); return query ? this.countries.filter(country => country[1].toLowerCase().includes(query)) : this.countries; },
        countryFlag(value) { return this.countries.find(country => country[1] === value)?.[0] || '🌍'; },
        primaryPhotoUrl() { return this.photos.find(photo => photo.primary)?.url || this.photos[0]?.url || this.legacyPhotoUrl || '/photos/portrait.webp'; },
        methodMeta(key) { return this.methods.find(method => method.key === key) || {label: key, icon: '•', placeholder: ''}; },
        methodSelected(key) { return this.selectedMethods.includes(key); },
        toggleMethod(key) { this.selectedMethods = this.methodSelected(key) ? this.selectedMethods.filter(item => item !== key) : [...this.selectedMethods, key]; if (!this.contacts[key]) this.contacts[key] = {value: '', visible: false}; },
        setContact(key, value) { if (!this.contacts[key]) this.contacts[key] = {value: '', visible: false}; this.contacts[key].value = value; },
        toggleVisibility(key) { this.contacts[key].visible = !this.contacts[key].visible; },
        toggleInterest(id) { if (this.interests.includes(id)) this.interests = this.interests.filter(item => item !== id); else if (this.interests.length < 3) this.interests.push(id); },
        data() { return {gender: this.gender, gender_preference: this.genderPreference, age: this.age, age_confirmed: this.ageConfirmed, country: this.country, city_region: this.cityRegion, contact_methods: this.selectedMethods.map(method => ({method, value: this.contacts[method]?.value || '', visible: Boolean(this.contacts[method]?.visible)})), interests: this.interests, username: this.username, bio: this.bio, available_to_connect: this.available, show_in_discover: this.showDiscover, terms: this.terms}; },
        async uploadPhoto(event) {
            const files = Array.from(event.target.files || []);
            if (!files.length) return;
            if (this.photos.length + files.length > this.photoLimit) { this.error = `You can add up to ${this.photoLimit} profile photo${this.photoLimit === 1 ? '' : 's'}.`; event.target.value = ''; return; }
            this.error = ''; this.uploading = true;
            try {
                for (const file of files) {
                    const extension = file.name.split('.').pop()?.toLowerCase() || '';
                    if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type) && !['jpg', 'jpeg', 'png', 'webp'].includes(extension)) { this.error = 'Choose JPG, PNG, or WebP images.'; break; }
                    if (file.size > 4194304) { this.error = 'Each photo must be 4 MB or smaller.'; break; }
                    const formData = new FormData(); formData.append('photo', file);
                    const response = await fetch('/complete-profile/photo', {method: 'POST', headers: {'X-CSRF-TOKEN': csrf(), 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json'}, body: formData});
                    const data = await parseResponse(response);
                    if (!response.ok || !data.photo) { this.error = Object.values(data.errors || {}).flat()[0] || data.message || `Upload failed (${response.status}).`; break; }
                    this.photos.push(data.photo);
                }
            } catch { this.error = 'Upload failed. Please check your connection and try again.'; } finally { this.uploading = false; event.target.value = ''; }
        },
        async removePhoto(id) { this.error = ''; try { const response = await fetch(`/complete-profile/photo/${id}`, {method: 'DELETE', headers: {'X-CSRF-TOKEN': csrf(), 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json'}}); const data = await parseResponse(response); if (!response.ok) throw new Error(); this.photos = this.photos.filter(photo => photo.id !== id); if (data.primary) this.photos = this.photos.map(photo => ({...photo, primary: photo.id === data.primary.id})); } catch { this.error = 'Could not remove that photo.'; } },
        async removeAllPhotos() { if (!window.confirm('Remove all profile photos?')) return; try { const response = await fetch('/complete-profile/photo', {method: 'DELETE', headers: {'X-CSRF-TOKEN': csrf(), 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json'}}); if (response.ok) { this.photos = []; this.legacyPhotoUrl = ''; } else throw new Error(); } catch { this.error = 'Could not remove the photos.'; } },
        async checkUsername() { if (this.username.length < 3) return; const data = await (await fetch(`/complete-profile/username?username=${encodeURIComponent(this.username)}`, {headers: {Accept: 'application/json'}})).json(); this.usernameStatus = data.available ? 'Available' : 'Already taken'; },
        async save() { this.loading = true; this.error = ''; try { const response = await fetch(`/complete-profile/step/${this.step}`, {method: 'POST', headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf(), 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json'}, body: JSON.stringify(this.data())}); const data = await parseResponse(response); this.loading = false; if (!response.ok) { this.error = Object.values(data.errors || {}).flat()[0] || data.message || 'Please complete this step.'; return false; } return true; } catch { this.loading = false; this.error = 'Could not save this step. Please try again.'; return false; } },
        async continueStep() { if (this.step === 5 && this.interests.length !== 3) { this.error = 'Choose exactly three interests.'; return; } if (this.step === 6 && !this.terms) { this.error = 'Please accept the agreements.'; return; } if (await this.save()) { if (this.step === 6) { const response = await fetch('/complete-profile/complete', {method: 'POST', headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf(), 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json'}, body: JSON.stringify(this.data())}); if (response.ok) { const data = await parseResponse(response); window.location.href = data.redirect || '/discover'; } else { const data = await parseResponse(response); this.error = data.message || 'Could not create your profile.'; } } else this.step++; } },
        back() { if (this.step > 1) this.step--; },
    };
}
</script>
@endpush
