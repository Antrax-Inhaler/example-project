<?php

namespace App\Modules\<%= moduleName %>s\Repositories;

use App\Modules\<%= moduleName %>s\Contracts\Models\I<%= modelName %>;
use App\Modules\<%= moduleName %>s\Contracts\Repositories\I<%= modelName %>Repository;
use Cyberma\LayerFrame\Contracts\DBMappers\IDBMapper;
use Cyberma\LayerFrame\Contracts\DBStorage\IDBStorage;
use Cyberma\LayerFrame\Contracts\Models\IModel;
use Cyberma\LayerFrame\Contracts\Repositories\IRepository;
use Illuminate\Support\Collection;


class <%= modelName %>Repository implements I<%= modelName %>Repository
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

    /**
     * @param int $id
     * @param array $attributes
     * @return I<%= modelName %>
     *
     * @noinspection PhpIncompatibleReturnTypeInspection
     */
    public function getById(int $id, array $attributes = []): I<%= modelName %>
    {
        return $this->repository->getById($id, $attributes);
    }

    /**
     * @param IModel $<%= modelNameLower %>
     * @return I<%= modelName %>
     *
     * @noinspection PhpIncompatibleReturnTypeInspection
     */
    public function store(IModel $<%= modelNameLower %>): I<%= modelName %>
    {
        return $this->repository->store($<%= modelNameLower %>);
    }

    /**
     * @param array $attributes
     * @param array $conditions
     * @param array|string[] $orderBy
     * @param array|int[] $pagination
     * @return Collection
     */
    public function get(array $attributes = [],
                        array $conditions = [],
                        array $orderBy = ['attribute' => 'id', 'order' => 'desc'],
                        array $pagination = ['page' => 1, 'perPage' => 20]): Collection
    {
        return $this->repository->get($attributes, $conditions, $orderBy, $pagination);
    }

    /**
     * @param int $id
     * @param bool $permanentDelete
     * @return int
     */
    public function deleteById(int $id, bool $permanentDelete = false): int
    {
        return $this->repository->deleteById($id, $permanentDelete);
    }

    /**
     * @param IModel $model
     * @param array $selectedAttributes
     * @return int -number of affected rows
     * @throws \Cyberma\LayerFrame\Exceptions\CodeException
     * @throws \Cyberma\LayerFrame\Exceptions\Exception
     */
    public function patchById(IModel $model, array $selectedAttributes): int
    {
        return $this->repository->patchById($model, $selectedAttributes);
    }
}
