<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class HeartbeatReceived implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public array $data) {}

    public function broadcastOn(): array
    {
        return [new Channel('scarecrow-monitoring')];
    }

    public function broadcastAs(): string
    {
        return 'heartbeat.received';
    }

    public function broadcastWith(): array
    {
        return $this->data;
    }
}
