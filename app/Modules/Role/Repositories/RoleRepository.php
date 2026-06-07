<?php

namespace App\Modules\Role\Repositories;

use App\Modules\Role\Contracts\Models\IRole;
use App\Modules\Role\Contracts\Repositories\IRoleRepository;
use Cyberma\LayerFrame\Contracts\DBMappers\IDBMapper;
use Cyberma\LayerFrame\Contracts\DBStorage\IDBStorage;
use Cyberma\LayerFrame\Contracts\Models\IModel;
use Cyberma\LayerFrame\Contracts\Repositories\IRepository;
use Illuminate\Support\Collection;


class RoleRepository implements IRoleRepository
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
     * @return IRole
     */
    public function getById(int $id, array $attributes = []): IRole
    {
        return $this->repository->getById($id, $attributes);
    }

    /**
     * @return int
     */
    public function getRegularRoleId(): ?int
    {
        $reponse = $this->get(['id'], ['roleName', 'regular'])->first();

        return $reponse->id;
    }

    /**
     * @param array $attributes
     * @param array $conditions
     * @param int[] $pagination
     * @param string[] $orderBy
     * @return Collection
     */
    public function get(array $attributes = [],
                        array $conditions = [],
                        array $pagination = [/*'page' => 1, 'perPage' => 20*/],
                        array $orderBy = [/*'attribute' => 'id', 'order' => 'desc'*/]): Collection
    {
        return $this->repository->get($attributes, $conditions, $pagination, $orderBy);
    }

    /**
     * @param array $conditions
     * @return int
     */
    public function getCount(array $conditions = []): int
    {
        return $this->repository->getCount($conditions);
    }

    /**
     * @param IModel $invoice
     * @return IRole
     */
    public function store(IModel $invoice): IRole
    {
        return $this->repository->store($invoice);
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
     * @param string $keywords
     * @param array $searchedAttributes
     * @param array $attributes
     * @param array $pagination
     * @param array $orderBy
     * @return Collection
     */
    public function searchInAttributes(string $keywords, array $searchedAttributes, array $attributes = [],
                                       array  $pagination = [], array $orderBy = []): Collection
    {
        return $this->repository->searchInAttributes($keywords, $searchedAttributes, $attributes, $pagination, $orderBy);
    }

}
