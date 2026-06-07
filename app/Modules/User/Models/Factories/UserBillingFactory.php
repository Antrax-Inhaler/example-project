<?php
/**
 * Created by PhpStorm.
 * User: Peter
 * Date: 19.10.2018
 * Time: 12:07
 */

namespace App\Modules\User\Models\Factories;

use App\Modules\User\Contracts\Models\IUserBillingFactory;
use App\Modules\User\Models\UserBilling;


class UserBillingFactory implements IUserBillingFactory
{
    public function createModel(array $attributes = []): UserBilling
    {
        return new UserBilling($attributes);
    }
}
