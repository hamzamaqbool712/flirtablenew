<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $notifications = $user->notifications()->latest()->limit(30)->get();

        return response()->json([
            'notifications' => $notifications->map(fn ($notification): array => [
                'id' => $notification->id,
                'title' => data_get($notification->data, 'title', data_get($notification->data, 'message', 'New notification')),
                'message' => data_get($notification->data, 'message', ''),
                'type' => data_get($notification->data, 'type', 'general'),
                'icon' => data_get($notification->data, 'icon', 'bell'),
                'url' => data_get($notification->data, 'url'),
                'unread' => $notification->read_at === null,
                'created_at' => $notification->created_at?->diffForHumans(),
            ])->values(),
            'unread_count' => $user->unreadNotifications()->count(),
        ]);
    }

    public function read(Request $request, string $notification): JsonResponse
    {
        $request->user()->notifications()->whereKey($notification)->update(['read_at' => now()]);

        return response()->json(['ok' => true]);
    }

    public function readAll(Request $request): JsonResponse
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return response()->json(['ok' => true]);
    }
}
