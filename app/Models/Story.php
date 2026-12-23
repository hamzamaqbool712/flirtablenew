<?php

namespace App\Models;

use Dom\Element;
use Dom\HTMLDocument;
use Dom\Node;
use Dom\Text;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Story extends Model
{
    protected $table = 'stories';

    protected $guarded = ['id'];

    use HasFactory, \Illuminate\Database\Eloquent\SoftDeletes;

    protected function casts(): array
    {
        return ['published_at' => 'datetime', 'premium' => 'boolean', 'anonymous' => 'boolean', 'gallery_image_ids' => 'array'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function coverImage(): BelongsTo
    {
        return $this->belongsTo(ImageLibraryImage::class, 'cover_image_id');
    }

    public function thumbnailImage(): BelongsTo
    {
        return $this->belongsTo(ImageLibraryImage::class, 'thumbnail_image_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function seo(): HasOne
    {
        return $this->hasOne(StorySeo::class);
    }

    public function getBylineAttribute(): string
    {
        return $this->anonymous ? 'Anonymous' : ($this->alias ?: 'VibeStories');
    }

    public function scopeVisible(Builder $query): void
    {
        $query->where('status', 'published')->where('published_at', '<=', now());
    }

    public function html(): string
    {
        return self::clean($this->body);
    }

    public static function clean(string $html): string
    {
        $dom = HTMLDocument::createFromString('<!doctype html><body>'.$html, LIBXML_NOERROR, 'UTF-8');

        return self::renderNodes($dom->body);
    }

    private static function renderNodes(Node $parent, int $depth = 0): string
    {
        if ($depth > 40) {
            return '';
        }
        $output = '';
        foreach ($parent->childNodes as $node) {
            if ($node instanceof Text) {
                $output .= e($node->textContent);

                continue;
            }
            if (! $node instanceof Element) {
                continue;
            }
            $tag = $node->localName;
            $inner = self::renderNodes($node, $depth + 1);
            if (in_array($tag, ['p', 'strong', 'b', 'em', 'i', 'u', 's', 'ol', 'ul', 'li', 'blockquote', 'h2', 'h3', 'code'])) {
                $output .= "<{$tag}>{$inner}</{$tag}>";
            } elseif ($tag === 'br') {
                $output .= '<br>';
            } elseif ($tag === 'img' && preg_match('~^(?:https?:)?//|^/~', $node->getAttribute('src') ?? '')) {
                $output .= '<img data-story-image="true" src="'.e($node->getAttribute('src')).'" alt="'.e($node->getAttribute('alt') ?? '').'">';
            } elseif ($tag === 'a' && preg_match('~^https?://~i', $node->getAttribute('href') ?? '')) {
                $output .= '<a rel="nofollow noopener noreferrer" href="'.e($node->getAttribute('href')).'">'.$inner.'</a>';
            } elseif (! in_array($tag, ['script', 'style', 'iframe', 'svg', 'math'])) {
                $output .= $inner;
            }
        }

        return $output;
    }
}
