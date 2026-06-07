<?php

namespace App\Modules\Role\ModelMaps;

use Cyberma\LayerFrame\ModelMaps\ModelMap;
use App\Modules\Role\Contracts\ModelMaps\IRoleMap;


class RoleMap extends ModelMap implements IRoleMap
{
    const TABLE = 'roles';

    const  SOFT_DELETES = false;

    const ATTRIBUTES_MAP = [
        'id'          => 'id',
        'roleName'    => 'role_name',
        'permissions' => 'permissions',
        'description' => 'description',
        'createdAt'   => 'created_at',
        'updatedAt'   => 'updated_at',
    ];


    const JSON_COLUMNS = ['permissions'];
}
