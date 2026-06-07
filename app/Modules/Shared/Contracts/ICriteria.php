<?php

namespace App\Modules\Shared\Contracts;

use Cyberma\LayerFrame\Contracts\DBStorage\IDBStorage;
use Illuminate\Database\Query\Builder;

interface ICriteria
{
    public function execute(Builder $query, IDBStorage $storage): Builder;
}
