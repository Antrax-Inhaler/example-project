<?php

namespace App\Modules\Role\Models\Factories;

use App\Modules\Role\Models\Role;
use App\Modules\Role\Contracts\Models\IRoleFactory;
use App\Modules\Role\Contracts\Models\IRole;


class RoleFactory implements IRoleFactory
{
    public function createModel(array $attributes = []): IRole
    {
        return new Role($attributes);
    }
}
