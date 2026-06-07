<?php

namespace App\Modules\User\Events;

use App\Modules\User\Models\User;
use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;


class EmailChangeRequested
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    private $user, $newEmail, $encryptedId;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(User $user, $newEmail, $encryptedId)
    {
        $this->user = $user;
        $this->newEmail = $newEmail;
        $this->encryptedId = $encryptedId;
    }

    public function getUser()
    {
        return $this->user;
    }

    public function getNewEmail()
    {
        return $this->newEmail;
    }

    public function getEncryptedId()
    {
        return $this->encryptedId;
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
