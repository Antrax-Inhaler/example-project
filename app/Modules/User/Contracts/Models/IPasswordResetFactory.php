<?php
/**
 * Created by Cyberma s.r.o.
 * Web: www.cyberma.net
 * User: Peter Matisko
 * Date: 27.02.2021
 */

namespace App\Modules\User\Contracts\Models;

use Cyberma\LayerFrame\Contracts\Models\IModelFactory;


interface IPasswordResetFactory extends IModelFactory
{
    public function createModel(array $attributes = []): IPasswordReset;
}
