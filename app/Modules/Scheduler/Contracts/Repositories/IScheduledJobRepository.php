<?php

namespace App\Modules\Scheduler\Contracts\Repositories;


use App\Modules\Scheduler\Contracts\Models\IScheduledJob;
use Cyberma\LayerFrame\Contracts\Models\IModel;
use Illuminate\Support\Collection;

interface IScheduledJobRepository
{
    public function get(
        array $attributes = [],
        array $conditions = [],
        array $pagination = ['page' => 1, 'perPage' => 20],
        array $orderBy    = ['attribute' => 'id', 'order' => 'desc']
    ): Collection;

    public function getReadyJobs(): Collection;

    /**
     * The timestamp of next job to be run. This timestamp is stored to cache to avoid SQL query every minute
     *
     * @return string
     */
    public function getUpcomingTaskTimestamp(): ?string;

    public function store(IModel $model): IScheduledJob;

    public function delete(IModel $model, bool $permanentDelete = false): int;
}
