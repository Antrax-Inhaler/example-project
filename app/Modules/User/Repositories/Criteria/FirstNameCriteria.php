<?php

namespace App\Modules\User\Repositories\Criteria;

use App\Modules\Shared\Contracts\ICriteria;
use Cyberma\LayerFrame\Contracts\DBStorage\IDBStorage;
use Illuminate\Database\Query\Builder;

class FirstNameCriteria implements ICriteria
{
    private string $first_name;

    public function __construct(string $firstName)
    {
        $this->first_name = $firstName;
    }

    public function execute(Builder $query, IDBStorage $storage): Builder
    {
        $query->where('users.first_name', $this->first_name);
        return $query;
    }
}
