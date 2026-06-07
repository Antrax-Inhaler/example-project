<?php

namespace App\Modules\Role\ApiMaps;


class RoleApiMap
{

    public const ALL_ROLES_TABLE = [
        'id',
        'roleName',
        'permissions',
     //   'filePermissions',
        'description',
        'createdAt' ,
        'updatedAt',
    ];

    public const MAIN_ATTRIBUTES = [
        'id',
        'roleName',
        'permissions',
     //   'filePermissions',
        'description',
        'createdAt' ,
        'updatedAt',
    ];
}