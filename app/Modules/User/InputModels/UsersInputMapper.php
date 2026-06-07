<?php
/**
 * Created by Cyberma s.r.o.
 * User: James Malatabon
 * Date: 8.19.2021
 * Time: 18:09
 */

namespace App\Modules\User\InputModels;

use App\Modules\User\Contracts\Models\IUser;
use Cyberma\LayerFrame\Contracts\InputModels\IInputModel;
use Cyberma\LayerFrame\InputModels\InputModel;
use Cyberma\LayerFrame\Utils\Context;


class UsersInputMapper extends InputModel
{
    public function mapRegistrationInput(IInputModel $inputModel, IUser $user, Context $locationInfo)
    {
        $user->email = $inputModel->email;
        $user->password = $inputModel->password;
        $user->registrationLocation = $locationInfo->getAll();

        return $user;
    }
}
