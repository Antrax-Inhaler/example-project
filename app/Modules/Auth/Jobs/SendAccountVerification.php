<?php

namespace App\Modules\Auth\Jobs;

use App\Modules\Auth\Services\AuthSupport;
use App\Modules\User\Contracts\Models\IUser;
use App\Modules\User\Contracts\Repositories\IUserRepository;
use App\Modules\User\Notifications\Auth\VerificationNotify;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;


class SendAccountVerification implements ShouldQueue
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
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {

         //Check if user can proceed verification. After too many attempts, account is suspended for 15 minutes
        if($this->user->isBannedForVerification()) {
            // dispatch((new BannedForVerificationNotify())->onQueue('emails'));  //send notification about being banned
            return;
        }

        if ($this->user->isVerified()) //account already verified
            return;

        // generates and save verification code
        $verificationCode = AuthSupport::generateVerificationCode();

        $this->user->setVerificationCode($verificationCode);

        $this->user->newVerificationAttempt();

        $this->userRepository->store($this->user);

        $this->user->notifyUser((new VerificationNotify($verificationCode))->onQueue('emails'));
    }


    public function failed(Exception $exception)
    {
        //todo Send user notification of failure, etc...
    }

}
