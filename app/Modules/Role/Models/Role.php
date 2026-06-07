<?php

namespace App\Modules\Role\Models;

use Cyberma\LayerFrame\Models\Model;
use App\Modules\Role\Contracts\Models\IRole;


class Role extends Model implements IRole
{

    protected $_roleName;

    protected $_permissions;

    protected $_description;

    protected $_fsPermissions;


    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
    }

}
