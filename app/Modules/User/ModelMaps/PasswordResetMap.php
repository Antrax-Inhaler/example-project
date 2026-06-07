<?php
/**
 * Created by Cyberma s.r.o.
 * User: James Malatabon
 * Date: 08.27.2021
 */

namespace App\Modules\User\ModelMaps;

use App\Modules\User\Contracts\ModelMaps\IPasswordResetMap;
use Cyberma\LayerFrame\ModelMaps\ModelMap;

class PasswordResetMap extends ModelMap implements IPasswordResetMap
{

    const TABLE = 'password_resets';

    const ATTRIBUTES_MAP = [
        'id' => 'id',
        'userId' => 'user_id',
        'token' => 'token',
        'data' => 'data',
        'completed' => 'completed',
        'createdAt' => 'created_at',
        'updatedAt' => 'updated_at',
        ];

    const JSON_COLUMNS = ['data'];

    const COLUMN_ALIAS_MAP = [
        'id' => 'password_resets.id as id',
        'created_at' => 'password_resets.created_at AS created_at',
        'updated_at' => 'password_resets.updated_at AS updated_at'
    ];

    const HIDEN_COLUMNS = [];


    public function getDBExceptions (): array
    {
        return [
            1062 =>
                function() {
                    return [
                        ['users_email_unique', _('A user with the entered email already exists.'), '1017', ['email' => _('Email already in use.')]],
                        ['users_phone_unique', _('A user with the entered phone number already exists.'), '1104', ['phone' => _('Phone number already in use.')]]
                    ];
                },
            1048 =>
                function()  {
                    return [
                        ['email', _('Email is missing in the data model.'), '1018', ['email' => _('Email already in use.')]],
                        ['password', _('Password is missing in the data model.'), '1019', ['password' => _('Password missing.')]],
                    ];
                },
            1364 =>
                function() {
                    return [
                        ['email', _('Email is missing in the entered data.'), '1020', ['email' => _('Email not filled.')]]
                    ];
                }
        ];
    }
}
