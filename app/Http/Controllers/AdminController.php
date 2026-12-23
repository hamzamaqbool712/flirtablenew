<?php

namespace App\Http\Controllers;

use App\Models\AdminAuditLog;
use App\Models\AnalyticsEvent;
use App\Models\Category;
use App\Models\ContactBlock;
use App\Models\ContactProfile;
use App\Models\ContactReport;
use App\Models\Conversation;
use App\Models\PackageFeature;
use App\Models\Payment;
use App\Models\PremiumPackage;
use App\Models\ProfilePhoto;
use App\Models\SiteSetting;
use App\Models\Story;
use App\Models\StorySeo;
use App\Models\Submission;
use App\Models\User;
use App\Support\CountryFlags;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class AdminController extends Controller
{
    private const SECTIONS = [
        'overview' => ['Overview', 'Welcome back to VibeStories. Here’s what’s happening today.', 'LayoutDashboard'],
        'stories' => ['Stories', 'Create, edit, and manage every story on VibeStories.', 'BookOpen'],
        'submissions' => ['Submissions', 'Review new stories and keep the community safe.', 'Inbox'],
        'discover' => ['Discover Directory', 'Manage members who voluntarily share contact methods.', 'UsersRound'],
        'users' => ['Users', 'Manage accounts, plans, submissions, and status.', 'Users'],
        'packages' => ['Premium Packages', 'Create and manage premium subscription packages.', 'Crown'],
        'payments' => ['Payments', 'Track and manage premium package payments.', 'CreditCard'],
        'seo' => ['SEO Settings', 'Optimize your site and stories for search and social sharing.', 'Search'],
        'reports' => ['Reports', 'Performance, content, user, and revenue insights.', 'BarChart3'],
        'settings' => ['Settings', 'Manage configuration, branding, email, security, and legal settings.', 'Settings'],
    ];

    public function login(): View
    {
        return view('admin.login');
    }

    public function authenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate(['email' => 'required|email', 'password' => 'required|string']);
        if (! Auth::attempt($credentials + ['is_admin' => true], true)) {
            return back()->withErrors(['email' => 'Those credentials could not be verified.'])->onlyInput('email');
        }
        $request->session()->regenerate();
        $request->user()->forceFill(['last_login_at' => now()])->save();

        return redirect()->intended('/admin');
    }

    public function account(?string $page = 'profile'): View
    {
        $page ??= 'profile';
        abort_unless(in_array($page, ['profile', 'password', 'security', 'sessions', 'notifications', 'activity'], true), 404);
        $user = auth()->user();

        return view('admin.account', [
            'page' => $page,
            'user' => $user,
            'sessions' => DB::table('sessions')->where('user_id', $user->id)->latest('last_activity')->get(),
            'activities' => AdminAuditLog::where('admin_id', $user->id)->latest()->paginate(15, ['*'], 'activity_page'),
        ]);
    }

    public function updateAccount(Request $request, string $page): RedirectResponse
    {
        $user = $request->user();
        if ($page === 'profile') {
            $data = $request->validate(['name' => 'required|string|max:120', 'email' => ['required', 'email', 'max:190', Rule::unique('users', 'email')->ignore($user->id)], 'phone' => 'nullable|string|max:40']);
            $user->update($data);
        } elseif ($page === 'password') {
            $data = $request->validate(['current_password' => 'required|current_password', 'password' => 'required|string|min:10|max:128|confirmed']);
            $user->forceFill(['password' => $data['password'], 'remember_token' => Str::random(60)])->save();
            if ($request->boolean('logout_other_sessions')) {
                DB::table('sessions')->where('user_id', $user->id)->where('id', '!=', $request->session()->getId())->delete();
            }
        } elseif ($page === 'security') {
            $request->validate(['login_alerts' => 'nullable|boolean', 'session_timeout' => 'required|integer|min:15|max:43200']);
            SiteSetting::updateOrCreate(['name' => 'admin_security_session_timeout_'.$user->id], ['value' => (string) $request->integer('session_timeout')]);
            SiteSetting::updateOrCreate(['name' => 'admin_security_login_alerts_'.$user->id], ['value' => $request->boolean('login_alerts') ? '1' : '0']);
        } elseif ($page === 'notifications') {
            $preferences = $request->validate(['email_notifications' => 'nullable|boolean', 'admin_alerts' => 'nullable|boolean', 'payment_notifications' => 'nullable|boolean', 'new_story_notifications' => 'nullable|boolean', 'new_user_notifications' => 'nullable|boolean', 'chat_notifications' => 'nullable|boolean']);
            $profile = $user->userProfile()->firstOrCreate(['user_id' => $user->id]);
            $profile->update(['notification_preferences' => $preferences]);
        } else {
            abort(404);
        }

        return back()->with('notice', 'Account settings updated.');
    }

    public function revokeSession(Request $request, string $session): RedirectResponse
    {
        DB::table('sessions')->where('id', $session)->where('user_id', $request->user()->id)->delete();

        return back()->with('notice', 'Session revoked.');
    }

    public function dashboard(Request $request): View
    {
        return $this->panel($request, 'overview');
    }

    public function chat(Request $request): View
    {
        $search = trim((string) $request->query('q'));
        $status = (string) $request->query('status', 'active');
        abort_unless(in_array($status, ['active', 'unread', 'archived', 'all'], true), 422);

        $conversations = Conversation::with([
            'userOne.contactProfile',
            'userTwo.contactProfile',
            'messages' => fn ($query) => $query->latest('id')->limit(1),
        ])->withCount(['messages as unread_messages' => fn ($query) => $query->whereNull('read_at')->where('sender_id', '!=', auth()->id())])
            ->when($search, fn ($query) => $query->where(fn ($query) => $query
                ->whereHas('userOne', fn ($user) => $user->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"))
                ->orWhereHas('userTwo', fn ($user) => $user->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"))))
            ->when($status === 'active', fn ($query) => $query->whereNull('archived_at'))
            ->when($status === 'archived', fn ($query) => $query->whereNotNull('archived_at'))
            ->when($status === 'unread', fn ($query) => $query->whereHas('messages', fn ($message) => $message->whereNull('read_at')->where('sender_id', '!=', auth()->id())))
            ->latest('last_message_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.chat', ['section' => 'chat', 'meta' => ['Live Chat', 'Monitor conversations and moderation activity.'], 'conversations' => $conversations, 'search' => $search, 'status' => $status]);
    }

    public function showConversation(Conversation $conversation): View
    {
        $conversation->messages()->whereNull('read_at')->update(['read_at' => now()]);
        $conversation->load([
            'userOne.contactProfile',
            'userTwo.contactProfile',
            'messages.sender',
        ]);

        return view('admin.chat-conversation', [
            'section' => 'chat',
            'meta' => ['Conversation #'.$conversation->id, 'Review and respond to this conversation.'],
            'conversation' => $conversation,
        ]);
    }

    public function replyConversation(Request $request, Conversation $conversation): RedirectResponse
    {
        $data = $request->validate(['body' => ['required', 'string', 'max:2000']]);
        $message = $conversation->messages()->create([
            'sender_id' => $request->user()->id,
            'body' => trim($data['body']),
            'delivered_at' => now(),
        ]);
        $conversation->update(['last_message_at' => $message->created_at]);

        return back()->with('notice', 'Reply sent.');
    }

    public function markConversationRead(Conversation $conversation): RedirectResponse
    {
        $conversation->messages()->whereNull('read_at')->update(['read_at' => now()]);

        return back()->with('notice', 'Conversation marked as read.');
    }

    public function archiveConversation(Conversation $conversation): RedirectResponse
    {
        $conversation->update(['archived_at' => now()]);

        return back()->with('notice', 'Conversation archived.');
    }

    public function blockConversation(Conversation $conversation): RedirectResponse
    {
        $targetId = $conversation->user_one_id === auth()->id() ? $conversation->user_two_id : $conversation->user_one_id;
        ContactBlock::firstOrCreate(['blocker_id' => auth()->id(), 'blocked_id' => $targetId]);

        return back()->with('notice', 'Participant blocked.');
    }

    public function reportConversation(Conversation $conversation): RedirectResponse
    {
        $targetId = $conversation->user_one_id === auth()->id() ? $conversation->user_two_id : $conversation->user_one_id;
        ContactReport::create([
            'reporter_id' => auth()->id(),
            'reported_id' => $targetId,
            'reason' => 'Conversation reported by administrator',
            'details' => 'Reported from conversation #'.$conversation->id,
        ]);

        return back()->with('notice', 'Conversation reported.');
    }

    public function analytics(Request $request): View
    {
        $range = $request->query('range', '30');
        abort_unless(in_array($range, ['today', '7', '30', '90', 'custom'], true), 422);
        $request->validate([
            'country' => ['nullable', 'string', 'max:80'],
            'event_type' => ['nullable', 'string', 'max:60'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $end = now()->endOfDay();
        $start = match ($range) {
            'today' => now()->startOfDay(),
            '7', '30', '90' => now()->subDays((int) $range - 1)->startOfDay(),
            'custom' => $request->filled('start_date') ? Carbon::parse((string) $request->string('start_date'))->startOfDay() : now()->subDays(29)->startOfDay(),
        };
        if ($range === 'custom' && $request->filled('end_date')) {
            $end = Carbon::parse((string) $request->string('end_date'))->endOfDay();
        }

        $events = fn () => AnalyticsEvent::query()
            ->whereBetween('created_at', [$start, $end])
            ->when($request->filled('country'), fn ($query) => $query->where('country', $request->string('country')))
            ->when($request->filled('event_type'), fn ($query) => $query->where('event_type', $request->string('event_type')));
        $count = fn (string $type): int => (clone $events())->where('event_type', $type)->count();
        $distinct = fn (string $column, ?string $type = null): int => (clone $events())->when($type, fn ($query) => $query->where('event_type', $type))->whereNotNull($column)->distinct($column)->count($column);
        $liveEvents = fn (int $minutes) => (clone $events())->where('created_at', '>=', now()->subMinutes($minutes));

        $signups = User::query()->whereBetween('created_at', [$start, $end])->count();
        $paidPayments = Payment::query()->where('status', 'paid')->whereBetween('created_at', [$start, $end]);
        $trendRows = (clone $events())->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->groupByRaw('DATE(created_at)')->orderBy('day')->get();
        $trend = $trendRows->mapWithKeys(fn ($row): array => [$row->day => (int) $row->total]);
        $days = Carbon::parse($start)->daysUntil(Carbon::parse($end)->addDay());
        $visitorTrend = collect($days)->map(fn (Carbon $day): array => [
            'day' => $day->format('M j'),
            'total' => $trend->get($day->toDateString(), 0),
        ])->values();

        $countryRows = (clone $events())->selectRaw('COALESCE(NULLIF(country, ""), "Unknown") as name, COUNT(DISTINCT session_id) as visitors, SUM(event_type = "profile_view") as profile_views, SUM(event_type = "story_view") as story_views')
            ->groupBy('country')->orderByDesc('visitors')->limit(20)->get();
        $deviceBreakdown = (clone $events())->selectRaw('COALESCE(NULLIF(device, ""), "Unknown") as name, COUNT(*) as total')->groupBy('device')->orderByDesc('total')->get();
        $sourceBreakdown = (clone $events())->whereNotNull('source')->selectRaw('source as name, COUNT(*) as total')->groupBy('source')->orderByDesc('total')->limit(10)->get();
        $profileIds = (clone $events())->whereIn('event_type', ['profile_view', 'profile_impression'])->whereNotNull('profile_user_id')->selectRaw('profile_user_id, COUNT(*) as total')->groupBy('profile_user_id')->orderByDesc('total')->limit(5)->pluck('total', 'profile_user_id');
        $storyIds = (clone $events())->whereIn('event_type', ['story_view', 'story_impression'])->whereNotNull('story_id')->selectRaw('story_id, COUNT(*) as total')->groupBy('story_id')->orderByDesc('total')->limit(5)->pluck('total', 'story_id');
        $topProfiles = User::whereIn('id', $profileIds->keys())->get()->sortByDesc(fn (User $user): int => (int) $profileIds->get($user->id))->values();
        $topStories = Story::whereIn('id', $storyIds->keys())->get()->sortByDesc(fn (Story $story): int => (int) $storyIds->get($story->id))->values();

        return view('admin.analytics', [
            'section' => 'analytics',
            'meta' => ['Analytics', 'Admin-only visitor, engagement, and revenue insights.', 'ChartNoAxesCombined'],
            'filters' => ['range' => $range, 'country' => $request->query('country'), 'event_type' => $request->query('event_type'), 'start_date' => $request->query('start_date'), 'end_date' => $request->query('end_date')],
            'metrics' => [
                ['Live visitors', (clone $liveEvents(5))->whereNotNull('session_id')->distinct('session_id')->count('session_id')], ['Active users', (clone $liveEvents(30))->whereNotNull('user_id')->distinct('user_id')->count('user_id')], ['Total visitors', $count('page_view')], ['Unique visitors', $distinct('session_id', 'page_view')],
                ['Profile impressions', $count('profile_impression') + $count('profile_view')], ['Story impressions', $count('story_impression') + $count('story_view')], ['Profile views', $count('profile_view')], ['Story views', $count('story_view')],
                ['Chat clicks', $count('chat_click')], ['Call clicks', $count('call_click')], ['Video-call clicks', $count('video_call_click')], ['Signups', $signups],
                ['Premium conversions', (clone $paidPayments)->count()], ['Revenue', '$'.number_format((clone $paidPayments)->sum('cents') / 100, 2)],
            ],
            'visitorTrend' => $visitorTrend,
            'countryRows' => $countryRows,
            'deviceBreakdown' => $deviceBreakdown,
            'sourceBreakdown' => $sourceBreakdown,
            'topProfiles' => $topProfiles,
            'topStories' => $topStories,
            'profileCounts' => $profileIds,
            'storyCounts' => $storyIds,
        ]);
    }

    public function publish(): RedirectResponse
    {
        $published = DB::transaction(function (): int {
            $count = Story::query()->where('status', 'pending')->update([
                'status' => 'published',
                'published_at' => now(),
            ]);

            Submission::query()->where('status', 'pending')->update(['status' => 'approved']);

            return $count;
        });

        return back()->with('notice', $published.' pending stor'.($published === 1 ? 'y was' : 'ies were').' published.');
    }

    public function notifications(): View
    {
        return view('admin.notifications', [
            'section' => 'notifications',
            'meta' => ['Notifications', 'Review important platform activity.', 'Bell'],
            'notifications' => auth()->user()->notifications()->latest()->paginate(20),
        ]);
    }

    public function readNotification(string $notification): RedirectResponse
    {
        auth()->user()->notifications()->whereKey($notification)->update(['read_at' => now()]);

        return back()->with('notice', 'Notification marked as read.');
    }

    public function readAllNotifications(): RedirectResponse
    {
        auth()->user()->unreadNotifications()->update(['read_at' => now()]);

        return back()->with('notice', 'All notifications marked as read.');
    }

    public function deleteNotification(string $notification): RedirectResponse
    {
        auth()->user()->notifications()->whereKey($notification)->delete();

        return back()->with('notice', 'Notification removed.');
    }

    public function saveSettings(Request $request): RedirectResponse
    {
        foreach (['delete_logo' => 'branding_logo', 'delete_favicon' => 'branding_favicon'] as $field => $settingName) {
            if ($request->boolean($field)) {
                $existing = SiteSetting::query()->where('name', $settingName)->first();
                if ($existing?->value) {
                    Storage::disk('public')->delete(str_replace('storage/', '', $existing->value));
                }
                $existing?->delete();
            }
        }
        $socialSettingNames = ['footer_facebook', 'footer_instagram', 'footer_x', 'footer_youtube', 'footer_tiktok', 'footer_linkedin'];
        $request->validate(collect($socialSettingNames)->mapWithKeys(static fn (string $name): array => ['settings.'.$name => ['nullable', 'url', 'max:500']])->all());
        $data = $request->validate(['settings' => ['required', 'array'], 'settings.*' => ['nullable', 'string', 'max:5000']]);
        if (array_key_exists('image_library_max_file_size_mb', $data['settings'])) {
            $data['settings']['image_library_max_file_size_mb'] = (string) min(10, max(1, (int) $data['settings']['image_library_max_file_size_mb']));
        }
        if (array_key_exists('image_library_max_batch_count', $data['settings'])) {
            $data['settings']['image_library_max_batch_count'] = (string) min(5000, max(1, (int) $data['settings']['image_library_max_batch_count']));
        }
        foreach ($data['settings'] as $name => $value) {
            $settingName = strtolower((string) preg_replace('/[^a-z0-9_]+/i', '_', $name));
            if (in_array($settingName, ['email_smtp_password', 'stripe_secret_key', 'stripe_webhook_secret'], true) && blank($value)) {
                continue;
            }
            SiteSetting::updateOrCreate(['name' => $settingName], ['value' => $value ?? '']);
        }

        $request->validate([
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
            'favicon' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,ico', 'max:1024'],
        ]);
        foreach (['logo' => 'branding_logo', 'favicon' => 'branding_favicon'] as $field => $settingName) {
            if ($request->hasFile($field)) {
                $path = $request->file($field)->store('branding', 'public');
                SiteSetting::updateOrCreate(['name' => $settingName], ['value' => 'storage/'.$path]);
            }
        }
        $this->audit('settings.updated', null, $request, ['keys' => array_keys($data['settings'])]);

        return back()->with('notice', 'Settings saved successfully.');
    }

    public function createCategory(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80', Rule::unique('categories', 'name')],
            'slug' => ['nullable', 'string', 'max:100', Rule::unique('categories', 'slug')],
            'description' => ['nullable', 'string', 'max:255'],
        ]);
        $slug = Str::slug($data['slug'] ?? $data['name']);
        abort_unless($slug !== '', 422, 'Enter a category name or slug.');
        abort_unless(! Category::query()->where('slug', $slug)->exists(), 422, 'That category already exists.');
        Category::create([
            'name' => $data['name'],
            'slug' => $slug,
            'description' => $data['description'] ?? $data['name'],
            'photo' => 'lake',
        ]);

        return back()->with('notice', 'Category created successfully.');
    }

    public function updateCategory(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80', Rule::unique('categories', 'name')->ignore($category->id)],
            'slug' => ['required', 'string', 'max:100', Rule::unique('categories', 'slug')->ignore($category->id)],
        ]);
        $category->update(['name' => $data['name'], 'slug' => Str::slug($data['slug']) ?: $category->slug]);

        return back()->with('notice', 'Category updated successfully.');
    }

    public function deleteCategory(Category $category): RedirectResponse
    {
        abort_if($category->stories()->exists(), 422, 'Categories assigned to stories cannot be deleted.');
        $category->delete();

        return back()->with('notice', 'Category deleted successfully.');
    }

    public function importCategories(Request $request): RedirectResponse
    {
        $data = $request->validate(['file' => ['required', 'file', 'mimes:csv,txt', 'max:2048']]);
        $handle = fopen($data['file']->getRealPath(), 'rb');
        abort_unless($handle !== false, 422, 'The category file could not be read.');
        $header = array_map(static fn ($value): string => Str::lower(trim((string) $value)), fgetcsv($handle) ?: []);
        $nameIndex = array_search('name', $header, true);
        $slugIndex = array_search('slug', $header, true);
        abort_unless($nameIndex !== false, 422, 'CSV must include a name column.');
        $imported = 0;
        DB::transaction(function () use ($handle, $nameIndex, $slugIndex, &$imported): void {
            while (($row = fgetcsv($handle)) !== false) {
                $name = trim((string) ($row[$nameIndex] ?? ''));
                if ($name === '') {
                    continue;
                }
                $slug = Str::slug(trim((string) ($slugIndex !== false ? ($row[$slugIndex] ?? '') : $name))) ?: Str::slug($name);
                Category::updateOrCreate(['slug' => $slug], ['name' => $name, 'description' => $name, 'photo' => 'lake']);
                $imported++;
            }
        });
        fclose($handle);

        return back()->with('notice', $imported.' categor'.($imported === 1 ? 'y' : 'ies').' imported successfully.');
    }

    public function exportCategories(): StreamedResponse
    {
        return response()->streamDownload(function (): void {
            $output = fopen('php://output', 'wb');
            fputcsv($output, ['name', 'slug', 'stories']);
            Category::query()->withCount('stories')->orderBy('name')->each(static function (Category $category) use ($output): void {
                fputcsv($output, [$category->name, $category->slug, $category->stories_count]);
            });
            fclose($output);
        }, 'vibestories-categories.csv', ['Content-Type' => 'text/csv']);
    }

    public function testEmail(Request $request): JsonResponse
    {
        try {
            Mail::raw('This is a VibeStories SMTP configuration test.', function ($message) use ($request): void {
                $message->to($request->user()->email)->subject('VibeStories email test');
            });

            $this->audit('settings.email_tested', null, $request);

            return response()->json(['message' => 'Test email sent successfully.']);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json(['message' => 'Email configuration failed. Check the SMTP settings and try again.'], 422);
        }
    }

    public function exportPayments(Request $request): StreamedResponse
    {
        $payments = Payment::with(['user', 'package'])->latest()->get();

        return response()->streamDownload(function () use ($payments): void {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Transaction ID', 'User', 'Package', 'Amount', 'Status', 'Date']);
            foreach ($payments as $payment) {
                fputcsv($out, [$payment->reference, $payment->user?->email, $payment->package?->name, number_format($payment->cents / 100, 2), $payment->status, optional($payment->created_at)->toDateTimeString()]);
            }
            fclose($out);
        }, 'vibestories-payments.csv', ['Content-Type' => 'text/csv']);
    }

    public function exportData(Request $request, string $section): StreamedResponse
    {
        abort_unless(in_array($section, ['stories', 'submissions', 'discover', 'users', 'packages', 'payments'], true), 404);
        $rows = match ($section) {
            'stories' => Story::with('category')->latest()->get()->map(fn (Story $story): array => [$story->id, $story->title, $story->slug, $story->category?->name, $story->status, $story->published_at?->toDateTimeString()]),
            'submissions' => Submission::with('story')->latest()->get()->map(fn (Submission $submission): array => [$submission->id, $submission->story?->id, $submission->story?->title, $submission->status, $submission->review_notes, $submission->created_at?->toDateTimeString()]),
            'discover' => ContactProfile::with('user')->latest()->get()->map(fn (ContactProfile $profile): array => [$profile->id, $profile->user?->email, $profile->display_name, $profile->country, $profile->availability_status, $profile->show_in_directory ? 'yes' : 'no']),
            'users' => User::latest()->get()->map(fn (User $user): array => [$user->id, $user->name, $user->email, $user->phone, $user->status, $user->created_at?->toDateTimeString()]),
            'packages' => PremiumPackage::latest()->get()->map(fn (PremiumPackage $package): array => [$package->id, $package->name, $package->cents, $package->days, $package->active ? 'yes' : 'no', $package->description]),
            'payments' => Payment::with(['user', 'package'])->latest()->get()->map(fn (Payment $payment): array => [$payment->reference, $payment->user?->email, $payment->package?->name, $payment->cents, $payment->status, $payment->created_at?->toDateTimeString()]),
        };
        $headers = match ($section) {
            'stories' => ['ID', 'Title', 'Slug', 'Category', 'Status', 'Published at'],
            'submissions' => ['ID', 'Story ID', 'Story title', 'Status', 'Review notes', 'Submitted at'],
            'discover' => ['ID', 'User email', 'Display name', 'Country', 'Availability', 'Directory visible'],
            'users' => ['ID', 'Name', 'Email', 'Phone', 'Status', 'Joined at'],
            'packages' => ['ID', 'Name', 'Cents', 'Days', 'Active', 'Description'],
            default => ['Transaction ID', 'User email', 'Package', 'Cents', 'Status', 'Date'],
        };

        return response()->streamDownload(function () use ($headers, $rows): void {
            $out = fopen('php://output', 'w');
            fputcsv($out, $headers);
            foreach ($rows as $row) {
                fputcsv($out, $row);
            }
            fclose($out);
        }, 'vibestories-'.$section.'.csv', ['Content-Type' => 'text/csv']);
    }

    public function importData(Request $request, string $section): RedirectResponse
    {
        abort_unless(in_array($section, ['stories', 'submissions', 'discover', 'users', 'packages'], true), 404);
        $request->validate(['file' => ['required', 'file', 'mimes:csv,txt', 'max:5120']]);
        $handle = fopen($request->file('file')->getRealPath(), 'r');
        abort_unless($handle !== false, 422, 'The CSV file could not be opened.');
        $headers = array_map(fn ($header): string => Str::snake(trim((string) $header)), fgetcsv($handle) ?: []);
        $imported = 0;

        DB::transaction(function () use ($handle, $headers, $section, &$imported): void {
            while (($values = fgetcsv($handle)) !== false) {
                $row = array_combine($headers, array_pad($values, count($headers), null));
                if (! is_array($row) || ! filled($row['title'] ?? $row['name'] ?? $row['email'] ?? null)) {
                    continue;
                }
                if ($section === 'stories') {
                    $story = Story::create(['user_id' => auth()->id(), 'title' => $row['title'], 'slug' => Str::slug($row['slug'] ?? $row['title']), 'excerpt' => $row['excerpt'] ?? '', 'body' => $row['body'] ?? '<p>'.e($row['excerpt'] ?? '').'</p>', 'status' => in_array($row['status'] ?? '', ['draft', 'pending', 'published', 'rejected', 'archived'], true) ? $row['status'] : 'draft', 'category_id' => Category::query()->value('id'), 'photo' => 'lake', 'minutes' => 8, 'anonymous' => true]);
                    $imported += (int) $story->exists;
                } elseif ($section === 'users') {
                    $user = User::firstOrCreate(['email' => $row['email']], ['name' => $row['name'] ?? $row['email'], 'phone' => $row['phone'] ?? null, 'password' => Hash::make(Str::random(32)), 'email_verified_at' => now()]);
                    $imported += (int) $user->exists;
                } elseif ($section === 'packages') {
                    $package = PremiumPackage::create(['name' => $row['name'], 'cents' => (int) ($row['cents'] ?? 0), 'days' => filled($row['days'] ?? null) ? (int) $row['days'] : null, 'description' => $row['description'] ?? null, 'active' => ($row['active'] ?? 'yes') !== 'no']);
                    $imported += (int) $package->exists;
                } elseif ($section === 'discover') {
                    $user = User::where('email', $row['user_email'] ?? '')->first();
                    if (! $user) {
                        continue;
                    }
                    $profile = ContactProfile::updateOrCreate(['user_id' => $user->id], ['display_name' => $row['display_name'] ?? $user->name, 'country' => $row['country'] ?? null, 'availability_status' => in_array($row['availability'] ?? '', ['online', 'available', 'offline'], true) ? $row['availability'] : 'offline', 'show_in_directory' => ($row['directory_visible'] ?? 'no') === 'yes']);
                    $imported += (int) $profile->exists;
                } elseif ($section === 'submissions' && filled($row['story_id'] ?? null)) {
                    $submission = Submission::create(['story_id' => (int) $row['story_id'], 'status' => in_array($row['status'] ?? '', ['pending', 'approved', 'rejected', 'needs_changes'], true) ? $row['status'] : 'pending', 'review_notes' => $row['review_notes'] ?? null]);
                    $imported += (int) $submission->exists;
                }
            }
            fclose($handle);
        });
        $this->audit($section.'.imported', null, $request, ['count' => $imported]);

        return back()->with('notice', $imported.' '.$section.' imported successfully.');
    }

    public function panel(Request $request, string $section): View
    {
        abort_unless(array_key_exists($section, self::SECTIONS), 404);
        $search = trim((string) $request->query('q'));
        $data = $this->sectionData($request, $section, $search);

        return view('admin.panel', [
            'section' => $section,
            'meta' => self::SECTIONS[$section],
            'search' => $search,
            ...$data,
        ]);
    }

    public function userDetails(User $user): JsonResponse
    {
        $user->load([
            'profile',
            'userProfile.contacts',
            'userProfile.interests',
            'contactProfile',
            'stories.category',
            'stories.seo',
            'payments.package',
            'purchases.package',
            'purchases.payment',
            'profilePhotos',
        ]);
        $user->loadCount(['followers', 'following']);

        $profile = $user->userProfile;
        $contactProfile = $user->contactProfile;
        $phone = $user->phone ?: $contactProfile?->phone_number;
        $phoneVisible = (bool) ($contactProfile?->phone_enabled);
        $whatsappVisible = (bool) ($contactProfile?->whatsapp_enabled);
        $avatar = $profile?->photo_path
            ? Storage::disk('public')->url($user->userProfile->photo_path)
            : $contactProfile?->profile_image;
        if ($avatar && ! Str::startsWith($avatar, ['http://', 'https://', '/'])) {
            $avatar = asset($avatar);
        }

        $currentPurchase = $user->purchases
            ->sortByDesc('created_at')
            ->first(fn ($purchase): bool => ! $purchase->expires_at || $purchase->expires_at->isFuture());
        $stories = $user->stories->map(fn (Story $story): array => [
            'id' => $story->id,
            'title' => $story->title,
            'category' => $story->category?->name,
            'status' => $story->status,
            'submitted' => optional($story->created_at)->format('M d, Y'),
            'published' => optional($story->published_at)->format('M d, Y'),
            'seo_score' => $story->seo?->score ?? 0,
            'views' => $story->popularity,
            'url' => route('story', $story->slug),
        ])->values();
        $activity = $user->stories
            ->map(fn (Story $story): array => [
                'label' => $story->status === 'published' ? 'Published story' : 'Story updated',
                'detail' => $story->title,
                'date' => optional($story->updated_at)->format('M d, Y H:i'),
            ])
            ->merge($user->payments->map(fn (Payment $payment): array => [
                'label' => 'Payment '.Str::headline($payment->status),
                'detail' => $payment->reference,
                'date' => optional($payment->created_at)->format('M d, Y H:i'),
            ]))
            ->sortByDesc('date')
            ->values();

        return response()->json([
            'account' => [
                'id' => $user->id,
                'name' => $user->name,
                'display_name' => $user->userProfile?->username ?: ($user->profile?->username ?: $user->name),
                'email' => $user->email,
                'phone' => $phoneVisible ? $phone : ($phone ? 'Hidden by member' : null),
                'avatar_url' => $avatar,
                'country' => $user->userProfile?->country ?: $user->contactProfile?->country,
                'country_flag' => CountryFlags::emoji($user->userProfile?->country ?: $user->contactProfile?->country, $user->contactProfile?->country_code),
                'followers' => $user->followers_count,
                'following' => $user->following_count,
                'joined' => optional($user->created_at)->format('M d, Y'),
                'last_login' => optional($user->last_login_at)->format('M d, Y H:i') ?: 'Not recorded',
                'status' => $user->status ?? 'active',
                'verified' => $user->hasVerifiedEmail(),
            ],
            'profile' => [
                'bio' => $user->userProfile?->bio ?: $user->profile?->bio,
                'gender' => $user->userProfile?->gender,
                'age' => $user->userProfile?->age,
                'location' => collect([$user->userProfile?->city_region, $user->userProfile?->country])->filter()->implode(', '),
                'visibility' => $user->userProfile?->profile_visibility ?: 'members',
                'whatsapp' => (bool) $user->contactProfile?->whatsapp_enabled,
                'phone_visible' => $phoneVisible,
                'notifications' => $profile?->notification_preferences ?: [],
                'interests' => $profile?->interests->pluck('name')->values() ?: collect(),
                'gender_preference' => $profile?->gender_preference,
                'available_to_connect' => (bool) $profile?->available_to_connect,
                'show_in_discover' => (bool) $profile?->show_in_discover,
                'profile_completed' => (bool) $profile?->completed,
                'photo_uploaded' => (bool) $profile?->photo_path,
                'contact_methods' => [
                    'whatsapp' => ['visible' => $whatsappVisible, 'value' => $whatsappVisible ? $contactProfile?->whatsapp_number : null],
                    'phone' => ['visible' => $phoneVisible, 'value' => $phoneVisible ? $phone : null],
                ],
            ],
            'stories' => $stories,
            'photos' => $user->profilePhotos->map(fn (ProfilePhoto $photo): array => [
                'id' => $photo->id,
                'url' => route('profile-photo', $photo->id),
                'status' => $photo->moderation_status,
                'primary' => $photo->is_primary,
            ])->values(),
            'payments' => $user->payments->map(fn (Payment $payment): array => [
                'id' => $payment->id,
                'reference' => $payment->reference,
                'package' => $payment->package?->name,
                'amount' => number_format($payment->cents / 100, 2),
                'currency' => $payment->currency ?: 'USD',
                'method' => Str::headline($payment->payment_method ?: 'card'),
                'status' => $payment->status,
                'date' => optional($payment->created_at)->format('M d, Y'),
                'provider_reference' => $payment->provider_reference,
                'invoice' => $payment->invoice_reference,
            ])->values(),
            'subscription' => $currentPurchase ? [
                'id' => $currentPurchase->id,
                'package' => $currentPurchase->package?->name,
                'status' => $currentPurchase->payment?->status === 'paid' ? 'active' : ($currentPurchase->payment?->status ?: 'pending'),
                'started' => optional($currentPurchase->created_at)->format('M d, Y'),
                'expires' => optional($currentPurchase->expires_at)->format('M d, Y') ?: 'No expiry',
            ] : null,
            'activity' => $activity,
        ]);
    }

    public function moderateProfilePhoto(Request $request, ProfilePhoto $photo): JsonResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['approved', 'rejected', 'hidden'])],
            'rejection_reason' => ['nullable', 'string', 'max:500'],
        ]);
        $photo->update([
            'moderation_status' => $data['status'],
            'rejection_reason' => $data['status'] === 'rejected' ? ($data['rejection_reason'] ?? null) : null,
        ]);

        return response()->json(['ok' => true]);
    }

    public function storyDetail(Story $story): View
    {
        $story->load(['category', 'user.profile', 'seo', 'user.userProfile']);
        $story->seo?->updateQuietly(['score' => StorySeo::calculateScore($story)]);

        return view('admin.story-detail', [
            'section' => 'stories',
            'meta' => self::SECTIONS['stories'],
            'story' => $story->fresh('seo'),
        ]);
    }

    public function createStory(): View
    {
        return view('admin.story-create', [
            'section' => 'stories',
            'meta' => self::SECTIONS['stories'],
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function storyData(Story $story): JsonResponse
    {
        $story->load(['seo', 'category', 'user']);

        return response()->json([
            'title' => $story->title,
            'slug' => $story->slug,
            'category_id' => $story->category_id,
            'alias' => $story->alias,
            'excerpt' => $story->excerpt,
            'body' => $story->body,
            'status' => $story->status,
            'published_at' => $story->published_at?->format('Y-m-d\\TH:i'),
            'premium' => $story->premium,
            'anonymous' => $story->anonymous,
            'seo_title' => $story->seo?->seo_title,
            'meta_description' => $story->seo?->description,
            'keyword' => $story->seo?->keyword,
            'secondary' => $story->seo?->secondary,
            'canonical_url' => $story->seo?->canonical_url,
            'og_title' => $story->seo?->og_title,
            'og_description' => $story->seo?->og_description,
            'og_image' => $story->seo?->og_image,
            'twitter_title' => $story->seo?->twitter_title,
            'twitter_description' => $story->seo?->twitter_description,
            'twitter_image' => $story->seo?->twitter_image,
            'robots' => $story->seo?->robots ?: 'index,follow',
            'schema_type' => $story->seo?->schema_type ?: 'Article',
            'image_alt' => $story->seo?->image_alt ?: $story->title,
            'sitemap_included' => $story->seo?->sitemap_included ?? true,
        ]);
    }

    public function submissionData(Submission $submission): JsonResponse
    {
        $submission->load(['story.category']);

        return response()->json([
            'submission_title' => $submission->story?->title,
            'submission_author' => $submission->story?->byline,
            'submission_category' => $submission->story?->category?->name,
            'submission_created_at' => $submission->created_at?->format('Y-m-d\\TH:i'),
            'submission_excerpt' => $submission->story?->excerpt,
            'submission_body' => $submission->story?->body,
            'status' => $submission->status,
            'review_notes' => $submission->review_notes,
        ]);
    }

    public function mutate(Request $request, string $section, ?int $id = null): RedirectResponse
    {
        abort_unless(array_key_exists($section, self::SECTIONS), 404);
        $validated = match ($section) {
            'stories' => $request->validate(['title' => 'required|string|max:180', 'slug' => 'nullable|string|max:190', 'category_id' => 'nullable|exists:categories,id', 'excerpt' => 'nullable|string|max:500', 'body' => 'nullable|string', 'status' => 'nullable|in:draft,pending,published,rejected,archived', 'published_at' => 'nullable|date', 'premium' => 'nullable|boolean', 'anonymous' => 'nullable|boolean', 'alias' => 'nullable|string|max:120', 'seo_title' => 'nullable|string|max:180', 'meta_description' => 'nullable|string|max:320', 'keyword' => 'nullable|string|max:120', 'secondary' => 'nullable|string|max:255', 'canonical_url' => 'nullable|url|max:255', 'og_title' => 'nullable|string|max:180', 'og_description' => 'nullable|string|max:320', 'og_image' => 'nullable|string|max:255', 'twitter_title' => 'nullable|string|max:180', 'twitter_description' => 'nullable|string|max:320', 'twitter_image' => 'nullable|string|max:255', 'robots' => ['nullable', Rule::in(['index,follow', 'noindex,nofollow', 'noindex,follow', 'index,nofollow'])], 'schema_type' => 'nullable|string|max:80', 'sitemap_included' => 'nullable|boolean', 'image_alt' => 'nullable|string|max:255']),
            'submissions' => $request->validate(['status' => 'required|in:pending,approved,rejected,needs_changes', 'review_notes' => 'nullable|string|max:1000']),
            'discover' => $request->validate(['display_name' => 'required|string|max:120', 'bio' => 'nullable|string|max:500', 'country' => 'required|string|max:60', 'whatsapp_enabled' => 'nullable|boolean', 'phone_enabled' => 'nullable|boolean', 'show_in_directory' => 'nullable|boolean', 'availability_status' => 'required|in:online,available,offline']),
            'users' => $request->validate(['name' => 'required|string|max:120', 'email' => ['required', 'email', 'max:190', Rule::unique('users', 'email')->ignore($id)], 'phone' => 'nullable|string|max:40', 'password' => [$id ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'], 'status' => 'nullable|in:active,suspended,banned']),
            'packages' => $request->validate(['name' => 'required|string|max:80', 'cents' => 'required|integer|min:0', 'days' => 'nullable|integer|min:1', 'description' => 'nullable|string|max:500', 'benefits' => 'nullable|array', 'active' => 'nullable|boolean', 'popular' => 'nullable|boolean', 'feature_ids' => 'nullable|array', 'feature_ids.*' => 'integer|exists:package_features,id', 'feature_limits' => 'nullable|array', 'feature_limits.*' => 'nullable|integer|min:0', 'feature_unlimited' => 'nullable|array', 'feature_unlimited.*' => 'nullable|boolean']),
            'payments' => $request->validate(['status' => 'required|in:pending,paid,failed,refunded,declined']),
            'seo' => $request->validate(['seo_title' => 'required|string|max:180', 'meta_description' => 'required|string|max:320', 'keyword' => 'nullable|string|max:120']),
            'settings' => $request->validate(['name' => 'required|string|max:120', 'value' => 'nullable|string|max:5000']),
            default => [],
        };

        if ($section === 'stories') {
            $validated['slug'] = filled($validated['slug'] ?? null) ? Str::slug($validated['slug']) : Str::slug($validated['title']);
            $story = $id ? Story::findOrFail($id) : new Story(['user_id' => auth()->id(), 'slug' => Str::slug($validated['title']), 'photo' => 'lake', 'minutes' => 8, 'anonymous' => true]);
            $validated['excerpt'] = $validated['excerpt'] ?? 'A new VibeStories story ready for editorial review.';
            $validated['body'] = $validated['body'] ?? '<p>'.$validated['excerpt'].'</p>';
            $validated['status'] = $validated['status'] ?? 'draft';
            $publishedAt = $validated['status'] === 'published' ? ($validated['published_at'] ?? now()) : null;
            $story->fill(array_intersect_key($validated, array_flip(['title', 'slug', 'category_id', 'excerpt', 'body', 'status', 'premium', 'anonymous', 'alias'])) + ['published_at' => $publishedAt]);
            $story->category_id = $validated['category_id'] ?? Category::query()->value('id');
            $story->save();
            if (array_key_exists('seo_title', $validated) || array_key_exists('meta_description', $validated) || array_key_exists('keyword', $validated)) {
                $seoAttributes = [
                    'seo_title' => $validated['seo_title'] ?? $story->title,
                    'description' => $validated['meta_description'] ?? $story->excerpt,
                    'keyword' => $validated['keyword'] ?? null,
                    'secondary' => $validated['secondary'] ?? null,
                    'canonical_url' => $validated['canonical_url'] ?? url('/stories/'.$story->slug),
                    'og_title' => $validated['og_title'] ?? $story->title,
                    'og_description' => $validated['og_description'] ?? $story->excerpt,
                    'og_image' => $validated['og_image'] ?? null,
                    'twitter_title' => $validated['twitter_title'] ?? $story->title,
                    'twitter_description' => $validated['twitter_description'] ?? $story->excerpt,
                    'twitter_image' => $validated['twitter_image'] ?? null,
                    'robots' => $validated['robots'] ?? 'index,follow',
                    'schema_type' => $validated['schema_type'] ?? 'Article',
                    'sitemap_included' => $validated['sitemap_included'] ?? true,
                    'image_alt' => $validated['image_alt'] ?? $story->title,
                ];
                $seo = $story->seo()->updateOrCreate([], $seoAttributes);
                $seo->updateQuietly(['score' => StorySeo::calculateScore($story->fresh(), $seoAttributes)]);
            }
            $this->audit('story.updated', $story, $request);
        } elseif ($section === 'submissions') {
            $submission = Submission::with('story')->findOrFail($id);
            $submission->update(['status' => $validated['status'], 'review_notes' => $validated['review_notes'] ?? null]);
            if ($submission->story) {
                $submission->story->update(['status' => $validated['status'] === 'approved' ? 'published' : ($validated['status'] === 'rejected' ? 'rejected' : 'pending'), 'published_at' => $validated['status'] === 'approved' ? now() : null]);
            }
            $this->audit('submission.reviewed', $submission, $request);
        } elseif ($section === 'discover') {
            $profile = ContactProfile::findOrFail($id);
            $profile->update($validated);
            $this->audit('directory.updated', $profile, $request);
        } elseif ($section === 'users') {
            $user = $id ? User::findOrFail($id) : new User;
            if (! filled($validated['password'] ?? null)) {
                unset($validated['password']);
            }
            $user->fill($validated);
            if (! $id) {
                $user->email_verified_at = now();
            }
            $user->save();
            $this->audit($id ? 'user.updated' : 'user.created', $user, $request);
        } elseif ($section === 'packages') {
            $featureIds = $validated['feature_ids'] ?? [];
            $featureLimits = $validated['feature_limits'] ?? [];
            $featureUnlimited = $validated['feature_unlimited'] ?? [];
            unset($validated['feature_ids'], $validated['feature_limits'], $validated['feature_unlimited']);
            $package = PremiumPackage::updateOrCreate(['id' => $id], $validated);
            $package->features()->sync(collect($featureIds)->mapWithKeys(fn (int|string $featureId): array => [(int) $featureId => ['enabled' => true, 'limit_value' => ! empty($featureUnlimited[$featureId]) ? null : ($featureLimits[$featureId] ?? null)]])->all());
            $this->audit($id ? 'package.updated' : 'package.created', $package, $request);
        } elseif ($section === 'payments') {
            $payment = Payment::findOrFail($id);
            $payment->update(['status' => $validated['status']]);
            $this->audit('payment.status_updated', $payment, $request, ['status' => $validated['status']]);
        } elseif ($section === 'seo') {
            $story = Story::findOrFail($id);
            $seo = $story->seo()->updateOrCreate([], ['seo_title' => $validated['seo_title'], 'description' => $validated['meta_description'], 'keyword' => $validated['keyword'] ?? null]);
            $seo->updateQuietly(['score' => StorySeo::calculateScore($story->fresh(), $seo->toArray())]);
            $this->audit('story.seo_updated', $story, $request);
        } elseif ($section === 'settings') {
            SiteSetting::updateOrCreate(['name' => $validated['name']], ['value' => $validated['value'] ?? '']);
            $this->audit('setting.updated', null, $request, ['name' => $validated['name']]);
        }

        return back()->with('notice', Str::headline($section).' updated successfully.');
    }

    public function destroy(string $section, int $id): RedirectResponse
    {
        abort_unless(in_array($section, ['stories', 'discover', 'users', 'packages', 'submissions'], true), 404);
        $model = match ($section) {
            'stories' => Story::findOrFail($id),
            'discover' => ContactProfile::findOrFail($id),
            'users' => User::findOrFail($id),
            'packages' => PremiumPackage::findOrFail($id),
            'submissions' => Submission::findOrFail($id),
        };
        $model->delete();
        $this->audit(Str::singular($section).'.deleted', $model, request());

        return back()->with('notice', Str::headline($section).' deleted successfully.');
    }

    public function action(Request $request, string $section, int $id, string $action): RedirectResponse
    {
        abort_unless(in_array($action, ['publish', 'unpublish', 'archive', 'premium', 'free', 'approve', 'reject', 'changes', 'show', 'hide', 'suspend', 'unsuspend', 'ban', 'restore', 'verify', 'unverify', 'refund'], true), 404);
        if ($section === 'stories') {
            $story = Story::findOrFail($id);
            if ($action === 'publish') {
                $story->update(['status' => 'published', 'published_at' => now()]);
            }
            if ($action === 'unpublish') {
                $story->update(['status' => 'draft', 'published_at' => null]);
            }
            if ($action === 'archive') {
                $story->update(['status' => 'archived', 'published_at' => null]);
            }
            if ($action === 'premium') {
                $story->update(['premium' => true]);
            }
            if ($action === 'free') {
                $story->update(['premium' => false]);
            }
        } elseif ($section === 'submissions') {
            $submission = Submission::with('story')->findOrFail($id);
            $status = $action === 'approve' ? 'approved' : ($action === 'reject' ? 'rejected' : 'needs_changes');
            $submission->update(['status' => $status]);
            $submission->story?->update(['status' => $status === 'approved' ? 'published' : ($status === 'rejected' ? 'rejected' : 'pending'), 'published_at' => $status === 'approved' ? now() : null]);
        } elseif ($section === 'discover') {
            $profile = ContactProfile::findOrFail($id);
            if ($action === 'show' || $action === 'hide') {
                $profile->update(['show_in_directory' => $action === 'show']);
            }
            if ($action === 'online') {
                $profile->update(['availability_status' => 'online']);
            }
        } elseif ($section === 'users') {
            $user = User::findOrFail($id);
            if (in_array($action, ['verify', 'unverify'], true)) {
                $user->update(['email_verified_at' => $action === 'verify' ? now() : null]);
            } else {
                $user->update(['status' => match ($action) {
                    'suspend' => 'suspended', 'ban' => 'banned', 'restore', 'unsuspend' => 'active', default => 'active'
                }]);
            }
        } elseif ($section === 'payments' && $action === 'refund') {
            Payment::findOrFail($id)->update(['status' => 'refunded']);
        }

        $this->audit($section.'.'.$action, null, $request, ['id' => $id]);

        return back()->with('notice', Str::headline($action).' completed successfully.');
    }

    public function bulk(Request $request, string $section): RedirectResponse
    {
        abort_unless(in_array($section, ['stories', 'submissions', 'discover', 'users', 'packages'], true), 404);
        $data = $request->validate(['ids' => 'required|array|min:1', 'ids.*' => 'integer', 'action' => 'required|string|max:40']);
        $ids = $data['ids'];
        $action = $data['action'];
        if ($section === 'stories') {
            $query = Story::whereIn('id', $ids);
            match ($action) {
                'publish' => $query->update(['status' => 'published', 'published_at' => now()]), 'draft' => $query->update(['status' => 'draft', 'published_at' => null]), 'premium' => $query->update(['premium' => true]), 'free' => $query->update(['premium' => false]), 'delete' => $query->delete(), default => null
            };
        } elseif ($section === 'submissions') {
            $status = $action === 'approve' ? 'approved' : ($action === 'reject' ? 'rejected' : 'needs_changes');
            Submission::whereIn('id', $ids)->update(['status' => $status]);
        } elseif ($section === 'users') {
            User::whereIn('id', $ids)->update(['status' => match ($action) {
                'suspend' => 'suspended', 'ban' => 'banned', 'restore', 'unsuspend' => 'active', default => 'active'
            }]);
        } elseif ($section === 'discover') {
            if (in_array($action, ['show', 'hide'], true)) {
                ContactProfile::whereIn('id', $ids)->update(['show_in_directory' => $action === 'show']);
            }
            if ($action === 'delete') {
                ContactProfile::whereIn('id', $ids)->delete();
            }
        } elseif ($section === 'packages') {
            if ($action === 'delete') {
                PremiumPackage::whereIn('id', $ids)->delete();
            }
        }

        $this->audit($section.'.bulk_'.$action, null, $request, ['ids' => $ids]);

        return back()->with('notice', 'Bulk action completed.');
    }

    private function audit(string $action, ?Model $model, Request $request, array $metadata = []): void
    {
        AdminAuditLog::create([
            'admin_id' => $request->user()->id,
            'action' => $action,
            'auditable_type' => $model ? $model::class : null,
            'auditable_id' => $model?->getKey(),
            'metadata' => $metadata,
            'ip_address' => $request->ip(),
        ]);
    }

    private function seoData(Request $request, string $search, int $perPage): array
    {
        $rows = Story::with('seo')
            ->whereHas('seo')
            ->when($search, fn ($query) => $query->where('title', 'like', "%{$search}%"))
            ->when($request->query('indexing') === 'noindex', fn ($query) => $query->whereHas('seo', fn ($seo) => $seo->where('robots', 'like', 'noindex%')))
            ->when($request->query('score') === 'low', fn ($query) => $query->whereHas('seo', fn ($seo) => $seo->where('score', '<', 60)))
            ->when($request->query('score') === 'high', fn ($query) => $query->whereHas('seo', fn ($seo) => $seo->where('score', '>=', 80)))
            ->latest('updated_at')
            ->paginate($perPage)
            ->withQueryString();

        $rows->getCollection()->each(function (Story $story): void {
            if (! $story->seo) {
                return;
            }
            $score = StorySeo::calculateScore($story);
            if ($story->seo->score !== $score) {
                $story->seo->updateQuietly(['score' => $score]);
                $story->seo->score = $score;
            }
        });

        $scores = StorySeo::query()->select(['score', 'robots'])->get();
        $average = (int) round($scores->avg('score') ?: 0);
        $indexed = $scores->filter(fn (StorySeo $seo): bool => ! Str::startsWith((string) $seo->robots, 'noindex'))->count();
        $count = $scores->count();

        return [
            'rows' => $rows,
            'settings' => SiteSetting::query()->whereIn('name', ['seo_site_title', 'seo_canonical_domain', 'seo_default_description', 'seo_default_keywords', 'seo_robots', 'seo_sitemap_enabled', 'seo_og_title', 'seo_og_description', 'seo_og_image', 'seo_twitter_title', 'seo_twitter_description', 'seo_twitter_image', 'seo_schema', 'seo_google_verification', 'seo_bing_verification', 'seo_analytics_id'])->get(),
            'seoStats' => [
                'overall' => $average,
                'technical' => $count ? (int) round($scores->avg(fn (StorySeo $seo): int => filled($seo->canonical_url) ? 100 : 50)) : 0,
                'content' => $average,
                'social' => $count ? (int) round($scores->avg(fn (StorySeo $seo): int => filled($seo->og_title) && filled($seo->og_description) ? 100 : 40)) : 0,
                'indexing' => $count ? (int) round($indexed / $count * 100) : 0,
                'total' => $count,
                'attention' => $scores->where('score', '<', 60)->count(),
                'excellent' => $scores->where('score', '>=', 80)->count(),
            ],
        ];
    }

    private function sectionData(Request $request, string $section, string $search): array
    {
        if ($section === 'overview') {
            $paidRevenue = Payment::query()->where('status', 'paid')->sum('cents');
            $successfulPayments = Payment::query()->where('status', 'paid')->count();
            $failedPayments = Payment::query()->whereIn('status', ['failed', 'declined'])->count();
            $refunds = Payment::query()->where('status', 'refunded')->count();
            $analyticsSince = now()->subDays(30);
            $analytics = AnalyticsEvent::query()->where('created_at', '>=', $analyticsSince);

            return [
                'metrics' => [
                    ['Total Revenue', '$'.number_format($paidRevenue / 100, 2), '', 'CreditCard', 'gold'],
                    ['Premium Members', number_format(User::query()->whereHas('purchases')->count()), '', 'Crown', 'pink'],
                    ['Total Stories', number_format(Story::count()), '', 'BookOpen', 'gold'],
                    ['Pending Reviews', number_format(Submission::where('status', 'pending')->count()), '', 'Inbox', 'pink'],
                    ['Profile Impressions', number_format((clone $analytics)->where('event_type', 'profile_view')->count()), '', 'Eye', 'pink'],
                    ['Unique Visitors', number_format((clone $analytics)->where('event_type', 'page_view')->distinct('session_id')->count('session_id')), '', 'UsersRound', 'gold'],
                ],
                'paymentSummary' => [
                    'revenue' => $paidRevenue,
                    'successful' => $successfulPayments,
                    'failed' => $failedPayments,
                    'refunds' => $refunds,
                ],
                'adminCategories' => Category::query()->withCount('stories')->orderBy('name')->get(),
                'recentStories' => Story::with('category')->latest('updated_at')->take(6)->get(),
                'recentPayments' => Payment::with(['user', 'package'])->latest()->take(6)->get(),
                'recentUsers' => User::latest()->take(5)->get(),
                'recentReports' => [],
            ];
        }

        $perPage = min(max((int) $request->integer('per_page', 8), 5), 25);

        return match ($section) {
            'stories' => ['rows' => Story::with(['category', 'user', 'seo'])->when($search, fn ($q) => $q->where(fn ($query) => $query->where('title', 'like', "%{$search}%")->orWhere('slug', 'like', "%{$search}%")->orWhere('alias', 'like', "%{$search}%")))->when($request->query('status'), fn ($q, $status) => $q->where('status', $status))->when($request->query('category'), fn ($q, $category) => $q->where('category_id', $category))->orderBy(...match ($request->query('sort')) {
                'oldest' => ['created_at', 'asc'], 'title' => ['title', 'asc'], default => ['updated_at', 'desc']
            })->paginate($perPage)->withQueryString()],
            'submissions' => ['rows' => Submission::with(['story.category', 'story.user'])->when($request->query('status'), fn ($q, $status) => $q->where('status', $status))->latest()->paginate($perPage)->withQueryString()],
            'discover' => ['rows' => ContactProfile::with('user')->when($search, fn ($q) => $q->where(fn ($query) => $query->where('display_name', 'like', "%{$search}%")->orWhere('country', 'like', "%{$search}%")))->when($request->query('visibility') === 'hidden', fn ($q) => $q->where('show_in_directory', false))->when($request->query('method') === 'whatsapp', fn ($q) => $q->where('whatsapp_enabled', true))->when($request->query('method') === 'phone', fn ($q) => $q->where('phone_enabled', true))->when($request->query('online') === 'online', fn ($q) => $q->where('availability_status', 'online'))->latest('updated_at')->paginate($perPage)->withQueryString()],
            'users' => ['rows' => User::with(['profile', 'userProfile', 'contactProfile'])->withCount('stories')->when($search, fn ($q) => $q->where(fn ($query) => $query->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%")))->when($request->query('status'), fn ($q, $status) => $q->where('status', $status))->latest()->paginate($perPage)->withQueryString()],
            'packages' => ['rows' => PremiumPackage::with(['features'])->withCount('purchases')->latest()->paginate($perPage)->withQueryString(), 'features' => PackageFeature::where('enabled', true)->orderBy('sort_order')->get()],
            'payments' => ['rows' => Payment::with(['user', 'package'])->when($search, fn ($q) => $q->where(fn ($query) => $query->where('reference', 'like', "%{$search}%")->orWhere('provider_reference', 'like', "%{$search}%")))->when($request->query('status'), fn ($q, $status) => $q->where('status', $status))->latest()->paginate($perPage)->withQueryString()],
            'seo' => $this->seoData($request, $search, $perPage),
            'reports' => (function () use ($request): array {
                $since = now()->subDays(max(1, min(365, (int) $request->query('range', 30))));
                $published = Story::where('status', 'published')->where('created_at', '>=', $since)->count();
                $users = User::where('created_at', '>=', $since)->count();
                $revenue = Payment::where('status', 'paid')->where('created_at', '>=', $since)->sum('cents');

                return [
                    'rows' => collect(),
                    'reportMetrics' => [['Total reads', number_format(Story::where('created_at', '>=', $since)->sum('popularity')), 'BookOpen'], ['Published stories', $published, 'Layers'], ['New users', $users, 'Users'], ['Revenue', '$'.number_format($revenue / 100, 2), 'CreditCard']],
                    'reportCategories' => Category::withCount('stories')->withSum('stories', 'popularity')->orderByDesc('stories_sum_popularity')->get(),
                    'totalReads' => Story::where('created_at', '>=', $since)->sum('popularity'),
                ];
            })(),
            'settings' => ['settings' => SiteSetting::query()->orderBy('name')->get(), 'categories' => Category::query()->withCount('stories')->orderBy('name')->get()],
            default => [],
        };
    }
}
