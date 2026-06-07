<?php

namespace App\Modules\User\Repositories\Criteria;

use App\Modules\Shared\Contracts\ICriteria;
use Cyberma\LayerFrame\Contracts\DBStorage\IDBStorage;
use Illuminate\Database\Query\Builder;

class NameCriteria implements ICriteria
{
    private string $name;

    public function __construct(string $name)
    {
        $this->name = $name;
    }

    public function execute(Builder $query, IDBStorage $storage): Builder
    {
        $query->where(function ($q) {
            $q->orWhere('users.first_name', 'like', '%' . $this->name . '%');
            $q->orWhere('users.last_name', 'like', '%' . $this->name . '%');
        });
        return $query;
    }
}
