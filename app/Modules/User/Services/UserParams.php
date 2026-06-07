<?php
/**
 * Created by Cyberma s.r.o.
 * Web: www.cyberma.net
 * User: Peter Matisko
 * Date: 22.12.2021
 */

namespace App\Modules\User\Services;

use App\Modules\User\Contracts\Models\IUser;
use App\Modules\User\Contracts\Models\IUserBilling;
use App\Modules\User\Contracts\Repositories\IUserBillingRepository;
use App\Utils\GeoFunctions;


class UserParams
{
    private IUserBillingRepository $userBillingRepository;

    private IUserBilling $userBilling;


    public function __construct(IUserBillingRepository $userBillingRepository)
    {
        $this->userBillingRepository = $userBillingRepository;
    }

    /**
     * @param IUser $user
     * @return float
     */
    public function getUsersVATRate(IUser $user): float
    {
        $billing = $this->getUserBilling($user);

        return GeoFunctions::getVATRate($billing->country);
    }

    /**
     * @param IUser $user
     * @return string
     */
    public function getUsersCurrency(IUser $user): string
    {
        $billing = $this->getUserBilling($user);

        return $billing->currency;
    }

    /**
     * @param IUser $user
     * @return IUserBilling
     */
    public function getUserBilling(IUser $user): IUserBilling
    {
        if(!isset($this->userBilling)) {
            $this->userBilling = $this->userBillingRepository->getByUserId($user->id, ['country', 'currency']);
        }

        return $this->userBilling;
    }
}
