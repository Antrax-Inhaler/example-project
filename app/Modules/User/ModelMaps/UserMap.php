<?php
/**
 * Created by Cyberma s.r.o.
 * User: Peter Matisko
 * Date: 6.2.2018
 * Time: 22:09
 */

namespace App\Modules\User\ModelMaps;

use App\Modules\User\Contracts\ModelMaps\IUserMap;
use Cyberma\LayerFrame\ModelMaps\ModelMap;


class UserMap extends ModelMap implements IUserMap
{
    const TABLE = 'users';

    const ATTRIBUTES_MAP = [
        'id' => 'id',
        'roleId' => 'role_id',
        'email' => 'email',
        'phone' => 'phone',
        'firstName' => 'first_name',
        'lastName' => 'last_name',
        'username' => 'username',
        'password' => 'password',
        'rememberToken' => 'remember_token',
        'registrationLocation' => 'registration_location',
        'verified' => 'verified',
        'timezone' => 'time_zone',
        'data' => 'data',
        'createdAt' => 'created_at',
        'updatedAt' => 'updated_at',
    ];

    const JSON_COLUMNS = ['data',  'registration_location'];

    const COLUMN_ALIAS_MAP = [
        'id' => 'users.id as id',
        'created_at' => 'users.created_at AS created_at',
        'updated_at' => 'users.updated_at AS updated_at',
        'deleted_at' => 'users.deleted_at AS deleted_at'
    ];

    const HIDEN_COLUMNS = ['deleted_at', 'password'];


    public function getDBExceptions (): array
    {
        return [
            1062 =>
                function() {
                    return [
                        ['users_email_unique', _('A user with the entered email already exists.'), 'usr114', ['email' => _('Email already in use.')]],
                        ['users_phone_unique', _('A user with the entered phone number already exists.'), 'usr115', ['phone' => _('Phone number already in use.')]]
                    ];
                },
            1048 =>
                function()  {
                    return [
                        ['email', _('Email is missing in the data model.'), 'usr116', ['email' => _('Email already in use.')]],
                        ['password', _('Password is missing in the data model.'), 'usr117', ['password' => _('Password missing.')]],
                    ];
                },
            1364 =>
                function() {
                    return [
                        ['email', _('Email is missing in the entered data.'), 'usr118', ['email' => _('Email not filled.')]]
                    ];
                }
        ];
    }
}
