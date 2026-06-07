<?php

namespace App\Modules\Shared\Contracts;

use Cyberma\LayerFrame\Contracts\DBStorage\IDBStorage;
use Illuminate\Support\Collection;

interface IHasCriteria
{
    public function getDbStorage(): IDBStorage;

    public function beginQuery(): self;

    /**
     * @param ICriteria|Closure  $criteria
     * @return self
     */
    public function pushCriteria($criteria): self;

    public function popCriteria(): self;

    public function all(): Collection;
}
