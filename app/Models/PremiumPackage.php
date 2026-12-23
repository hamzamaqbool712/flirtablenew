<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PremiumPackage extends Model
{
    protected $table = 'premium_packages';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['benefits' => 'array', 'active' => 'boolean', 'popular' => 'boolean'];
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(UserPurchase::class, 'premium_package_id');
    }

    public function features(): BelongsToMany
    {
        return $this->belongsToMany(PackageFeature::class, 'package_feature_assignments')->withPivot(['enabled', 'limit_value'])->withTimestamps();
    }
}
