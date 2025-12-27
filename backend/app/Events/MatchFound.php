<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MatchFound implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $userId1;
    public $userId2;
    public $matchId;

    public function __construct($userId1, $userId2, $matchId)
    {
        $this->userId1 = $userId1;
        $this->userId2 = $userId2;
        $this->matchId = $matchId;
    }

    public function broadcastOn(): array
    {
        return [
            new Channel("user.{$this->userId1}"),
            new Channel("user.{$this->userId2}"),
        ];
    }

    public function broadcastAs(): string
    {
        return 'match.found';
    }

    public function broadcastWith(): array
    {
        return [
            'match_id' => $this->matchId,
            'user_id' => $this->userId1 === $this->userId1 ? $this->userId2 : $this->userId1,
        ];
    }
}

