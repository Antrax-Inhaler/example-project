<?php

namespace App\Modules\User\Repositories\Criteria;

use App\Modules\Shared\Contracts\ICriteria;
use Cyberma\LayerFrame\Contracts\DBStorage\IDBStorage;
use Illuminate\Database\Query\Builder;

class JoinDesignerCriteria implements ICriteria
{
    public function execute(Builder $query, IDBStorage $storage): Builder
    {
        $query->select('users.*');
        $query->leftJoin('designers', 'designers.user_id', '=', 'users.id');

        return $query;
    }
}
