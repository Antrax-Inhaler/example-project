<?php

namespace App\Modules\Role\Contracts\Repositories;

use App\Modules\Role\Contracts\Models\IRole;
use Cyberma\LayerFrame\Contracts\Models\IModel;
use Illuminate\Support\Collection;

interface IRoleRepository
{

    /**
     * @param int $id
     * @param array $attributes
     * @return IRole
     */
    public function getById(int $id, array $attributes = []): IRole;

    /**
     * @return int|null
     */
    public function getRegularRoleId(): ?int;

    /**
     * @param array $attributes
     * @param array $conditions
     * @param array $orderBy
     * @param array $pagination
     * @return Collection
     */
    public function get(array $attributes = [],
                        array $conditions = [],
                        array $orderBy = ['attribute' => 'id', 'order' => 'desc'],
                        array $pagination = ['page' => 1, 'perPage' => 20]): Collection;

    /**
     * @param array $conditions
     * @return int
     */
    public function getCount(array $conditions = []): int;

    /**
     * @param IModel $invoice
     * @return IRole
     */
    public function store(IModel $invoice): IRole;

    /**
     * @param int $id
     * @param bool $permanentDelete
     * @return int
     */
    public function deleteById(int $id, bool $permanentDelete = false): int;

    /**
     * @param string $keywords
     * @param array $searchedAttributes
     * @param array $attributes
     * @param array $pagination
     * @param array $orderBy
     * @return Collection
     */
    public function searchInAttributes(string $keywords, array $searchedAttributes, array $attributes = [],
                                       array  $pagination = [], array $orderBy = []): Collection;
}
