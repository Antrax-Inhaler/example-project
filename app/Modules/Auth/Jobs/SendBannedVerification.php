<?php

namespace App\Modules\Auth\Jobs;

use App\Modules\User\Contracts\Models\IUser;
use App\Modules\User\Contracts\Repositories\IUserRepository;
use App\Notifications\Auth\BannedForVerificationNotify;

use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class SendBannedVerification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


    public $tries = 3;
    public $timeout = 30;

    private IUser $user;
    private IUserRepository $userRepository;

    /**
     * SendAccountVerification constructor.
     * @param IUser $user
     * @param IUserRepository $userRepository
     */
    public function __construct(IUser $user, IUserRepository $userRepository)
    {
        $this->user = $user;
        $this->userRepository = $userRepository;
    }

    /**
     * Execute the job.  {"verificationCode": 15, "verificationAttempts": 4}
     *
     * @return void
     */
    public function handle()
    {
         //Check if user already received a banned notification. Send it only once. If sent, do nothing
        if($this->user->receivedBannedNotification())
           return;

        $this->user->bannedForVerificationSentNow();
        $this->userRepository->store($this->user);

        $this->user->notifyUser((new BannedForVerificationNotify())->onQueue('emails') );
    }


    public function failed(Exception $exception)
    {
        // Send user notification of failure, etc...
    }

}
