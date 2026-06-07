<?php

namespace App\Modules\Scheduler\Repositories;

use App\Modules\Scheduler\Contracts\Models\IScheduledJob;
use App\Modules\Scheduler\Contracts\Repositories\IScheduledJobRepository;
use Carbon\Carbon;
use Cyberma\LayerFrame\Contracts\DBMappers\IDBMapper;
use Cyberma\LayerFrame\Contracts\DBStorage\IDBStorage;
use Cyberma\LayerFrame\Contracts\Models\IModel;
use Cyberma\LayerFrame\Contracts\Repositories\IRepository;
use Illuminate\Support\Collection;


class ScheduledJobRepository implements IScheduledJobRepository
{
    private IRepository $repository;
    private IDBStorage $dbStorage;
    private IDBMapper $dbMapper;

    public function __construct(IRepository $repository, IDBStorage $dbStorage, IDBMapper $dbMapper)
    {

        $this->repository = $repository;
        $this->dbStorage = $dbStorage;
        $this->dbMapper = $dbMapper;
    }

    public function get(
        array $attributes = [],
        array $conditions = [],
        array $pagination = ['page' => 1, 'perPage' => 20],
        array $orderBy    = ['attribute' => 'id', 'order' => 'desc']
    ): Collection
    {
        return $this->repository->get($attributes, $conditions, $pagination, $orderBy);
    }

    public function getReadyJobs(): Collection
    {
        $now = Carbon::now()->toDateTimeString();

        return $this->repository->get([], ['runAt', 'date<=', $now]);
    }

    /**
     * @param IModel $model
     * @return IScheduledJob
     *
     * @noinspection PhpIncompatibleReturnTypeInspection
     */
    public function store(IModel $model): IScheduledJob
    {
        return $this->repository->store($model);
    }

    /**
     * The timestamp of next job to be run. This timestamp is stored to cache to avoid SQL query every minute
     *
     * @return string
     */
    public function getUpcomingTaskTimestamp(): ?string
    {
        $scheduledJob = $this->repository->get([], [], ['perPage' => 1], ['attribute' => 'runAt', 'order' => 'asc']);

        return $scheduledJob->isEmpty() ? null : $scheduledJob->first()->runAt;
    }

    /**
     * @param IModel $model
     * @param bool $permanentDelete
     * @return int
     */
    public function delete(IModel $model, bool $permanentDelete = false): int
    {
        return $this->repository->delete($model, true);
    }
}
