<?php

namespace App\Modules\Role\Contracts\Models;

use Cyberma\LayerFrame\Contracts\Models\IModelFactory;


interface IRoleFactory extends IModelFactory
{
    public function createModel(array $attributes = []): IRole;
}
