<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\Log;

class ProcessMatchQueue implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $userId;
    public $interests;
    public $gender;
    public $mode;
    public $country;

    public function __construct($userId, $interests, $gender, $mode, $country)
    {
        $this->userId = $userId;
        $this->interests = $interests;
        $this->gender = $gender;
        $this->mode = $mode;
        $this->country = $country;
    }

    public function handle(): void
    {
        // Try interest-based matching first
        foreach ($this->interests as $interest) {
            $queueKey = "queue:interest:" . strtolower($interest);
            $match = $this->findMatchInQueue($queueKey);
            
            if ($match) {
                $this->createMatch($this->userId, $match);
                return;
            }
        }

        // If no interest match found, try global queue after 5 seconds
        sleep(5);
        
        $globalQueueKey = "queue:global";
        $match = $this->findMatchInQueue($globalQueueKey);
        
        if ($match) {
            $this->createMatch($this->userId, $match);
        } else {
            // Add user to queue if no match found
            $this->addToQueue($globalQueueKey);
        }
    }

    private function findMatchInQueue(string $queueKey): ?string
    {
        $queue = Redis::lrange($queueKey, 0, -1);
        
        foreach ($queue as $userId) {
            if ($userId != $this->userId) {
                // Remove matched user from queue
                Redis::lrem($queueKey, 0, $userId);
                return $userId;
            }
        }
        
        return null;
    }

    private function addToQueue(string $queueKey): void
    {
        Redis::lpush($queueKey, $this->userId);
        // Set expiration for queue entry (30 seconds)
        Redis::expire($queueKey, 30);
    }

    private function createMatch(string $user1Id, string $user2Id): void
    {
        $matchId = uniqid('match_', true);
        
        // Store match in Redis
        Redis::setex("match:{$user1Id}", 1800, json_encode([
            'match_id' => $matchId,
            'user_id' => $user2Id,
        ]));
        
        Redis::setex("match:{$user2Id}", 1800, json_encode([
            'match_id' => $matchId,
            'user_id' => $user1Id,
        ]));

        // Broadcast match via WebSocket (Laravel Reverb)
        // Note: Requires Laravel Reverb to be configured
        // event(new \App\Events\MatchFound($user1Id, $user2Id, $matchId));
        
        Log::info("Match created: {$matchId} between {$user1Id} and {$user2Id}");
    }
}

