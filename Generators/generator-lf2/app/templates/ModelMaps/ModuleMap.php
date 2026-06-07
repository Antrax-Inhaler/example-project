<?php

namespace App\Modules\<%= moduleName %>s\ModelMaps;

use Cyberma\LayerFrame\ModelMaps\ModelMap;
use App\Modules\<%= moduleName %>s\Contracts\ModelMaps\I<%= modelName %>Map;


class <%= modelName %>Map extends ModelMap implements I<%= modelName %>Map
{
    const TABLE = '<%= tableName %>';

    // const SOFT_DELETES = false;

    const ATTRIBUTES_MAP = [
    ];


    const JSON_COLUMNS = [];
}
