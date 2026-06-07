<?php
/**
 * Created by Cyberma s.r.o.
 * Web: www.cyberma.net
 * User: Peter Matisko
 * Date: 21.04.2021
 */

namespace App\Modules\User\Models\Factories;

use App\Modules\User\Models\User;
use App\Modules\User\Contracts\Models\IUserFactory;
use App\Modules\User\Contracts\Models\IUser;

class UserFactory implements IUserFactory
{
    public function createModel(array $attributes = []): IUser
    {
        return new User($attributes);
    }
}
