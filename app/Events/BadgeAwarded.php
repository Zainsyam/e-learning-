<?php

namespace App\Events;

use App\Models\User;
use App\Models\Badge;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class BadgeAwarded implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $user;
    public $badge;
    public $classId;

    public function __construct(User $user, Badge $badge, $classId)
    {
        $this->user = $user;
        $this->badge = $badge;
        $this->classId = $classId;
    }

    public function broadcastOn()
    {
        return new PrivateChannel('user.'.$this->user->id);
    }

    public function broadcastWith()
    {
        return [
            'badge_name' => $this->badge->name,
            'badge_image' => asset('storage/'.$this->badge->image_path),
            'class_id' => $this->classId
        ];
    }
}