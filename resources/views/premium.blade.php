@extends('layout')
@section('content')
@php($paymentSuccess = session('payment_success'))
<div class="premium-page" data-premium-root>
    <div class="intro center">
        <strong class="eyebrow">VibeStories Premium</strong>
        <h1>More stories to fall into</h1>
        <p>Enjoy every premium story with a single payment. No automatic renewals.</p>
    </div>
    <div class="grid3 plans">
        @foreach($plans as $plan)
            <article class="box stack premium-plan {{ $loop->iteration===2?'blush':'' }}">
                <i data-lucide="crown" aria-hidden="true"></i>
                <h2>{{ $plan->name }}</h2>
                <h1>${{ number_format($plan->cents/100,2) }}</h1>
                <p>{{ $plan->days ? $plan->days.' days' : 'Lifetime' }} of unlimited premium reading.</p>
                @if($plan->features->isNotEmpty())<ul class="premium-feature-list">@foreach($plan->features as $feature)<li><i data-lucide="{{ $feature->icon ?: 'check' }}"></i><span>{{ $feature->title }}@if($feature->pivot->limit_value) <small>({{ $feature->pivot->limit_value }})</small>@endif</span></li>@endforeach</ul>@endif
                @if($current && $current->premium_package_id === $plan->id)
                    <b>Current plan</b>
                @elseif(!auth()->check())
                    <a class="btn" href="/login">Log in to choose</a>
                @elseif(app()->isLocal())
                    <button class="btn" type="button" data-payment-open data-plan-id="{{ $plan->id }}" data-plan-name="{{ $plan->name }}" data-plan-cents="{{ $plan->cents }}" data-plan-days="{{ $plan->days ?? '' }}">Purchase package</button>
                @else
                    <p>Checkout is currently unavailable.</p>
                @endif
            </article>
        @endforeach
    </div>
    <p class="center my-8">Secure checkout • Access starts after payment confirmation. @if(app()->isLocal())Demo payments only. No real charges.@endif</p>
</div>

@if(auth()->check() && app()->isLocal())
<dialog id="payment-modal" class="payment-modal" aria-labelledby="payment-title" hidden>
    <form method="post" action="{{ $plans->first()?->id ? url('/premium/'.$plans->first()->id) : '#' }}" class="payment-dialog-form" data-payment-form novalidate>
        @csrf
        <input type="hidden" name="payment_method" value="card" data-payment-method-input>
        <button type="button" class="payment-close" data-payment-close aria-label="Close payment">×</button>
        <h2 id="payment-title">Complete your payment</h2>
        <div class="payment-plan-summary"><span class="payment-crown"><i data-lucide="crown" aria-hidden="true"></i></span><span><strong data-payment-plan-name>VibeStories Premium</strong><small>Cancel anytime</small></span><b><span data-payment-price>$9.99</span> <small data-payment-interval>/ month</small></b></div>
        <label class="payment-field full">Card number<div class="payment-input-wrap"><input name="card_number" inputmode="numeric" autocomplete="cc-number" placeholder="1234 5678 9012 3456" maxlength="23" required><span class="card-brand" data-card-brand aria-live="polite">Visa · Mastercard · AmEx</span></div><div class="payment-card-brands" aria-label="Accepted card brands"><span class="visa">VISA</span><span class="mastercard">MASTERCARD</span><span class="amex">AMERICAN EXPRESS</span><span class="discover">DISCOVER</span><span class="jcb">JCB</span><span class="unionpay">UNIONPAY</span></div><small class="payment-error" data-payment-error="card_number"></small></label>
        <div class="payment-field-grid"><label class="payment-field">Expiry date<input name="expiry" inputmode="numeric" autocomplete="cc-exp" placeholder="MM / YY" maxlength="7" required><small class="payment-error" data-payment-error="expiry"></small></label><label class="payment-field">CVC<input name="cvc" inputmode="numeric" autocomplete="cc-csc" placeholder="CVC" maxlength="4" required><small class="payment-error" data-payment-error="cvc"></small></label></div>
        <label class="payment-field full">Cardholder name<input name="cardholder" autocomplete="cc-name" placeholder="Name on card" required><small class="payment-error" data-payment-error="cardholder"></small></label>
<label class="payment-field full payment-country-field">Country<div class="modern-select payment-country-select" data-payment-country-select><input type="hidden" name="country" value="United States" data-payment-country-value><button type="button" data-payment-country-trigger aria-haspopup="listbox" aria-expanded="false">{{ \App\Support\CountryFlags::emoji('United States') }} United States <i data-lucide="chevron-down" aria-hidden="true"></i></button><div class="modern-options" role="listbox" aria-label="Country">@foreach(config('countries') as $country)<button type="button" role="option" data-country-value="{{ $country }}" @class(['selected' => $country === 'United States'])>{{ \App\Support\CountryFlags::emoji($country) }} {{ $country }}</button>@endforeach</div></div></label>
        <div class="promo-row"><input type="text" name="promo_code" placeholder="Promo code" data-promo-input aria-describedby="promo-status"><button type="button" data-promo-apply>Apply</button></div><p class="promo-status" id="promo-status" data-promo-status aria-live="polite"></p>
        <p class="payment-trust"><i data-lucide="lock-keyhole" aria-hidden="true"></i> Secure checkout with <b class="stripe-word">Stripe</b> · SSL encrypted</p>
        <button type="submit" class="payment-submit" data-payment-submit>Pay <span data-payment-price>$9.99</span> securely</button>
    </form>
</dialog>
@endif

@if($paymentSuccess)
<dialog id="payment-success" class="payment-modal success-modal" data-success-dialog aria-labelledby="success-title">
    <div class="success-dialog-content"><button type="button" class="payment-close" data-success-close aria-label="Close confirmation">×</button><div class="success-mark" aria-hidden="true">✓</div><h2 id="success-title">Payment successful!</h2><p>Welcome to VibeStories Premium</p><div class="success-plan-summary"><span class="payment-crown"><i data-lucide="crown" aria-hidden="true"></i></span><span><strong>{{ $paymentSuccess['plan_name'] ?? 'VibeStories Premium' }}</strong><b>${{ number_format((int) ($paymentSuccess['cents'] ?? 0) / 100, 2) }} <small>{{ !empty($paymentSuccess['days']) ? '/ '.$paymentSuccess['days'].' days' : '/ lifetime' }}</small></b><small>Access starts now</small></span></div><div class="receipt-row"><i data-lucide="mail" aria-hidden="true"></i><span>Receipt sent to your email</span><span><small>Transaction ID</small><b>{{ $paymentSuccess['reference'] ?? '—' }}</b></span></div><div class="success-actions"><a class="btn" href="/stories">Start exploring</a><a class="outlineBtn" href="/settings#subscription">View membership</a></div><p class="payment-secure"><i data-lucide="lock-keyhole" aria-hidden="true"></i> Payment securely processed by <b>Stripe</b></p></div>
</dialog>
@endif
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('payment-modal');
    const form = document.querySelector('[data-payment-form]');
    if (modal?.open) modal.close();
    modal?.setAttribute('hidden', '');
    document.body.classList.remove('payment-modal-open');
    const money = cents => `$${(Number(cents || 0) / 100).toFixed(2)}`;
    const priceNodes = modal ? modal.querySelectorAll('[data-payment-price]') : [];
    const countrySelect = document.querySelector('[data-payment-country-select]');
    const countryValue = countrySelect?.querySelector('[data-payment-country-value]');
    const countryTrigger = countrySelect?.querySelector('[data-payment-country-trigger]');
    const countryOptions = countrySelect?.querySelectorAll('[data-country-value]') || [];
    let planCents = 0;
    let appliedPromo = null;
    const togglePageLock = locked => document.body.classList.toggle('payment-modal-open', locked);
    const digits = value => value.replace(/\D/g, '');
    const setCountry = value => {
        if (!countryValue || !countryTrigger || !countrySelect) return;
        countryValue.value = value;
        countryTrigger.firstChild.textContent = `${value} `;
        countryOptions.forEach(option => option.classList.toggle('selected', option.dataset.countryValue === value));
        countrySelect.classList.remove('is-open');
        countryTrigger.setAttribute('aria-expanded', 'false');
    };
    countryTrigger?.addEventListener('click', event => {
        event.stopPropagation();
        countrySelect.classList.toggle('is-open');
        countryTrigger.setAttribute('aria-expanded', String(countrySelect.classList.contains('is-open')));
    });
    countryOptions.forEach(option => option.addEventListener('click', () => setCountry(option.dataset.countryValue)));
    document.addEventListener('click', event => {
        if (!event.target.closest('[data-payment-country-select]')) {
            countrySelect?.classList.remove('is-open');
            countryTrigger?.setAttribute('aria-expanded', 'false');
        }
    });
    const brandFor = value => {
        const number = digits(value);
        if (/^3[47]/.test(number)) return 'American Express';
        if (/^(5[1-5]|2[2-7])/.test(number)) return 'Mastercard';
        if (/^4/.test(number)) return 'Visa';
        if (/^(6011|65|64[4-9])/.test(number)) return 'Discover';
        if (/^62/.test(number)) return 'UnionPay';
        if (/^(35|2131|1800)/.test(number)) return 'JCB';
        return number.length > 0 ? 'Card' : '';
    };
    const formatCard = value => {
        const number = digits(value).slice(0, 19);
        return brandFor(number) === 'American Express'
            ? [number.slice(0, 4), number.slice(4, 10), number.slice(10, 15)].filter(Boolean).join(' ')
            : number.match(/.{1,4}/g)?.join(' ') || '';
    };
    const validLuhn = value => {
        const number = digits(value);
        if (number.length < 12) return false;
        let sum = 0;
        let doubleDigit = false;
        for (let index = number.length - 1; index >= 0; index -= 1) {
            let digit = Number(number[index]);
            if (doubleDigit && (digit *= 2) > 9) digit -= 9;
            sum += digit;
            doubleDigit = !doubleDigit;
        }
        return sum % 10 === 0;
    };
    const fieldError = (name, message = '') => {
        const field = form?.elements[name];
        const error = modal?.querySelector(`[data-payment-error="${name}"]`);
        field?.classList.toggle('is-invalid', Boolean(message));
        if (error) error.textContent = message;
        return !message;
    };
    const validateCard = () => {
        const input = form?.elements.card_number;
        const number = digits(input?.value || '');
        const brand = brandFor(number);
        const lengths = brand === 'American Express' ? [15] : brand === 'Visa' ? [13, 16, 19] : [16, 19];
        if (!lengths.includes(number.length) || !validLuhn(number)) return fieldError('card_number', `Enter a valid ${brand || 'card'} number.`);
        return fieldError('card_number');
    };
    const validateExpiry = () => {
        const input = form?.elements.expiry;
        const match = (input?.value || '').match(/^(0[1-9]|1[0-2])\s*\/\s*(\d{2})$/);
        if (!match) return fieldError('expiry', 'Use MM / YY.');
        const expiry = new Date(2000 + Number(match[2]), Number(match[1]), 0, 23, 59, 59);
        return expiry >= new Date() ? fieldError('expiry') : fieldError('expiry', 'This card has expired.');
    };
    const validateCvc = () => {
        const brand = brandFor(form?.elements.card_number?.value || '');
        const value = digits(form?.elements.cvc?.value || '');
        const valid = brand === 'American Express' ? /^\d{4}$/.test(value) : /^\d{3}$/.test(value);
        return valid ? fieldError('cvc') : fieldError('cvc', `Enter a ${brand === 'American Express' ? '4' : '3'}-digit CVC.`);
    };
    const updateBrand = () => {
        const input = form?.elements.card_number;
        const brand = brandFor(input?.value || '');
        const node = modal?.querySelector('[data-card-brand]');
        if (node) {
            node.textContent = brand;
            node.className = `card-brand ${brand.toLowerCase().replaceAll(' ', '-')}`;
        }
        input?.setAttribute('maxlength', brand === 'American Express' ? '17' : '23');
        if (form?.elements.cvc?.value) validateCvc();
    };
    form?.elements.card_number?.addEventListener('input', event => {
        event.target.value = formatCard(event.target.value);
        updateBrand();
        if (digits(event.target.value).length >= 12) validateCard();
    });
    form?.elements.expiry?.addEventListener('input', event => {
        const value = digits(event.target.value).slice(0, 4);
        event.target.value = value.length > 2 ? `${value.slice(0, 2)} / ${value.slice(2)}` : value;
        if (value.length === 4) validateExpiry();
    });
    form?.elements.cvc?.addEventListener('input', event => {
        event.target.value = digits(event.target.value).slice(0, brandFor(form.elements.card_number.value) === 'American Express' ? 4 : 3);
        if (event.target.value.length >= 3) validateCvc();
    });
    document.querySelectorAll('[data-payment-open]').forEach(button => button.addEventListener('click', () => {
        if (!modal || !form) return;
        modal.removeAttribute('hidden');
        form.action = `/premium/${button.dataset.planId}`;
        planCents = Number(button.dataset.planCents || 0);
        appliedPromo = null;
        form.reset();
        setCountry(countryValue?.defaultValue || 'United States');
        modal.querySelector('[data-promo-status]').textContent = '';
        modal.querySelector('[data-card-brand]').textContent = 'Visa · Mastercard · AmEx';
        priceNodes.forEach(node => node.textContent = money(planCents));
        modal.querySelector('[data-payment-plan-name]').textContent = button.dataset.planName;
        modal.querySelector('[data-payment-interval]').textContent = button.dataset.planDays ? `/ ${button.dataset.planDays} days` : '/ lifetime';
        modal.showModal();
        togglePageLock(true);
    }));
    const clickedOutside = (dialog, event) => {
        const bounds = dialog.getBoundingClientRect();
        return event.clientX < bounds.left || event.clientX > bounds.right || event.clientY < bounds.top || event.clientY > bounds.bottom;
    };
    const closePaymentModal = () => {
        if (modal?.open) modal.close();
        modal?.setAttribute('hidden', '');
        togglePageLock(false);
    };
    window.addEventListener('pageshow', () => closePaymentModal());
    modal?.querySelector('[data-payment-close]')?.addEventListener('click', closePaymentModal);
    modal?.addEventListener('click', event => { if (event.target === modal && clickedOutside(modal, event)) closePaymentModal(); });
    modal?.addEventListener('cancel', closePaymentModal);
    modal?.addEventListener('close', () => { modal.setAttribute('hidden', ''); togglePageLock(false); });
    modal?.querySelectorAll('[data-payment-method]').forEach(button => button.addEventListener('click', () => {
        modal.querySelectorAll('[data-payment-method]').forEach(item => item.classList.toggle('selected', item === button));
        modal.querySelector('[data-payment-method-input]').value = button.dataset.paymentMethod;
    }));
    modal?.querySelector('[data-promo-apply]')?.addEventListener('click', async event => {
        const input = modal.querySelector('[data-promo-input]');
        const status = modal.querySelector('[data-promo-status]');
        const code = input?.value.trim();
        if (!code) { status.textContent = 'Enter a promo code first.'; status.className = 'promo-status error'; return; }
        event.currentTarget.disabled = true;
        event.currentTarget.textContent = 'Checking…';
        try {
            const response = await fetch('/premium/promo', {method: 'POST', headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '', Accept: 'application/json'}, body: JSON.stringify({code, plan_cents: planCents})});
            const data = await response.json();
            if (!response.ok) throw new Error(data.message || 'That promo code could not be applied.');
            appliedPromo = data.code;
            priceNodes.forEach(node => node.textContent = money(data.total_cents));
            status.textContent = `${data.message} You save ${money(data.discount_cents)}.`;
            status.className = 'promo-status success';
        } catch (error) {
            appliedPromo = null;
            priceNodes.forEach(node => node.textContent = money(planCents));
            status.textContent = error.message;
            status.className = 'promo-status error';
        } finally { event.currentTarget.disabled = false; event.currentTarget.textContent = appliedPromo ? 'Applied' : 'Apply'; }
    });
    form?.addEventListener('submit', event => {
        form.elements.promo_code.value = appliedPromo || '';
        const valid = validateCard() && validateExpiry() && validateCvc() && fieldError('cardholder', form.elements.cardholder.value.trim() ? '' : 'Enter the cardholder name.');
        if (!valid) { event.preventDefault(); return; }
        const button = form.querySelector('[data-payment-submit]');
        ['card_number', 'expiry', 'cvc', 'cardholder'].forEach(name => { form.elements[name].disabled = true; });
        if (button) { button.disabled = true; button.setAttribute('aria-busy', 'true'); button.innerHTML = 'Processing…'; }
    });
    const successDialog = document.getElementById('payment-success');
    const closeSuccess = () => { if (successDialog?.open) successDialog.close(); togglePageLock(false); };
    successDialog?.querySelector('[data-success-close]')?.addEventListener('click', closeSuccess);
    successDialog?.addEventListener('click', event => { if (event.target === successDialog && clickedOutside(successDialog, event)) closeSuccess(); });
    successDialog?.addEventListener('cancel', closeSuccess);
    successDialog?.addEventListener('close', () => togglePageLock(false));
    if (successDialog) { successDialog.showModal(); togglePageLock(true); }
});
</script>
@endpush
