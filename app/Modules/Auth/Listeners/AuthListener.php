<?php

namespace App\Modules\Auth\Listeners;

use App\Modules\Auth\Events\Registered;
use App\Modules\Auth\Events\BannedForVerification;
use App\Modules\Auth\Jobs\SendAccountVerification;
use App\Modules\Auth\Jobs\SendBannedVerification;
use App\Modules\User\Contracts\Repositories\IUserRepository;


class AuthListener
{

    private IUserRepository $userRepository;

    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct(IUserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     * @param  $events
     */
    public function subscribe($events)
    {
        $events->listen(Registered::class, [$this, 'registered']);
        $events->listen(BannedForVerification::class, [$this, 'bannedForVerification']);
    }

    /**
     * @param Registered $registered
     */
    public function registered (Registered $registered)
    {
        //Job - send verification email
        // dispatch((new SendAccountVerification($registered->getUser(), $this->userRepository))->onQueue('emails'));

        // temporarily trigger sending verification code
        $temp = new SendAccountVerification($registered->getUser(), $this->userRepository);
        $temp->handle();
    }

    /**
     * @param BannedForVerification $bannedForVerification
     */
    public function bannedForVerification (BannedForVerification $bannedForVerification)
    {
        //Job - send banned for verification email
        // dispatch((new SendBannedVerification($bannedForVerification->getUser(), $this->userRepository))->onQueue('emails'));

        // temporariy trigger sending verification ban
        $temp = new SendBannedVerification($bannedForVerification->getUser(), $this->userRepository);
        $temp->handle();
    }

}
