<?php

namespace App\Modules\User\Listeners;

use App\Modules\User\Contracts\Models\IEmailUpdate;
use App\Modules\User\Contracts\Repositories\IEmailUpdateRepositoryFactory;
use App\Modules\User\Events\EmailChangeRequested;
use App\Modules\User\Jobs\SendEmailUpdateVerification;
use App\Modules\User\Models\EmailUpdate;


class UserProfileListener
{

    private $emailUpdateRepository;

    /**
     * @var EmailUpdate
     */
    private $emailUpdate;


    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct(IEmailUpdateRepositoryFactory $updateRepositoryFactory, IEmailUpdate $emailUpdate)
    {
        $this->emailUpdateRepository = $updateRepositoryFactory->createRepository();
        $this->emailUpdate = $emailUpdate;
    }

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function subscribe($event)
    {
        $event->listen('App\Events\EmailChangeRequested',
                        'App\Listeners\UserProfileListener@emailChangeRequested'
        );
    }

    public function emailChangeRequested(EmailChangeRequested $emailChangeRequested)
    {
        //Job - send verification email
        dispatch(
            (new SendEmailUpdateVerification(
                $emailChangeRequested->getUser(), $emailChangeRequested->getNewEmail(),
                $emailChangeRequested->getEncryptedId(), $this->emailUpdateRepository, $this->emailUpdate
            )
        )->onQueue('emails') );
    }
}
