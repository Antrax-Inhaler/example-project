<?php
/**
 * Created by Cyberma s.r.o.
 * Web: www.cyberma.net
 * User: James Malatabon
 * Date: 08.28.2021
 */


namespace App\Modules\User\Models\Factories;

use App\Modules\User\Contracts\Models\IPasswordResetFactory;
use App\Modules\User\Models\PasswordReset;


class PasswordResetFactory implements IPasswordResetFactory
{
    public function createModel(array $attributes = []): PasswordReset
    {
        return new PasswordReset($attributes);
    }
}
