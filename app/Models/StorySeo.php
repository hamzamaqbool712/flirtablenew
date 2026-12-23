<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class StorySeo extends Model
{
    protected $table = 'story_seo';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['sitemap_included' => 'boolean'];
    }

    public function story(): BelongsTo
    {
        return $this->belongsTo(Story::class);
    }

    public static function calculateScore(Story $story, array $attributes = []): int
    {
        $seo = (object) array_merge($story->seo?->toArray() ?? [], $attributes);
        $title = (string) ($seo->seo_title ?? $story->title);
        $description = (string) ($seo->description ?? $story->excerpt);
        $keyword = Str::lower(trim((string) ($seo->keyword ?? '')));
        $slug = Str::lower((string) $story->slug);
        $body = Str::lower(strip_tags((string) $story->body));
        $score = 0;

        $score += Str::length($title) >= 30 && Str::length($title) <= 60 ? 10 : (filled($title) ? 5 : 0);
        $score += Str::length($description) >= 120 && Str::length($description) <= 160 ? 10 : (filled($description) ? 5 : 0);
        $score += filled($keyword) && Str::contains(Str::lower($title), $keyword) ? 8 : 0;
        $score += filled($keyword) && Str::contains($slug, $keyword) ? 7 : 0;
        $score += filled($keyword) && Str::contains(Str::limit($body, 300), $keyword) ? 5 : 0;
        $score += Str::length($body) >= 600 ? 15 : (Str::length($body) >= 300 ? 8 : 0);
        $score += preg_match('/<h[2-3][^>]*>/i', (string) $story->body) ? 8 : 0;
        $score += filled($seo->image_alt ?? null) ? 5 : 0;
        $score += preg_match('/href=["\'][^"\']+["\']/i', (string) $story->body) ? 5 : 0;
        $score += preg_match('~https?://~i', (string) $story->body) ? 5 : 0;
        $score += filled($seo->canonical_url ?? null) ? 5 : 0;
        $score += filled($seo->og_title ?? null) && filled($seo->og_description ?? null) ? 5 : 0;
        $score += ($seo->robots ?? 'index,follow') !== 'noindex' ? 7 : 0;

        return min(100, $score);
    }

    public function missingItems(Story $story): array
    {
        $missing = [];
        if (Str::length((string) $this->seo_title) < 30 || Str::length((string) $this->seo_title) > 60) {
            $missing[] = 'Use an SEO title between 30 and 60 characters.';
        }
        if (Str::length((string) $this->description) < 120) {
            $missing[] = 'Add a meta description of at least 120 characters.';
        }
        if (blank($this->keyword)) {
            $missing[] = 'Add a focus keyword.';
        }
        if (blank($this->canonical_url)) {
            $missing[] = 'Set a canonical URL.';
        }
        if (blank($this->og_title) || blank($this->og_description)) {
            $missing[] = 'Complete Open Graph title and description.';
        }
        if (blank($this->image_alt)) {
            $missing[] = 'Add descriptive cover image alt text.';
        }

        return $missing;
    }
}
