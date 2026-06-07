<?php

namespace App\Modules\<%= moduleName %>s\Models\Factories;

use App\Modules\<%= moduleName %>s\Models\<%= modelName %>;
use App\Modules\<%= moduleName %>s\Contracts\Models\Factories\I<%= modelName %>Factory;
use App\Modules\<%= moduleName %>s\Contracts\Models\I<%= modelName %>;


class <%= modelName %>Factory implements I<%= modelName %>Factory
{
    public function createModel(array $attributes = []): I<%= modelName %>
    {
        return new <%= modelName %>($attributes);
    }
}
