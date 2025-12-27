<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;

class PremiumController extends Controller
{
    public function getPlans()
    {
        return response()->json([
            'plans' => [
                [
                    'id' => 'daily',
                    'name' => 'ChatRoll Gold (Daily)',
                    'price' => 5,
                    'currency' => 'INR',
                    'duration' => '1 day',
                    'features' => [
                        'Infinite time (no 90-min cap)',
                        'Location Filter',
                        'Gender Filter',
                        'Gold border around video feed',
                    ],
                ],
            ],
        ]);
    }

    public function subscribe(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|in:daily,monthly,yearly',
        ]);

        $user = $request->user();
        $plan = $request->plan_id;

        $expiresAt = match ($plan) {
            'daily' => Carbon::now()->addDay(),
            'monthly' => Carbon::now()->addMonth(),
            'yearly' => Carbon::now()->addYear(),
            default => Carbon::now()->addDay(),
        };

        $user->update([
            'is_premium' => true,
            'premium_expires_at' => $expiresAt,
        ]);

        return response()->json([
            'message' => 'Premium subscription activated',
            'expires_at' => $expiresAt,
        ]);
    }

    public function getStatus(Request $request)
    {
        $user = $request->user();
        
        return response()->json([
            'is_premium' => $user->is_premium && $user->premium_expires_at > Carbon::now(),
            'expires_at' => $user->premium_expires_at,
        ]);
    }
}

