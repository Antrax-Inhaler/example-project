<?php

namespace App\Modules\User\Repositories\Criteria;

use App\Modules\Shared\Contracts\ICriteria;
use Cyberma\LayerFrame\Contracts\DBStorage\IDBStorage;
use Illuminate\Database\Query\Builder;

class UserNameCriteria implements ICriteria
{
    private string $username;

    public function __construct(string $userName)
    {
        $this->username = $userName;
    }

    public function execute(Builder $query, IDBStorage $storage): Builder
    {
        $query->where('users.username', $this->username);
        return $query;
    }
}
