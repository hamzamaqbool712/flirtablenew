<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\ImageLibraryImage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StoryImageController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'q' => ['nullable', 'string', 'max:120'],
            'type' => ['nullable', 'in:cover,gallery,thumbnail,banner'],
        ]);
        $categoryId = $request->integer('category_id');
        $search = trim($request->string('q')->toString());
        $images = ImageLibraryImage::query()
            ->approvedActive()
            ->with('categories:id')
            ->when($categoryId, fn ($query) => $query->where(fn ($nested) => $nested
                ->where('general', true)
                ->orWhereHas('categories', fn ($categories) => $categories->whereKey($categoryId))))
            ->when($search, fn ($query) => $query->where(function ($nested) use ($search): void {
                $nested->where('title', 'like', "%{$search}%")
                    ->orWhere('alt_text', 'like', "%{$search}%");
            }))
            ->when($request->filled('type'), fn ($query) => $query->where('image_type', $request->string('type')->toString()))
            ->when(! auth()->user()?->is_admin, fn ($query) => $query->where('premium_only', false)->where('adult_only', false))
            ->orderByDesc('featured')
            ->orderBy('display_order')
            ->get(['id', 'title', 'alt_text', 'path', 'thumbnail_path', 'image_type', 'premium_only', 'adult_only', 'featured'])
            ->map(fn (ImageLibraryImage $image): array => [
                'id' => $image->id,
                'title' => $image->title,
                'alt' => $image->alt_text ?: $image->title,
                'url' => asset($image->thumbnail_path ?: $image->path),
                'full_url' => asset($image->path),
                'category_ids' => $image->categories->pluck('id')->values(),
                'image_type' => $image->image_type,
                'featured' => $image->featured,
            ]);

        return response()->json([
            'images' => $images,
            'categories' => Category::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }
}
