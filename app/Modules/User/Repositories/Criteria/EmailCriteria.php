<?php

namespace App\Modules\User\Repositories\Criteria;

use App\Modules\Shared\Contracts\ICriteria;
use Cyberma\LayerFrame\Contracts\DBStorage\IDBStorage;
use Illuminate\Database\Query\Builder;

class EmailCriteria implements ICriteria
{
    private string $email;

    public function __construct(string $email)
    {
        $this->email = $email;
    }

    public function execute(Builder $query, IDBStorage $storage): Builder
    {
        $query->where('users.email', $this->email);
        return $query;
    }
}
