<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class GuestController extends Controller
{
    public function createGuest(Request $request)
    {
        // Generate device ID from fingerprint
        $deviceId = $request->input('device_id') ?? $this->generateDeviceId($request);
        
        // Check if device is banned
        if ($this->isDeviceBanned($deviceId)) {
            return response()->json([
                'error' => 'This device has been banned.',
            ], 403);
        }

        // Create guest session
        $guestToken = Str::random(60);
        Cache::put("guest:{$guestToken}", [
            'device_id' => $deviceId,
            'created_at' => now(),
        ], now()->addDays(7));

        return response()->json([
            'guest_token' => $guestToken,
            'device_id' => $deviceId,
        ]);
    }

    public function banDevice(Request $request)
    {
        $deviceId = $request->input('device_id');
        
        if (!$deviceId) {
            return response()->json(['error' => 'Device ID required'], 400);
        }

        // Ban device
        Cache::put("banned_device:{$deviceId}", true, now()->addYears(10));

        return response()->json(['message' => 'Device banned successfully']);
    }

    private function generateDeviceId(Request $request): string
    {
        // Generate device fingerprint from various request attributes
        $fingerprint = implode('|', [
            $request->ip(),
            $request->userAgent(),
            $request->header('Accept-Language'),
        ]);

        return hash('sha256', $fingerprint);
    }

    private function isDeviceBanned(string $deviceId): bool
    {
        return Cache::has("banned_device:{$deviceId}");
    }
}

