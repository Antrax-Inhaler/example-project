<?php

namespace App\Modules\User\Jobs;

use App\Modules\User\Contracts\Models\IEmailUpdate;
use App\Modules\User\Contracts\Models\IUser;
use App\Modules\User\Models\EmailUpdate;
use App\Modules\User\Notifications\EmailUpdateRequestNotify;
use Cyberma\LayerFrame\Contracts\Repositories\IRepository;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;


class SendEmailUpdateVerification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $timeout = 30;

    private $user, $newEmail, $emailUpdateRepository, $modelCreator, $encryptedId;
    /**
     * @var EmailUpdate
     */
    private $emailUpdate;


    public function __construct(IUser $user, $newEmail, $encryptedId, IRepository $emailUpdateRepository, IEmailUpdate $emailUpdate)
    {
        $this->user = $user;
        $this->newEmail = $newEmail;
        $this->emailUpdateRepository = $emailUpdateRepository;

        $this->encryptedId = $encryptedId;
        $this->emailUpdate = $emailUpdate;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        // create a token
        $token = md5($this->user->email.microtime());

        /**
         * Add new email update data
         * 1. Create a Model
         * 2. Set the columns
         * 3. save
         */

        $emailUpdate = $this->emailUpdate;
        $emailUpdate->userId = $this->user->id;
        $emailUpdate->originalEmail = $this->user->email;
        $emailUpdate->newEmail = $this->newEmail;
        $emailUpdate->confirmed = 0;
        $emailUpdate->token = $token;

        $this->emailUpdateRepository->store($emailUpdate);

        // Notify user
        $this->user->notify((new EmailUpdateRequestNotify($this->user, $emailUpdate->newEmail, $this->encryptedId, $token))->onQueue('emails'));
    }
}
