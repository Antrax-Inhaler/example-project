<?php

namespace App\Modules\Auth\Jobs;

use App\Modules\Auth\Services\AuthSupport;
use App\Modules\User\Contracts\Models\IUser;
use App\Modules\User\Contracts\Repositories\IUserRepository;
use App\Modules\User\Notifications\ResetPassword;
use Exception;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;


class SendPasswordReset implements ShouldQueue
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
            //dispatch((new BannedForVerificationNotify())->onQueue('emails'));  //send notification about being banned
            return;
        }

        // generates and save verification code
        $verificationCode = AuthSupport::generateVerificationCode();

        $this->user->setVerificationCode($verificationCode);

        $this->user->newVerificationAttempt();

        $this->userRepository->store($this->user);

        $this->user->notifyUser((new ResetPassword($verificationCode))->onQueue('emails'));
    }


    public function failed(Exception $exception)
    {
        //todo Send user notification of failure, etc...
    }

}
