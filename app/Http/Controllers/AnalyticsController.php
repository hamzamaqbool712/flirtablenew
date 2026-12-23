<?php

namespace App\Http\Controllers;

use App\Models\AnalyticsEvent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'event_type' => 'required|string|max:60',
            'profile_user_id' => 'nullable|integer|exists:users,id',
            'story_id' => 'nullable|integer|exists:stories,id',
            'source' => 'nullable|string|max:120',
        ]);

        AnalyticsEvent::create($data + [
            'user_id' => $request->user()?->id,
            'session_id' => $request->session()->getId(),
            'device' => $this->device($request->userAgent()),
            'country' => $request->header('CF-IPCountry') ?: $request->header('X-Country'),
            'country_code' => strtoupper((string) ($request->header('CF-IPCountry') ?: '')),
            'ip_address' => $request->ip(),
        ]);

        return response()->json(['ok' => true], 201);
    }

    private function device(?string $userAgent): string
    {
        return match (true) {
            blank($userAgent) => 'unknown',
            preg_match('/mobile|android|iphone/i', $userAgent) === 1 => 'mobile',
            preg_match('/tablet|ipad/i', $userAgent) === 1 => 'tablet',
            default => 'desktop',
        };
    }
}
