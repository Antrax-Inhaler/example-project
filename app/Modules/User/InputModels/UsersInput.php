<?php
/**
 * Created by Cyberma s.r.o.
 * User: Peter Matisko
 * Date: 2.3.2018
 * Time: 22:42
 */

namespace App\Modules\User\InputModels;

use App\Modules\User\Contracts\InputModels\IUsersInput;
use Cyberma\LayerFrame\InputModels\InputModel;


class UsersInput extends InputModel implements IUsersInput
{
    protected $inputFields = [
        'id' => null,
        'roleId' => null,
        'username' => null,
        'password' => null,
        'email' => null,
        'firstName' => null,
        'lastName' => null,
        'timezone' => null,
        'phone' => null,
        'keywords' => null,
    ];

    protected $headerAttributes = [];

    protected $validatorRules = [
        'createUser' => [
            'roleId' => 'required|numeric|min:1',
            'username' => 'nullable|min:3|max:32|lowercase|alpha_dash',
            'email' => 'required|email|max:32',
            'firstName' => 'required|max:64',
            'lastName' => 'max:32',
            'phone' => 'max:20',
            'timezone' => 'max:32',
            'billing' => 'required|array',
        ],
        'updateUser' => [
            'id' => 'required|numeric|min:1',
            'roleId' => 'required|numeric|min:1',
            'username' => 'nullable|min:3|max:32|lowercase|alpha_dash', // TODO: exclude current user id for updating user
            'email' => 'required|email|max:128',
            'firstName' => 'required|max:64',
            'lastName' => 'nullable|max:64',
            'phone' => 'nullable|max:15',
            'timezone' => 'nullable|max:40',
            'billing' => 'sometimes|array',
        ],
        'createUserPassword' => [
            'password' => 'required|max:32',
        ],

    ];

    protected $errorCodes = [
        'updateUser' => 'usr119',
        'createUser' => 'usr120',
    ];

    protected $errorMessages = [];


    protected function prepareValidationRules (string $validatedSet) : void
    {
        if($validatedSet === 'updateUser') {
            $this->mergeRules('createUser', 'updateUser');
        }

        if($validatedSet === 'createUser') {
            $this->mergeRules('createUser', 'createUserPassword');
        }
    }

    protected function prepareErrorMessages(): array
    {
        return [
            'updateUser' => _('Update User Failed. Entered data not correct.'),
            'createUser' => _('Add User Failed. Entered data not correct.'),
        ];
    }

    /**
     * @return array
     */
    public function prepareValidationMessages(): array
    {
        $messages = [
            'createUser' => [
                'roleId.*' => _('Role ID is required.'),
                'username.unique' => _('Username is already taken.'),
                'username.*' => _('Username should only contains lowercase letters, numbers, underscore, or dash.'),
                'email.*' => _('Email is required and must be between 3 to 32 character long.'),
                'firstName.*' => _('First Name must have a maximum of 64 character long.'),
                'lastName.*' => _('Last Name must be maximum of 64 character long.'),
                'phone.*' => _('Phone must be have a maximum of 15 character long.'),
                'timezone.*' => _('Timezone is a required.'),
            ],
        ];

        $messages['updateUser'] = $messages['createUser'];
        $messages['updateUser']['id.*'] = _('User ID is not correct. Must be a number.');


        return $messages;
    }

    /**
     *
     * @param mixed $requestData
     * @param string $validatedSet
     */
    public function doExtraValidations($requestData, string $validatedSet)
    {
        return;
    }


    public function bcryptPassword()
    {
        $this->inputFields['password'] = bcrypt($this->inputFields['password']);
    }
}
