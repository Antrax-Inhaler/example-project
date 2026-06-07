<?php

namespace App\Modules\Shared\Traits;

use App\Modules\Shared\Contracts\ICriteria;
use Closure;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;

trait HasCriteria
{
    public ?Builder $query = null;

    public $criteria = [];


    public function beginQuery(): self
    {
        $this->query = $this->getDbStorage()->table();
        return $this;
    }

    /**
     * @param ICriteria|Closure  $criteria
     * @return self
     */
    public function pushCriteria($criteria): self
    {
        $this->criteria[] = $criteria;
        return $this;
    }


    public function popCriteria(): self
    {
        array_pop($this->criteria);
        return $this;
    }


    public function all(): Collection
    {
        $this->applyCriteria();
        return $this->query->get();
    }


    public function applyCriteria()
    {
        foreach ($this->criteria as $criteria) {
            if ($criteria instanceof Closure) {
                $criteria($this->query, $this->getDbStorage());
            } elseif ($criteria instanceof ICriteria) {
                $criteria->execute($this->query, $this->getDbStorage());
            }
        }
    }
}
