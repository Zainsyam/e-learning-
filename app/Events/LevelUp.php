<?php

namespace App\Events;

use App\Models\User;
use App\Models\ClassModel;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class LevelUp
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Instance user yang naik level.
     *
     * @var \App\Models\User
     */
    public $user;

    /**
     * Instance kelas tempat user naik level.
     *
     * @var \App\Models\ClassModel
     */
    public $class;

    /**
     * Level baru yang dicapai.
     *
     * @var int
     */
    public $newLevel;

    /**
     * Create a new event instance.
     *
     * @param \App\Models\User $user
     * @param \App\Models\ClassModel $class
     * @param int $newLevel
     * @return void
     */
    public function __construct(User $user, ClassModel $class, int $newLevel)
    {
        $this->user = $user;
        $this->class = $class;
        $this->newLevel = $newLevel;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('channel-name'),
        ];
    }
}
