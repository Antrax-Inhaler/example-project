<?php
/**
 * Created by PhpStorm.
 * User: Peter
 * Date: 17.1.2018
 * Time: 16:33
 */

namespace App\Modules\Auth\Services;

use App\Modules\Auth\Events\BannedForVerification;
use App\Modules\Auth\Events\Registered;
use App\Modules\Auth\Jobs\SendAccountVerification;
use App\Modules\User\Contracts\Models\IUser;
use App\Modules\User\Contracts\Models\IUserBilling;
use App\Modules\User\Contracts\Repositories\IUserRepository;
use App\Modules\Role\Contracts\Repositories\IRoleRepository;
use App\Modules\User\Contracts\Repositories\IUserBillingRepository;
use App\Modules\UserFinance\Contracts\Models\IUserFinance;
use App\Modules\UserFinance\Contracts\Repositories\IUserFinanceRepository;
use Cyberma\LayerFrame\Exceptions\DatabaseException;
use Cyberma\LayerFrame\Exceptions\Exception;
use App\Utils\GeoFunctions;
use Cyberma\LayerFrame\Utils\Context;
use Illuminate\Support\Facades\Auth;


class RegistrationService
{

    private IUserRepository $userRepository;
    private IRoleRepository $roleRepository;
    private IUserBillingRepository $userBillingRepository;
    private IUserFinanceRepository $userFinanceRepository;


    /**
     * @param IUserRepository $userRepository
     * @param IRoleRepository $roleRepository
     * @param IUserBillingRepository $userBillingRepository
     * @param IUserFinanceRepository $userFinanceRepository
     */
    public function __construct(IUserRepository $userRepository, IRoleRepository $roleRepository,
                                IUserBillingRepository $userBillingRepository, IUserFinanceRepository $userFinanceRepository)
    {
        $this->userRepository = $userRepository;
        $this->roleRepository = $roleRepository;
        $this->userBillingRepository = $userBillingRepository;
        $this->userFinanceRepository = $userFinanceRepository;
    }

    /**
     * @param Context $locationInfo
     * @param IUser $user
     * @param IUserBilling $userBilling
     * @param IUserFinance $userFinance
     * @return void
     * @throws Exception
     */
    public function registerUser (Context $locationInfo, IUser $user, IUserBilling $userBilling, IUserFinance $userFinance)
    {
        try {
            $user->roleId = $this->roleRepository->getRegularRoleId();

            $this->userRepository->store($user);

            $userBilling->userId = $user->id;
            $userBilling->country = $locationInfo->get('selectedCountry');
            $userBilling->currency = GeoFunctions::isEUcountry($userBilling->country) ? 'EUR' : 'USD';

            $this->userBillingRepository->store($userBilling);

            $userFinance->userId = $user->id;
            $userFinance->coins = 0;
            $userFinance->bonusCoins = 0;

            $this->userFinanceRepository->store($userFinance);


            event(new Registered($user)); //async tasks needed after registration
        }
        catch (\Exception $e) {
            throw ($e instanceof Exception) ? $e :
                new Exception(_('Something went wrong.'), 'ath015', [], 500);
        }
    }

    /**
     * @param string $email
     * @param string $verificationCode
     * @param bool $remember
     * @return IUser
     * @throws Exception
     */
    public function verifyAccount (string $email, string $verificationCode, bool $remember = false): IUser
    {

        try {
            $user = $this->userRepository->getByEmail($email);

            if(empty($user))  //this shouldn't happen
                throw new DatabaseException(_('Email does not exist in our system.'), 'ath004', [], 500);

            if(!$user->isVerificationPossible())
                throw new Exception(_('Too many verification attempts. You will be able to request a new verification email in 15 minutes.'), 'ath005');

            if($user->isVerificatationCodeValid($verificationCode)) { // verification valid,
                $user = $this->goVerify($user, $remember);

                return $user;
            }

             //verification invalid
            if(!$user->newVerificationAttempt()) {  //too many wrong attempts
                event (new BannedForVerification($user)) ;

                $this->userRepository->store($user);
                throw new Exception(_('Too many verification attempts. You will be able to request a new verification email in 15 minutes.'), 'ath005');
            }

            $this->userRepository->store($user);

            throw new Exception(_('Verification code is incorrect or expired.'), 'ath006');

        }
        catch (\Exception $e) {
            throw ($e instanceof Exception)
                ? $e
                : new Exception(_('Something went wrong.'), 'ath015', [], 500);
        }
    }

    /**
     * @param IUser $user
     * @param bool $remember
     * @return IUser
     */
    public function goVerify(IUser $user, bool $remember = false): IUser
    {
        $user->verifyAccount();
        $this->userRepository->store($user);

        Auth::login($user, $remember);

        return $user;
    }

    /**
     * @param string $email
     * @return void
     * @throws Exception
     */
    public function requestNewVerificationEmail (string $email)
    {

        try {
            $user = $this->userRepository->getByEmail($email);

            if(empty($user))  //this shouldn't happen
                throw new DatabaseException(_('Email does not exist in our system.'), 'ath007');

            if ($user->isVerificationBanned()) {
                throw new Exception(_('There were too many verification attempts. You will be able to request a new verification code in 15 minutes.'), 'ath005');
            }

            $user->clearVerificationBan();
            $this->userRepository->store($user);

            //Job - send verification email
            dispatch((new SendAccountVerification($user, $this->userRepository))->onQueue('emails'));
        }
        catch (\Exception $e) {

            throw ($e instanceof Exception)
                ? $e
                : new Exception(_('Something went wrong.'), 'ath015', [], 500);
        }
    }
}
