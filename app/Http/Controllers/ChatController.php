<?php

namespace App\Http\Controllers;

use App\Models\ContactBlock;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\PremiumPackage;
use App\Models\User;
use App\Models\UserPurchase;
use App\Support\CountryFlags;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ChatController extends Controller
{
    public function index(Request $request): View
    {
        $payload = $this->inbox($request)->getData(true);

        return view('messages', ['title' => 'Messages', 'conversations' => $payload['conversations'] ?? [], 'chatAllowed' => $payload['allowed'] ?? false]);
    }

    public function show(User $user): View|RedirectResponse
    {
        $this->authorizeConversation($user);

        return view('chat', [
            'title' => 'Chat with '.($user->contactProfile?->display_name ?: $user->name),
            'chatUser' => $user->load('contactProfile'),
            'chatAllowed' => $this->chatAllowed(),
        ]);
    }

    public function inbox(Request $request): JsonResponse
    {
        if (! $this->chatAllowed()) {
            return response()->json([
                'allowed' => false,
                'upgrade_url' => route('premium'),
                'conversations' => [],
                'unread_count' => 0,
            ]);
        }

        $userId = (int) $request->user()->id;
        $conversations = Conversation::query()
            ->where(fn ($query) => $query->where('user_one_id', $userId)->orWhere('user_two_id', $userId))
            ->with(['userOne.contactProfile', 'userTwo.contactProfile'])
            ->latest('last_message_at')
            ->limit(30)
            ->get()
            ->filter(function (Conversation $conversation) use ($userId): bool {
                $otherId = $conversation->user_one_id === $userId ? $conversation->user_two_id : $conversation->user_one_id;

                return ! ContactBlock::where(fn ($query) => $query
                    ->where(fn ($nested) => $nested->where('blocker_id', $userId)->where('blocked_id', $otherId))
                    ->orWhere(fn ($nested) => $nested->where('blocker_id', $otherId)->where('blocked_id', $userId)))
                    ->exists();
            })
            ->map(function (Conversation $conversation) use ($userId): array {
                $other = $conversation->user_one_id === $userId ? $conversation->userTwo : $conversation->userOne;
                $latest = $conversation->messages()->latest('id')->first();
                $unread = $conversation->messages()->where('sender_id', '!=', $userId)->whereNull('read_at')->count();
                $name = $other?->contactProfile?->display_name ?: $other?->name ?: 'VibeStories member';

                return [
                    'id' => $conversation->id,
                    'user_id' => $other?->id,
                    'name' => $name,
                    'initial' => mb_strtoupper(mb_substr($name, 0, 1)),
                    'avatar' => $other?->contactProfile?->profile_image ? asset($other->contactProfile->profile_image) : null,
                    'country' => $other?->contactProfile?->country,
                    'country_flag' => CountryFlags::emoji($other?->contactProfile?->country, $other?->contactProfile?->country_code),
                    'online' => $other?->contactProfile?->availability_status === 'online',
                    'preview' => $latest?->body ?: 'Start a conversation',
                    'timestamp' => $latest?->created_at?->diffForHumans(short: true),
                    'unread' => $unread,
                    'url' => $other?->id ? route('chat.show', $other->id) : route('profile'),
                ];
            })
            ->values();

        return response()->json([
            'allowed' => true,
            'conversations' => $conversations,
            'unread_count' => $conversations->sum('unread'),
        ]);
    }

    public function messages(Request $request, User $user): JsonResponse
    {
        $this->authorizeConversation($user);
        $conversation = $this->conversationFor($user);
        $messages = $conversation->messages()->with('sender')->latest('id')->paginate(40)->through(fn (Message $message): array => [
            'id' => $message->id,
            'body' => $message->body,
            'sender_id' => $message->sender_id,
            'mine' => $message->sender_id === $request->user()->id,
            'created_at' => $message->created_at?->toIso8601String(),
            'read_at' => $message->read_at?->toIso8601String(),
        ]);

        return response()->json(['messages' => array_reverse($messages->items()), 'next_page' => $messages->nextPageUrl()]);
    }

    public function send(Request $request, User $user): JsonResponse
    {
        $this->authorizeConversation($user);
        abort_unless($this->chatAllowed(), 402, 'Upgrade your package to send messages.');
        $data = $request->validate(['body' => 'required|string|max:2000']);
        $conversation = $this->conversationFor($user);
        $message = DB::transaction(function () use ($conversation, $request, $data): Message {
            $message = $conversation->messages()->create([
                'sender_id' => $request->user()->id,
                'body' => trim($data['body']),
                'delivered_at' => now(),
            ]);
            $conversation->update(['last_message_at' => $message->created_at]);

            return $message;
        });

        return response()->json(['message' => [
            'id' => $message->id,
            'body' => $message->body,
            'sender_id' => $message->sender_id,
            'mine' => true,
            'created_at' => $message->created_at?->toIso8601String(),
            'read_at' => null,
        ]], 201);
    }

    public function read(Request $request, User $user): JsonResponse
    {
        $this->authorizeConversation($user);
        $conversation = $this->conversationFor($user);
        $conversation->messages()->where('sender_id', '!=', $request->user()->id)->whereNull('read_at')->update(['read_at' => now()]);

        return response()->json(['ok' => true]);
    }

    private function authorizeConversation(User $user): void
    {
        abort_if($user->id === auth()->id(), 404);
        abort_if(in_array($user->status ?? 'active', ['suspended', 'banned'], true), 404);
        abort_if(ContactBlock::where(fn ($query) => $query->where('blocker_id', auth()->id())->where('blocked_id', $user->id)->orWhere(fn ($nested) => $nested->where('blocker_id', $user->id)->where('blocked_id', auth()->id())))->exists(), 403, 'This conversation is unavailable.');
    }

    private function conversationFor(User $user): Conversation
    {
        $first = min((int) auth()->id(), (int) $user->id);
        $second = max((int) auth()->id(), (int) $user->id);

        return Conversation::firstOrCreate(['user_one_id' => $first, 'user_two_id' => $second]);
    }

    private function chatAllowed(): bool
    {
        $hasRestrictedPackages = PremiumPackage::query()
            ->where('active', true)
            ->whereHas('features', fn ($query) => $query
                ->where('package_features.key', 'live_chat')
                ->where('package_features.enabled', true)
                ->where('package_feature_assignments.enabled', true))
            ->exists();

        return ! $hasRestrictedPackages || UserPurchase::current(auth()->id()) !== null;
    }
}
