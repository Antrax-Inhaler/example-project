<?php
/**
 * Created by Cyberma s.r.o.
 * Web: www.cyberma.net
 * User: Peter Matisko
 * Date: 23.04.2021
 */

namespace App\Modules\User\ApiMaps;


class UserApiMap
{
    public const ALL_USERS_TABLE = [
            'id',
            'roleId',
            'email',
            'phone',
            'firstName',
            'lastName',
            'timezone',
            'username',
        ];

    public const MAIN_ATTRIBUTES = [
            'id',
            'roleId',
            'email',
            'phone',
            'firstName',
            'lastName',
            'timezone',
            'username',
            'verified',
            'permissions'
        ];

    public const BILLING_MAIN = [
            'id',
            'userId',
            'company',
            'currency',
            'city',
            'vat',
            'address1',
            'address2',
            'zip',
            'state',
            'country',
            'companyNumber',
            'braintree',
        ];
}
