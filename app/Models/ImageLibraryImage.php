<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ImageLibraryImage extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'responsive_paths' => 'array',
            'tags' => 'array',
            'general' => 'boolean',
            'premium_only' => 'boolean',
            'adult_only' => 'boolean',
            'featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'image_library_image_category');
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function scopeApprovedActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->where('moderation_status', 'approved');
    }
}
