<?php

namespace App\Events;

use App\Models\Detection;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DetectionRecorded implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Detection $detection) {}

    public function broadcastOn(): array
    {
        return [new Channel('scarecrow-monitoring')];
    }

    public function broadcastAs(): string
    {
        return 'detection.recorded';
    }

    public function broadcastWith(): array
    {
        return [
            'detection' => [
                'id'          => $this->detection->id,
                'device_id'   => $this->detection->device_id,
                'event'       => $this->detection->event,
                'servo_angle' => $this->detection->servo_angle,
                'detected_at' => $this->detection->detected_at->toISOString(),
            ],
        ];
    }
}
