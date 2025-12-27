<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessMatchQueue;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Cache;

class MatchController extends Controller
{
    public function findMatch(Request $request)
    {
        $user = $request->user();
        
        // Check daily usage limit for free users
        if (!$user->is_premium) {
            $dailyUsage = $this->getDailyUsage($user->id);
            if ($dailyUsage >= 90) {
                return response()->json([
                    'error' => 'Daily limit reached. Upgrade to premium for unlimited time.',
                    'daily_usage' => $dailyUsage,
                ], 403);
            }
        }

        $interests = $user->interests ?? [];
        $gender = $user->gender;
        $mode = $user->mode_preference;
        $country = $user->country;

        // Dispatch job to process matching
        ProcessMatchQueue::dispatch($user->id, $interests, $gender, $mode, $country);

        return response()->json([
            'message' => 'Searching for match...',
            'status' => 'searching',
        ]);
    }

    public function getMatchStatus(Request $request)
    {
        $user = $request->user();
        $matchData = Redis::get("match:{$user->id}");

        if ($matchData) {
            return response()->json([
                'status' => 'matched',
                'match' => json_decode($matchData, true),
            ]);
        }

        return response()->json([
            'status' => 'searching',
        ]);
    }

    public function disconnect(Request $request)
    {
        $user = $request->user();
        $matchKey = "match:{$user->id}";
        $matchData = Redis::get($matchKey);

        if ($matchData) {
            $match = json_decode($matchData, true);
            $otherUserId = $match['user_id'] ?? null;

            // Remove match from both users
            Redis::del($matchKey);
            if ($otherUserId) {
                Redis::del("match:{$otherUserId}");
            }
        }

        return response()->json(['message' => 'Disconnected successfully']);
    }

    private function getDailyUsage($userId): float
    {
        $cacheKey = "daily_usage:{$userId}:" . date('Y-m-d');
        $usage = Cache::get($cacheKey, 0);
        
        // Sync from Redis if available
        $redisUsage = Redis::get($cacheKey);
        if ($redisUsage) {
            $usage = (float) $redisUsage;
            Cache::put($cacheKey, $usage, now()->addDay());
        }
        
        return $usage;
    }

    public function updateDailyUsage(Request $request)
    {
        $user = $request->user();
        
        if ($user->is_premium) {
            return response()->json(['message' => 'Premium users have unlimited time']);
        }

        $minutes = $request->input('minutes', 0);
        $cacheKey = "daily_usage:{$user->id}:" . date('Y-m-d');
        
        // Store in Redis (primary)
        $currentUsage = (float) Redis::get($cacheKey) ?? 0;
        $newUsage = $currentUsage + $minutes;
        Redis::setex($cacheKey, 86400, $newUsage); // 24 hours
        
        // Sync to cache every 5 minutes (handled by background job)
        Cache::put($cacheKey, $newUsage, now()->addMinutes(5));

        return response()->json([
            'daily_usage' => $newUsage,
            'limit' => 90,
            'remaining' => max(0, 90 - $newUsage),
        ]);
    }
}
