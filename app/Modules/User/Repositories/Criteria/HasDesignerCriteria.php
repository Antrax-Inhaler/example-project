<?php

namespace App\Modules\User\Repositories\Criteria;

use App\Modules\Shared\Contracts\ICriteria;
use Cyberma\LayerFrame\Contracts\DBStorage\IDBStorage;
use Illuminate\Database\Query\Builder;

class HasDesignerCriteria implements ICriteria
{

    private bool $hasDesigner;

    public function __construct(bool $hasDesigner)
    {
        $this->hasDesigner = $hasDesigner;
    }

    public function execute(Builder $query, IDBStorage $storage): Builder
    {
        if ($this->hasDesigner) {
            $query->whereNotNull('designers.id');
        } else {
            $query->whereNull('designers.id');
        }

        return $query;
    }
}
