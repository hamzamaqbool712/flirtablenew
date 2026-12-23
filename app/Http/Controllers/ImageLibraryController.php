<?php

namespace App\Http\Controllers;

use App\Models\ImageLibraryImage;
use App\Models\SiteSetting;
use App\Models\Story;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class ImageLibraryController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $status = (string) $request->query('status', 'all');
        abort_unless(in_array($status, ['all', 'active', 'inactive', 'pending', 'rejected'], true), 422);
        $images = ImageLibraryImage::query()
            ->when($search, fn ($query) => $query->where(fn ($nested) => $nested->where('title', 'like', "%{$search}%")->orWhere('tags', 'like', "%{$search}%")))
            ->when($status === 'active', fn ($query) => $query->where('is_active', true)->where('moderation_status', 'approved'))
            ->when($status === 'inactive', fn ($query) => $query->where('is_active', false))
            ->when(in_array($status, ['pending', 'rejected'], true), fn ($query) => $query->where('moderation_status', $status))
            ->orderBy('display_order')->latest('id')->paginate(18)->withQueryString();

        [$maxFileSizeMb, $maxBatchCount] = $this->uploadSettings();

        return view('admin.image-library', [
            'section' => 'image-library',
            'meta' => ['Image Library', 'Manage approved story covers and gallery images.'],
            'images' => $images,
            'search' => $search,
            'status' => $status,
            'maxFileSizeMb' => $maxFileSizeMb,
            'maxBatchCount' => $maxBatchCount,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        [$maxFileSizeMb] = $this->uploadSettings();
        $data = $request->validate([
            'image' => $this->imageRules($maxFileSizeMb, true),
            'title' => ['required', 'string', 'max:180'],
            'alt_text' => ['nullable', 'string', 'max:255'],
            'display_order' => ['nullable', 'integer', 'min:0', 'max:999999'],
        ]);
        $file = $request->file('image');
        $contentHash = hash_file('sha256', $file->getRealPath());
        $this->ensureImageIsNotDuplicate($contentHash);
        $storedPath = null;

        try {
            DB::transaction(function () use ($data, $file, $request, $contentHash, &$storedPath): void {
                $storedPath = $file->store('image-library', 'public');
                [$width, $height] = getimagesize($file->getRealPath()) ?: [null, null];
                $image = ImageLibraryImage::create([
                    'uploaded_by' => $request->user()->id,
                    'title' => $data['title'],
                    'alt_text' => $data['alt_text'] ?? $data['title'],
                    'path' => 'storage/'.$storedPath,
                    'thumbnail_path' => 'storage/'.$storedPath,
                    'tags' => [],
                    'image_type' => 'gallery',
                    'moderation_status' => 'approved',
                    'is_active' => $request->boolean('is_active', true),
                    'premium_only' => $request->boolean('premium_only'),
                    'adult_only' => $request->boolean('adult_only'),
                    'featured' => $request->boolean('featured'),
                    'general' => $request->boolean('general', true),
                    'display_order' => $data['display_order'] ?? 0,
                    'width' => $width,
                    'height' => $height,
                    'file_size' => $file->getSize(),
                    'content_hash' => $contentHash,
                ]);
            });
        } catch (Throwable $exception) {
            if ($storedPath) {
                Storage::disk('public')->delete($storedPath);
            }

            throw $exception;
        }

        return back()->with('notice', 'Image added to the library.');
    }

    public function bulkStore(Request $request): JsonResponse
    {
        [$maxFileSizeMb, $maxBatchCount] = $this->uploadSettings();
        $files = $request->file('images', []);

        if (! is_array($files) || count($files) === 0) {
            return response()->json(['message' => 'Choose at least one image to upload.'], 422);
        }

        if (count($files) > $maxBatchCount) {
            return response()->json(['message' => "You can upload up to {$maxBatchCount} images per batch."], 422);
        }

        $uploaded = [];
        $failed = [];
        $seenHashes = [];
        $existingHashes = $this->existingImageHashes();

        foreach ($files as $file) {
            $name = $file->getClientOriginalName();
            $validator = Validator::make(['image' => $file], [
                'image' => $this->imageRules($maxFileSizeMb),
            ]);
            if ($validator->fails()) {
                $failed[] = ['name' => $name, 'message' => $validator->errors()->first('image')];

                continue;
            }
            $hash = hash_file('sha256', $file->getRealPath());
            if (isset($seenHashes[$hash])) {
                $failed[] = ['name' => $name, 'message' => 'Duplicate file in this batch.'];

                continue;
            }
            $seenHashes[$hash] = true;
            if (isset($existingHashes[$hash])) {
                $failed[] = ['name' => $name, 'message' => 'This image already exists in the library.'];

                continue;
            }

            $storedPath = null;
            try {
                $record = DB::transaction(function () use ($file, $request, $hash, &$storedPath): ImageLibraryImage {
                    $storedPath = $file->store('image-library', 'public');
                    [$width, $height] = getimagesize($file->getRealPath()) ?: [null, null];
                    $title = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                    $image = ImageLibraryImage::create([
                        'uploaded_by' => $request->user()->id,
                        'title' => mb_substr($title ?: 'Library image', 0, 180),
                        'alt_text' => mb_substr($title ?: 'Library image', 0, 255),
                        'path' => 'storage/'.$storedPath,
                        'thumbnail_path' => 'storage/'.$storedPath,
                        'tags' => [],
                        'image_type' => 'gallery',
                        'moderation_status' => 'approved',
                        'is_active' => true,
                        'general' => true,
                        'premium_only' => false,
                        'adult_only' => false,
                        'featured' => false,
                        'display_order' => 0,
                        'width' => $width,
                        'height' => $height,
                        'file_size' => $file->getSize(),
                        'content_hash' => $hash,
                    ]);

                    return $image;
                });
                $uploaded[] = ['name' => $name, 'id' => $record->id];
            } catch (Throwable $exception) {
                if ($storedPath) {
                    Storage::disk('public')->delete($storedPath);
                }
                $failed[] = ['name' => $name, 'message' => 'The image could not be saved. Please retry.'];
            }
        }

        return response()->json([
            'uploaded' => $uploaded,
            'failed' => $failed,
            'message' => count($uploaded).' image(s) uploaded'.(count($failed) ? '; '.count($failed).' failed.' : '.'),
        ], count($uploaded) || ! count($failed) ? 200 : 422);
    }

    public function destroy(ImageLibraryImage $image): RedirectResponse|JsonResponse
    {
        $usedBy = $this->storiesUsing($image);
        if ($usedBy->isNotEmpty() && ! request()->boolean('force')) {
            if (request()->expectsJson()) {
                return response()->json(['message' => 'This image is used by published or saved stories.', 'used_by' => $usedBy], 409);
            }

            return back()->withErrors(['image' => 'This image is used by: '.$usedBy->pluck('title')->join(', ').'. Confirm force deletion to continue.']);
        }
        $paths = [$image->path, $image->thumbnail_path];
        $image->delete();
        $this->deleteStoredFiles($paths);

        if (request()->expectsJson()) {
            return response()->json(['message' => 'Image deleted successfully.']);
        }

        return back()->with('notice', 'Image removed from the library.');
    }

    public function bulkDestroy(Request $request): JsonResponse
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1', 'max:5000'],
            'ids.*' => ['integer', 'distinct', 'exists:image_library_images,id'],
            'force' => ['nullable', 'boolean'],
        ]);
        $images = ImageLibraryImage::whereKey($data['ids'])->get();
        $usedBy = $images->flatMap(fn (ImageLibraryImage $image) => $this->storiesUsing($image))->unique('id')->values();
        if ($usedBy->isNotEmpty() && ! $request->boolean('force')) {
            return response()->json([
                'message' => 'Some selected images are used by stories.',
                'used_by' => $usedBy,
            ], 409);
        }
        $paths = $images->flatMap(fn (ImageLibraryImage $image) => [$image->path, $image->thumbnail_path])->all();
        ImageLibraryImage::whereKey($images->modelKeys())->delete();
        $this->deleteStoredFiles($paths);

        return response()->json(['message' => $images->count().' image(s) deleted successfully.', 'deleted' => $images->modelKeys()]);
    }

    public function update(Request $request, ImageLibraryImage $image): RedirectResponse
    {
        [$maxFileSizeMb] = $this->uploadSettings();
        $data = $request->validate([
            'image' => $this->imageRules($maxFileSizeMb, false),
            'title' => ['nullable', 'string', 'max:180'],
            'alt_text' => ['nullable', 'string', 'max:255'],
            'category_ids' => ['nullable', 'array'],
            'category_ids.*' => ['integer', 'exists:categories,id'],
        ]);
        if (array_key_exists('title', $data) || array_key_exists('alt_text', $data) || array_key_exists('category_ids', $data)) {
            $image->update(array_filter([
                'title' => $data['title'] ?? null,
                'alt_text' => $data['alt_text'] ?? null,
            ], static fn ($value): bool => $value !== null));
            if (array_key_exists('category_ids', $data)) {
                $image->categories()->sync($data['category_ids'] ?? []);
            }
        }

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $contentHash = hash_file('sha256', $file->getRealPath());
            $this->ensureImageIsNotDuplicate($contentHash, $image);
            $oldPath = str_replace('storage/', '', (string) $image->path);
            $storedPath = null;

            try {
                DB::transaction(function () use ($file, $image, $contentHash, &$storedPath): void {
                    $storedPath = $file->store('image-library', 'public');
                    [$width, $height] = getimagesize($file->getRealPath()) ?: [null, null];
                    $image->update([
                        'path' => 'storage/'.$storedPath,
                        'thumbnail_path' => 'storage/'.$storedPath,
                        'width' => $width,
                        'height' => $height,
                        'file_size' => $file->getSize(),
                        'content_hash' => $contentHash,
                    ]);
                });
            } catch (Throwable $exception) {
                if ($storedPath) {
                    Storage::disk('public')->delete($storedPath);
                }

                throw $exception;
            }

            Storage::disk('public')->delete($oldPath);
        }

        return back()->with('notice', 'Image replaced successfully.');
    }

    public function toggle(ImageLibraryImage $image): RedirectResponse
    {
        $image->update(['is_active' => ! $image->is_active]);

        return back()->with('notice', $image->is_active ? 'Image activated.' : 'Image hidden.');
    }

    /**
     * @return array{0:int,1:int}
     */
    private function uploadSettings(): array
    {
        $settings = SiteSetting::query()->whereIn('name', ['image_library_max_file_size_mb', 'image_library_max_batch_count'])->pluck('value', 'name');

        return [
            min(10, max(1, (int) ($settings['image_library_max_file_size_mb'] ?? 10))),
            min(5000, max(1, (int) ($settings['image_library_max_batch_count'] ?? 500))),
        ];
    }

    /**
     * @return array<int, mixed>
     */
    private function imageRules(int $maxFileSizeMb, bool $required = true): array
    {
        return [
            $required ? 'required' : 'nullable',
            'image',
            'mimes:jpg,jpeg,png,webp,gif',
            'extensions:jpg,jpeg,png,webp,gif',
            'max:'.($maxFileSizeMb * 1024),
            'dimensions:max_width=4000,max_height=4000',
        ];
    }

    private function ensureImageIsNotDuplicate(string $contentHash, ?ImageLibraryImage $ignore = null): void
    {
        $query = ImageLibraryImage::query()->where('content_hash', $contentHash);
        if ($ignore) {
            $query->where($ignore->getKeyName(), '!=', $ignore->getKey());
        }

        if ($query->exists() || $this->existingImageHashes($ignore)->has($contentHash)) {
            throw ValidationException::withMessages(['image' => 'This image already exists in the library.']);
        }
    }

    /**
     * @return Collection<string, bool>
     */
    private function existingImageHashes(?ImageLibraryImage $ignore = null): Collection
    {
        $query = ImageLibraryImage::query();
        if ($ignore) {
            $query->where($ignore->getKeyName(), '!=', $ignore->getKey());
        }

        return $query->pluck('path')->mapWithKeys(function (?string $path): array {
            $storedPath = $path ? str_replace('storage/', '', $path) : null;

            return $storedPath && Storage::disk('public')->exists($storedPath)
                ? [hash_file('sha256', Storage::disk('public')->path($storedPath)) => true]
                : [];
        });
    }

    private function storiesUsing(ImageLibraryImage $image): Collection
    {
        $direct = Story::query()
            ->where(fn ($query) => $query->where('cover_image_id', $image->id)->orWhere('thumbnail_image_id', $image->id))
            ->get(['id', 'title']);
        $gallery = Story::query()->whereNotNull('gallery_image_ids')->get(['id', 'title', 'gallery_image_ids'])->filter(
            fn (Story $story): bool => in_array($image->id, array_map('intval', $story->gallery_image_ids ?? []), true)
        );

        return $direct->concat($gallery)->unique('id')->values();
    }

    /**
     * @param  array<int, string|null>  $paths
     */
    private function deleteStoredFiles(array $paths): void
    {
        foreach (array_unique(array_filter($paths)) as $path) {
            Storage::disk('public')->delete(str_replace('storage/', '', $path));
        }
    }
}
