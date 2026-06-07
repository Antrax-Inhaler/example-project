<?php

namespace App\Modules\User\Repositories\Criteria;

use App\Modules\Shared\Contracts\ICriteria;
use Cyberma\LayerFrame\Contracts\DBStorage\IDBStorage;
use Illuminate\Database\Query\Builder;

class JoinSellerCriteria implements ICriteria
{
    public function execute(Builder $query, IDBStorage $storage): Builder
    {
        $query->select('users.*');
        $query->leftJoin('sellers', 'sellers.user_id', '=', 'users.id');

        return $query;
    }
}
