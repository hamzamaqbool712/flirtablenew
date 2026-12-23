<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoryRequest;
use App\Models\Category;
use App\Models\ImageLibraryImage;
use App\Models\Profile;
use App\Models\Story;
use App\Models\StoryCategory;
use App\Models\Submission;
use App\Models\UserPurchase;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class WritingController extends Controller
{
    public function write(Request $request): View
    {
        $request->validate(['id' => 'nullable|integer']);
        $story = $request->filled('id') ? $this->owned($request->integer('id')) : new Story;

        return $this->editorView($request, $story);
    }

    public function adminWrite(Request $request, ?Story $story = null): View
    {
        $request->validate(['id' => 'nullable|integer']);
        $story ??= $request->filled('id') ? Story::findOrFail($request->integer('id')) : new Story;

        return $this->editorView($request, $story, true);
    }

    private function editorView(Request $request, Story $story, bool $adminMode = false): View
    {
        $story->loadMissing(['category', 'seo', 'coverImage', 'thumbnailImage']);

        return view('write', [
            'title' => 'Share your story',
            'categories' => Category::orderBy('id')->get(),
            'story' => $story,
            'simple' => $request->boolean('simple'),
            'profile' => Profile::whereUserId(auth()->id())->first(),
            'adminMode' => $adminMode,
            'submitAction' => $adminMode ? route('admin.submit-story.store') : url('/submit-story'),
        ]);
    }

    private function owned(int $id): Story
    {
        $story = Story::findOrFail($id);
        Gate::authorize('update', $story);

        return $story;
    }

    public function store(StoryRequest $request): RedirectResponse|JsonResponse
    {
        $data = $request->validated();
        $review = $data['action'] === 'review';
        $html = Story::clean($data['body'] ?? '');
        $text = trim(html_entity_decode(strip_tags(str_replace('<', ' <', $html))));
        if ($review && (mb_strlen($text) < 50 || preg_match('/[\w.+-]+@[\w.-]+\.[a-z]{2,}/iu', $text))) {
            throw ValidationException::withMessages(['body' => 'Write at least 50 characters and remove personal email addresses.']);
        }
        $story = DB::transaction(function () use ($data, $request, $html, $review, $text): Story {
            if (! empty($data['id'])) {
                $story = Story::lockForUpdate()->findOrFail($data['id']);
                Gate::authorize('update', $story);
                abort_unless($story->revision === $request->integer('revision'), 409, 'This story has changed. Reload to edit the latest version.');
            } else {
                $story = new Story(['user_id' => auth()->id(), 'revision' => 0]);
            }
            $title = $data['title'] ?? 'Untitled draft';
            $slug = $data['slug'] ?? $story->slug ?? (substr(Str::slug($title), 0, 140) ?: 'story');
            if (empty($data['slug']) && ! $story->exists && Story::withTrashed()->whereSlug($slug)->exists()) {
                $slug .= '-'.Str::lower(Str::random(8));
            }
            $words = count(preg_split('/\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY));
            $category = Category::findOrFail($data['category_id']);
            [$coverImageId, $thumbnailImageId, $galleryImageIds] = $this->validatedStoryImages($data, $category->id, false);
            $story->fill(['title' => $title, 'slug' => $slug, 'excerpt' => Str::limit($text, 135), 'category_id' => $category->id, 'body' => $html, 'photo' => $story->photo ?? $category->photo,
                'cover_image_id' => $coverImageId, 'thumbnail_image_id' => $thumbnailImageId, 'gallery_image_ids' => $galleryImageIds,
                'alias' => $data['alias'] ?? $request->user()->name, 'anonymous' => $request->boolean('anonymous'), 'minutes' => max(1, ceil($words / 220)),
                'status' => 'draft', 'published_at' => null, 'revision' => $story->revision + 1, 'reviewed' => $review])->save();
            StoryCategory::whereStoryId($story->id)->delete();
            StoryCategory::create(['story_id' => $story->id, 'category_id' => $category->id]);
            $seo = $data['seo_title'] ?? $title;
            $desc = $data['description'] ?? $story->excerpt;
            $key = $data['keyword'] ?? '';
            $score = 20 * array_sum([mb_strlen($seo) >= 25 && mb_strlen($seo) <= 65, mb_strlen($desc) >= 100 && mb_strlen($desc) <= 165,
                $key !== '' && Str::contains($seo.' '.$text, $key, true), strlen($slug) <= 75, $words >= 300]);
            $story->seo()->updateOrCreate([], ['seo_title' => $seo, 'description' => $desc, 'keyword' => $key, 'secondary' => $data['secondary'] ?? null, 'score' => $score]);

            return $story;
        });
        if ($data['action'] === 'auto') {
            return response()->json($story->only('id', 'revision'));
        }

        return $review ? redirect('/review-story?id='.$story->id) : redirect('/submit-story?id='.$story->id)->with('notice', 'Draft saved.');
    }

    public function adminStore(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'action' => ['required', 'in:save,review,auto'],
            'id' => ['nullable', 'integer'],
            'revision' => ['required', 'integer', 'min:0'],
            'title' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'anonymous' => ['sometimes', 'accepted'],
            'alias' => ['nullable', 'string', 'max:60'],
            'body' => ['nullable', 'string', 'max:100000'],
            'consent' => ['nullable', 'accepted'],
            'seo_title' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:300'],
            'keyword' => ['nullable', 'string', 'max:60'],
            'secondary' => ['nullable', 'string', 'max:180'],
            'cover_image_id' => ['nullable', 'integer', 'exists:image_library_images,id'],
            'thumbnail_image_id' => ['nullable', 'integer', 'exists:image_library_images,id'],
            'gallery_image_ids' => ['nullable', 'array', 'max:50'],
            'gallery_image_ids.*' => ['integer', 'exists:image_library_images,id'],
            'slug' => ['nullable', 'string', 'max:150', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('stories')->ignore($request->integer('id'))],
        ]);
        $html = Story::clean($data['body'] ?? '');
        $text = trim(html_entity_decode(strip_tags(str_replace('<', ' <', $html))));
        $story = DB::transaction(function () use ($data, $request, $html, $text): Story {
            $story = ! empty($data['id']) ? Story::lockForUpdate()->findOrFail($data['id']) : new Story(['user_id' => auth()->id(), 'revision' => 0]);
            if ($story->exists) {
                abort_unless($story->revision === $request->integer('revision'), 409, 'This story has changed. Reload to edit the latest version.');
            }
            $category = Category::findOrFail($data['category_id']);
            [$coverImageId, $thumbnailImageId, $galleryImageIds] = $this->validatedStoryImages($data, $category->id, true);
            $slug = $data['slug'] ?? $story->slug ?? (Str::slug($data['title']) ?: 'story');
            if (empty($data['slug']) && ! $story->exists && Story::withTrashed()->whereSlug($slug)->exists()) {
                $slug .= '-'.Str::lower(Str::random(8));
            }
            $words = count(preg_split('/\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY));
            $review = $data['action'] === 'review';
            $story->fill([
                'title' => $data['title'],
                'slug' => $slug,
                'excerpt' => Str::limit($text, 135),
                'category_id' => $category->id,
                'body' => $html,
                'photo' => $story->photo ?? $category->photo,
                'cover_image_id' => $coverImageId,
                'thumbnail_image_id' => $thumbnailImageId,
                'gallery_image_ids' => $galleryImageIds,
                'alias' => $data['alias'] ?? auth()->user()->name,
                'anonymous' => $request->boolean('anonymous'),
                'minutes' => max(1, ceil($words / 220)),
                'status' => $review ? 'pending' : 'draft',
                'published_at' => null,
                'revision' => $story->revision + 1,
                'reviewed' => false,
            ])->save();
            StoryCategory::whereStoryId($story->id)->delete();
            StoryCategory::create(['story_id' => $story->id, 'category_id' => $category->id]);
            $story->seo()->updateOrCreate([], [
                'seo_title' => $data['seo_title'] ?? $data['title'],
                'description' => $data['description'] ?? Str::limit($text, 300),
                'keyword' => $data['keyword'] ?? '',
                'secondary' => $data['secondary'] ?? null,
            ]);
            if ($review) {
                Submission::updateOrCreate(['story_id' => $story->id, 'revision' => $story->revision], ['status' => 'pending']);
            }

            return $story;
        });
        if ($data['action'] === 'auto') {
            return response()->json($story->only('id', 'revision'));
        }

        return redirect()->route('admin.submit-story.edit', ['story' => $story->getKey()])->with('notice', $data['action'] === 'review' ? 'Story submitted for review.' : 'Draft saved.');
    }

    public function review(Request $request): View
    {
        $story = $this->owned($request->integer('id'));
        abort_unless($story->reviewed && $story->status === 'draft', 409);

        return view('review', ['title' => 'Review Your Story', 'story' => $story->load('category', 'seo')]);
    }

    public function submit(Request $request): RedirectResponse
    {
        $request->validate(['id' => 'required|integer', 'revision' => 'required|integer']);
        $story = $this->owned($request->integer('id'));
        DB::transaction(function () use ($request, $story): void {
            $updated = Story::whereKey($story->id)->where('reviewed', true)->whereStatus('draft')->whereRevision($request->integer('revision'))->update(['status' => 'pending', 'reviewed' => false, 'revision' => DB::raw('revision+1')]);
            abort_unless($updated, 409);
            Submission::create(['story_id' => $story->id, 'status' => 'pending', 'revision' => $request->integer('revision') + 1]);
        });

        return redirect('/submitted?id='.$story->id);
    }

    public function submitted(Request $request): View
    {
        $story = $this->owned($request->integer('id'));
        abort_unless($story->status === 'pending', 404);

        return view('submitted', ['title' => 'Story submitted', 'story' => $story]);
    }

    public function index(Request $request): View
    {
        $statuses = ['all' => 'All', 'draft' => 'Drafts', 'pending' => 'Pending review', 'published' => 'Published', 'rejected' => 'Rejected', 'archived' => 'Archived'];
        $status = $request->input('status', 'all');
        abort_unless(is_string($status) && isset($statuses[$status]), 404);
        $query = Story::whereUserId(auth()->id());
        $counts = (clone $query)->selectRaw('status,count(*) as total')->groupBy('status')->pluck('total', 'status');
        $stories = $query->when($status !== 'all', fn ($q) => $q->whereStatus($status))->with('category', 'seo')->latest('updated_at')->paginate(10)->withQueryString();

        return view('submissions', compact('statuses', 'status', 'counts', 'stories') + ['title' => 'My submissions', 'current' => UserPurchase::current(auth()->id())]);
    }

    public function destroy(Story $story): RedirectResponse
    {
        Gate::authorize('update', $story);
        $story->delete();

        return redirect('/submissions')->with('notice', 'Story deleted.');
    }

    /**
     * @return array{0:?int,1:?int,2:array<int,int>}
     */
    private function validatedStoryImages(array $data, int $categoryId, bool $admin): array
    {
        $ids = collect($data['gallery_image_ids'] ?? [])->map(fn ($id) => (int) $id)->filter()->values();
        if ($data['cover_image_id'] ?? null) {
            $ids->push((int) $data['cover_image_id']);
        }
        if ($data['thumbnail_image_id'] ?? null) {
            $ids->push((int) $data['thumbnail_image_id']);
        }
        $allowed = ImageLibraryImage::approvedActive()
            ->where(fn ($query) => $query->where('general', true)->orWhereHas('categories', fn ($categories) => $categories->whereKey($categoryId)))
            ->when(! $admin, fn ($query) => $query->where('premium_only', false)->where('adult_only', false))
            ->whereIn('id', $ids->unique()->all())
            ->pluck('id')
            ->map(fn ($id): int => (int) $id);
        $coverId = $allowed->contains((int) ($data['cover_image_id'] ?? 0)) ? (int) $data['cover_image_id'] : null;
        $thumbnailId = $allowed->contains((int) ($data['thumbnail_image_id'] ?? 0)) ? (int) $data['thumbnail_image_id'] : null;

        return [$coverId, $thumbnailId, $allowed->reject(fn ($id) => in_array($id, [$coverId, $thumbnailId], true))->values()->all()];
    }
}
