<?php

namespace App\Modules\User\Repositories\Criteria;

use App\Modules\Shared\Contracts\ICriteria;
use Cyberma\LayerFrame\Contracts\DBStorage\IDBStorage;
use Illuminate\Database\Query\Builder;

class LastNameCriteria implements ICriteria
{
    private string $last_name;

    public function __construct(string $lastName)
    {
        $this->last_name = $lastName;
    }

    public function execute(Builder $query, IDBStorage $storage): Builder
    {
        $query->where('users.last_name', $this->last_name);
        return $query;
    }
}
