<?php

namespace App\Modules\<%= moduleName %>s\Contracts\Models\Factories;

use App\Modules\<%= moduleName %>s\Contracts\Models\I<%= modelName %>;
use Cyberma\LayerFrame\Contracts\Models\IModelFactory;


interface I<%= modelName %>Factory extends IModelFactory
{
    public function createModel(array $attributes = []): I<%= modelName %>;
}
