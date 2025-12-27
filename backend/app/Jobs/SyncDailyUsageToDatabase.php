<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\DB;

class SyncDailyUsageToDatabase implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        // Get all daily usage keys from Redis
        $pattern = "daily_usage:*:" . date('Y-m-d');
        $keys = Redis::keys($pattern);

        foreach ($keys as $key) {
            // Extract user ID from key (format: daily_usage:USER_ID:YYYY-MM-DD)
            $parts = explode(':', $key);
            if (count($parts) >= 3) {
                $userId = $parts[1];
                $usage = Redis::get($key);

                // Sync to database
                DB::table('daily_usage_logs')->updateOrInsert(
                    [
                        'user_id' => $userId,
                        'date' => date('Y-m-d'),
                    ],
                    [
                        'minutes_used' => $usage,
                        'updated_at' => now(),
                    ]
                );
            }
        }
    }
}

