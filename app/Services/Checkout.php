<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\PremiumPackage;
use App\Models\User;
use App\Models\UserPurchase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Checkout
{
    public function simulate(User $user, PremiumPackage $plan, ?int $amountCents = null, string $paymentMethod = 'card'): ?Payment
    {
        abort_unless(app()->environment(['local', 'testing']), 404);

        return DB::transaction(function () use ($user, $plan, $amountCents, $paymentMethod): ?Payment {
            User::lockForUpdate()->findOrFail($user->id);
            $current = UserPurchase::current($user->id);
            if ($current && $current->premium_package_id === $plan->id) {
                return null;
            }
            $total = $amountCents ?? $plan->cents;
            $payment = Payment::create([
                'user_id' => $user->id,
                'premium_package_id' => $plan->id,
                'reference' => 'mock-'.Str::uuid(),
                'provider_reference' => 'local-'.Str::uuid(),
                'invoice_reference' => 'INV-'.strtoupper(Str::random(10)),
                'payment_method' => $paymentMethod,
                'currency' => 'USD',
                'cents' => $total,
                'status' => 'pending',
            ]);
            $this->settle($payment->reference, $total);

            return $payment->fresh();
        });
    }

    /** Call only after provider signature, currency and paid status are verified. */
    public function settle(string $reference, int $paidCents): void
    {
        DB::transaction(function () use ($reference, $paidCents): void {
            $payment = Payment::whereReference($reference)->lockForUpdate()->firstOrFail();
            abort_unless($payment->cents === $paidCents, 409);
            if ($payment->status === 'paid') {
                return;
            }
            abort_unless($payment->status === 'pending', 409);
            $plan = PremiumPackage::findOrFail($payment->premium_package_id);
            UserPurchase::create(['user_id' => $payment->user_id, 'payment_id' => $payment->id, 'premium_package_id' => $plan->id, 'expires_at' => $plan->days ? now()->addDays($plan->days) : null]);
            $payment->update(['status' => 'paid']);
        });
    }
}
