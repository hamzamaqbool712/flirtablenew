<?php

namespace App\Http\Controllers;

use App\Models\PremiumPackage;
use App\Models\PromoCode;
use App\Models\PromoRedemption;
use App\Models\UserPurchase;
use App\Services\Checkout;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PremiumController extends Controller
{
    public function index(): View
    {
        return view('premium', ['title' => 'Premium packages', 'plans' => PremiumPackage::with(['features' => fn ($query) => $query->wherePivot('enabled', true)->where('package_features.enabled', true)->orderBy('sort_order')])->orderBy('cents')->get(), 'current' => UserPurchase::current(auth()->id())]);
    }

    public function purchase(Request $request, PremiumPackage $plan, Checkout $checkout): RedirectResponse
    {
        $request->validate([
            'payment_method' => ['nullable', 'in:card,apple,google'],
            'promo_code' => ['nullable', 'string', 'max:40', 'alpha_dash'],
            'card_number' => ['nullable', 'string', 'max:23'],
            'expiry' => ['nullable', 'regex:/^(0[1-9]|1[0-2])\s*\/\s*\d{2}$/'],
            'cvc' => ['nullable', 'digits_between:3,4'],
            'cardholder' => ['nullable', 'string', 'max:120'],
        ]);
        if ($request->has('payment_method') && $request->input('payment_method') === 'card') {
            $request->validate([
                'card_number' => ['required', 'string', 'max:23'],
                'expiry' => ['required', 'regex:/^(0[1-9]|1[0-2])\s*\/\s*\d{2}$/'],
                'cvc' => ['required', 'digits_between:3,4'],
                'cardholder' => ['required', 'string', 'max:120'],
            ]);
        }
        if ($request->filled('card_number') && ! $this->passesLuhn((string) $request->input('card_number'))) {
            throw ValidationException::withMessages(['card_number' => 'The card number could not be validated.']);
        }
        if ($request->has('payment_method') && $request->input('payment_method') === 'card') {
            $expiry = Carbon::createFromFormat('!m/y', str_replace(' ', '', (string) $request->input('expiry')))->endOfMonth();
            if (! $expiry->isFuture()) {
                throw ValidationException::withMessages(['expiry' => 'This card has expired.']);
            }
            $cardDigits = preg_replace('/\D+/', '', (string) $request->input('card_number')) ?? '';
            $expectedCvcLength = preg_match('/^3[47]/', $cardDigits) ? 4 : 3;
            if (strlen((string) $request->input('cvc')) !== $expectedCvcLength) {
                throw ValidationException::withMessages(['cvc' => 'The CVC is invalid for this card.']);
            }
        }
        $promo = null;
        $totalCents = $plan->cents;
        if ($request->filled('promo_code')) {
            $promo = PromoCode::query()->whereRaw('UPPER(code) = ?', [strtoupper($request->string('promo_code')->toString())])->first();
            abort_unless($promo && $promo->active && (! $promo->starts_at || $promo->starts_at->isPast()) && (! $promo->expires_at || $promo->expires_at->isFuture()), 422, 'That promo code is invalid or expired.');
            abort_unless($promo->max_redemptions === null || $promo->redemptions < $promo->max_redemptions, 422, 'That promo code has reached its redemption limit.');
            abort_unless(! $promo->redemptions()->where('user_id', $request->user()->id)->exists(), 422, 'You have already used this promo code.');
            $discount = $promo->percent_off ? (int) floor($plan->cents * ($promo->percent_off / 100)) : min($plan->cents, (int) ($promo->amount_off_cents ?? 0));
            $totalCents = max(0, $plan->cents - $discount);
        }

        $payment = $checkout->simulate($request->user(), $plan, $totalCents, (string) $request->input('payment_method', 'card'));

        if (! $payment) {
            return redirect()->route('premium')->with('notice', 'Your premium access is already active.');
        }

        if ($promo) {
            PromoRedemption::create(['promo_code_id' => $promo->id, 'user_id' => $request->user()->id, 'payment_id' => $payment->id]);
            $promo->increment('redemptions');
        }

        return redirect()->route('premium')->with('payment_success', [
            'payment_id' => $payment->id,
            'cents' => $payment->cents,
            'reference' => 'VS-'.str_pad((string) $payment->id, 6, '0', STR_PAD_LEFT),
            'plan_name' => $plan->name,
            'days' => $plan->days,
        ]);
    }

    public function promo(Request $request): JsonResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:40', 'alpha_dash'],
            'plan_cents' => ['required', 'integer', 'min:0'],
        ]);
        $promo = PromoCode::query()->whereRaw('UPPER(code) = ?', [strtoupper($data['code'])])->first();

        if (! $promo || ! $promo->active || ($promo->starts_at && $promo->starts_at->isFuture()) || ($promo->expires_at && $promo->expires_at->isPast())) {
            return response()->json(['message' => 'That promo code is invalid or expired.'], 422);
        }
        if ($promo->max_redemptions !== null && $promo->redemptions >= $promo->max_redemptions) {
            return response()->json(['message' => 'That promo code has reached its redemption limit.'], 422);
        }
        if ($promo->redemptions()->where('user_id', $request->user()->id)->exists()) {
            return response()->json(['message' => 'You have already used this promo code.'], 422);
        }

        $discount = $promo->percent_off
            ? (int) floor($data['plan_cents'] * ($promo->percent_off / 100))
            : min($data['plan_cents'], (int) ($promo->amount_off_cents ?? 0));
        $total = max(0, $data['plan_cents'] - $discount);

        return response()->json([
            'code' => strtoupper($promo->code),
            'discount_cents' => $discount,
            'total_cents' => $total,
            'message' => 'Promo code applied.',
        ]);
    }

    private function passesLuhn(string $value): bool
    {
        $digits = preg_replace('/\D+/', '', $value) ?? '';
        if (strlen($digits) < 12) {
            return false;
        }
        $sum = 0;
        $double = false;
        for ($index = strlen($digits) - 1; $index >= 0; $index--) {
            $digit = (int) $digits[$index];
            if ($double) {
                $digit *= 2;
                $digit = $digit > 9 ? $digit - 9 : $digit;
            }
            $sum += $digit;
            $double = ! $double;
        }

        return $sum % 10 === 0;
    }
}
