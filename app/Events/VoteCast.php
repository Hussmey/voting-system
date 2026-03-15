<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;


class VoteCast implements ShouldBroadcast
{
    use InteractsWithSockets, SerializesModels;

    public function __construct(public int $surveyId, public array $stats) {}

    public function broadcastOn() { return ['survey.' . $this->surveyId]; }
    public function broadcastAs() { return 'vote.cast'; }
}
