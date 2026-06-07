<?php

namespace App\Modules\Auth\Events;

use App\Modules\User\Contracts\Models\IUser;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;


class Registered
{
    use Dispatchable, InteractsWithSockets, SerializesModels;


    private IUser $user;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(IUser $user)
    {
        $this->user = $user;
    }

    /**
     * @return IUser
     */
    public function getUser() {
        return $this->user;
    }

    /**
     * @param IUser $user
     */
    public function setUser(IUser $user) {
        $this->user = $user;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('channel-name');
    }
}
