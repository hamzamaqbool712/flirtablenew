<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class PackageFeature extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['enabled' => 'boolean'];
    }

    public function packages(): BelongsToMany
    {
        return $this->belongsToMany(PremiumPackage::class, 'package_feature_assignments')->withPivot(['enabled', 'limit_value'])->withTimestamps();
    }
}
