<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserPurchase extends Model
{
    protected $table = 'user_purchases';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['expires_at' => 'datetime'];
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(PremiumPackage::class, 'premium_package_id');
    }

    public static function current(?int $user): ?self
    {
        return $user ? self::where('user_id', $user)->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))->latest('id')->first() : null;
    }
}
