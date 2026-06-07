<?php

namespace App\Modules\<%= moduleName %>s\Models;

use Cyberma\LayerFrame\Models\Model;
use App\Modules\<%= moduleName %>s\Contracts\Models\I<%= modelName %>;


class <%= modelName %> extends Model implements I<%= modelName %>
{
    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
    }
}
