<?php

namespace App\Modules\User\Repositories\Criteria;

use App\Modules\Shared\Contracts\ICriteria;
use Cyberma\LayerFrame\Contracts\DBStorage\IDBStorage;
use Illuminate\Database\Query\Builder;

class HasSellerCriteria implements ICriteria
{

    private bool $hasSeller;

    public function __construct(bool $hasSeller)
    {
        $this->hasSeller = $hasSeller;
    }

    public function execute(Builder $query, IDBStorage $storage): Builder
    {
        if ($this->hasSeller) {
            $query->whereNotNull('sellers.id');
        } else {
            $query->whereNull('sellers.id');
        }

        return $query;
    }
}
