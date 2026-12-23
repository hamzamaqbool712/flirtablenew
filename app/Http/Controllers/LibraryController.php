<?php

namespace App\Http\Controllers;

use App\Models\AnalyticsEvent;
use App\Models\Category;
use App\Models\ImageLibraryImage;
use App\Models\LegalPage;
use App\Models\SavedStory;
use App\Models\SiteSetting;
use App\Models\Story;
use App\Models\StoryAccess;
use App\Models\StoryView;
use App\Models\Subscriber;
use App\Models\UserPurchase;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LibraryController extends Controller
{
    public function home(): View
    {
        $items = Story::visible()->with(['category', 'coverImage', 'thumbnailImage'])->whereNotNull('slot')->get()->keyBy('slot');
        $latest = Story::visible()->with(['category', 'coverImage', 'thumbnailImage'])->whereNull('slot')->latest('published_at')->orderByDesc('id')->simplePaginate(6)->fragment('latest');

        return view('home', [
            'featured' => $items['hero'] ?? $latest->firstOrFail(),
            'pick' => $items['editor'] ?? $latest->last(),
            'trending' => $items->toBase()->only(['trend1', 'trend2', 'trend3', 'trend4'])->sortBy('slot'),
            'latest' => $latest, 'updates' => LegalPage::where('slug', 'like', 'news-%')->orderBy('id')->get(),
            'themes' => ['romance' => 'Heartfelt connections and meaningful encounters', 'relationships' => 'Real stories about love, partnership, and growth', 'marriage' => 'Long-term love, intimacy, and rediscovery', 'encounters' => 'Memorable meetings that leave a lasting impression', 'discovery' => 'Exploring new sides of desire, curiosity, and self-awareness', 'connection' => 'Stories about chemistry, trust, and deepening bonds']]);
    }

    public function categories(): View
    {
        return view('stories', ['title' => 'Explore stories by category', 'description' => 'Find honest conversations, meaningful connections, and stories that feel familiar.',
            'categories' => Category::withCount(['stories' => fn ($q) => $q->visible()])->orderBy('id')->paginate(6),
            'filters' => Category::query()->orderBy('name')->get(),
            'popular' => Story::visible()->with('category')->orderByDesc('popularity')->take(3)->get()]);
    }

    public function listing(Request $request, ?string $slug = null): View|JsonResponse
    {
        $category = $slug ? Category::whereSlug($slug)->firstOrFail() : null;
        $query = Story::visible()->with(['category', 'coverImage', 'thumbnailImage'])->select('stories.*');
        $title = $category?->name ?? 'Stories';
        if ($request->filled('category')) {
            $category = Category::whereSlug($request->string('category'))->firstOrFail();
            $query->where('category_id', $category->id);
        } elseif ($category) {
            $query->where('category_id', $category->id);
        }
        $query->when($request->input('type') === 'featured', fn ($q) => $q->whereNotNull('slot'))
            ->when($request->input('type') === 'community', fn ($q) => $q->whereNull('slot'))
            ->when($request->input('reading') === 'short', fn ($q) => $q->where('minutes', '<', 8))
            ->when($request->input('reading') === 'medium', fn ($q) => $q->whereBetween('minutes', [8, 12]))
            ->when($request->input('reading') === 'long', fn ($q) => $q->where('minutes', '>=', 13))
            ->when($request->input('premium') === 'free', fn ($q) => $q->where('premium', false))
            ->when($request->input('premium') === 'premium', fn ($q) => $q->where('premium', true));
        if ($request->is('saved', 'recent')) {
            $table = $request->is('saved') ? 'saved_stories' : 'story_views';
            $title = $request->is('saved') ? 'Saved stories' : 'Recent stories';
            $query->join($table, "$table.story_id", '=', 'stories.id')->where("$table.user_id", auth()->id())->latest("$table.updated_at");
        }

        $sort = $request->input('sort', 'latest');
        $query = match ($sort) {
            'popular' => $query->orderByDesc('popularity')->orderByDesc('stories.id'),
            'shortest' => $query->orderBy('minutes')->orderByDesc('stories.id'),
            default => $query->latest('published_at')->orderByDesc('stories.id'),
        };
        $stories = $query->paginate(9)->withQueryString();
        if ($request->expectsJson()) {
            return response()->json(['html' => view('components.story-results', compact('stories'))->render(), 'count' => $stories->total()]);
        }

        return view('stories', ['title' => $title, 'description' => $category?->description ?? 'Explore real experiences from our community of adult writers.', 'filters' => Category::all(), 'stories' => $stories]);
    }

    public function show(string $slug): View
    {
        return $this->detail(Story::visible()->whereSlug($slug)->firstOrFail());
    }

    public function preview(Story $story): View
    {
        Gate::authorize('update', $story);

        return $this->detail($story, true);
    }

    private function detail(Story $story, bool $preview = false): View
    {
        $story->load('category', 'seo', 'coverImage', 'thumbnailImage');
        $user = auth()->id();
        if (! $preview) {
            AnalyticsEvent::create([
                'user_id' => $user,
                'story_id' => $story->id,
                'event_type' => 'story_view',
                'session_id' => request()->session()->getId(),
                'device' => 'web',
                'source' => request()->path(),
                'ip_address' => request()->ip(),
            ]);
        }
        $allowed = $preview || (($user || session('adult')) && Gate::allows('read', $story));
        if ($user && $allowed && ! $preview) {
            DB::transaction(function () use ($user, $story): void {
                if ($story->premium && $story->user_id !== $user) {
                    $purchase = UserPurchase::current($user);
                    abort_unless($purchase, 403);
                    StoryAccess::firstOrCreate(['story_id' => $story->id, 'user_purchase_id' => $purchase->id]);
                }
                StoryView::upsert([['user_id' => $user, 'story_id' => $story->id]], ['user_id', 'story_id'], ['updated_at']);
            });
        }

        $title = $story->seo?->seo_title ?: $story->title;
        $description = $story->seo?->description ?: $story->excerpt;
        $image = $story->seo?->og_image ?: ($story->coverImage ? asset($story->coverImage->path) : asset('photos/'.$story->photo.'.webp'));

        $galleryImages = ImageLibraryImage::approvedActive()
            ->whereIn('id', $story->gallery_image_ids ?? [])
            ->when(! $allowed, fn ($query) => $query->where('premium_only', false)->where('adult_only', false))
            ->get();

        return view('detail', ['story' => $story, 'galleryImages' => $galleryImages, 'allowed' => $allowed, 'saved' => $user && SavedStory::whereUserId($user)->whereStoryId($story->id)->exists(),
            'title' => $title, 'description' => $description, 'canonicalUrl' => $story->seo?->canonical_url ?: url('/stories/'.$story->slug),
            'ogTitle' => $story->seo?->og_title ?: $title, 'ogDescription' => $story->seo?->og_description ?: $description, 'ogImage' => $image,
            'twitterTitle' => $story->seo?->twitter_title ?: $title, 'twitterDescription' => $story->seo?->twitter_description ?: $description, 'twitterImage' => $story->seo?->twitter_image ?: $image,
            'photo' => $story->photo,
            'related' => Story::visible()->with(['category', 'coverImage', 'thumbnailImage'])->whereKeyNot($story->id)->orderByRaw("CASE WHEN slot LIKE 'related%' THEN 0 WHEN category_id=? THEN 1 ELSE 2 END", [$story->category_id])->orderBy('id')->limit(6)->get()]);
    }

    public function save(Story $story): RedirectResponse
    {
        abort_unless(Story::visible()->whereKey($story->id)->exists(), 404);
        $saved = SavedStory::firstOrCreate(['story_id' => $story->id, 'user_id' => auth()->id()]);
        if (! $saved->wasRecentlyCreated) {
            $saved->delete();
        }

        return back();
    }

    public function age(Request $request): RedirectResponse
    {
        $request->validate(['adult' => 'accepted']);
        $request->session()->put('adult', true);

        return back();
    }

    public function subscribe(Request $request): RedirectResponse
    {
        Subscriber::firstOrCreate($request->validate(['email' => 'required|email|max:254']));

        return back()->with('notice', 'You’re subscribed to VibeStories.');
    }

    public function info(string $slug): View
    {
        $page = LegalPage::whereSlug($slug)->firstOrFail();
        $settingKey = [
            'terms' => 'legal_terms',
            'privacy' => 'legal_privacy',
            'guidelines' => 'legal_guidelines',
            'safety' => 'legal_safety',
            'age' => 'legal_age',
            'video' => 'legal_video',
            'updates' => 'legal_updates',
        ][$slug] ?? null;
        $configuredBody = $settingKey ? SiteSetting::query()->where('name', $settingKey)->value('value') : null;

        return view('info', ['title' => $page->title, 'description' => $settingKey ? (string) $configuredBody : $page->body, 'links' => $slug === 'updates' ? LegalPage::where('slug', 'like', 'news-%')->get() : []]);
    }

    public function video(): View|RedirectResponse
    {
        $url = SiteSetting::whereName('video_url')->value('value');
        if ($url && Str::startsWith($url, 'https://') && (auth()->check() || session('adult'))) {
            return redirect()->away($url);
        }

        return $this->info('video');
    }

    public function sitemap(): Response
    {
        $urls = ['/', 'stories', 'categories', 'premium'];
        foreach (['stories' => Story::visible(), 'categories' => Category::query(), 'info' => LegalPage::query()] as $prefix => $query) {
            foreach ($query->pluck('slug') as $slug) {
                $urls[] = $prefix.'/'.$slug;
            }
        }

        return response('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'.collect($urls)->map(fn ($path) => '<url><loc>'.e(url($path)).'</loc></url>')->implode('').'</urlset>', 200, ['Content-Type' => 'application/xml']);
    }
}
