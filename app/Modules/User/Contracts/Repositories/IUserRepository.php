<?php
/**
 * Created by Cyberma s.r.o.
 * Web: www.cyberma.net
 * User: Peter Matisko
 * Date: 27.02.2021
 */

namespace App\Modules\User\Contracts\Repositories;

use App\Modules\User\Contracts\Models\IUser;
use Cyberma\LayerFrame\Contracts\Models\IModel;
use Illuminate\Support\Collection;


interface IUserRepository
{

    /**
     * @param int $id
     * @param array $attributes
     * @return IUser
     *
     */
    public function getById(int $id, array $attributes = []): ?IUser;

    /**
     * @param string $email
     * @return IUser
     *
     */
    public function getByEmail(string $email, array $attributes = []): ?IUser;

    /**
     * @param array $attributes
     * @param array $conditions
     * @return IUser|null
     */
    public function getFirst(array $attributes = [], array $conditions = []): ?IUser;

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

    /**
     * @param string $username
     * @param array $attributes
     * @return IUser|null
     */
    public function getByUsername (string $username, array $attributes = []): ?IUser;

    /**
     * @param array $attributes
     * @return IUser
     */
    public function getRoot (array $attributes = []): IUser;

    /**
     * @param IModel $user
     * @return IUser
     *
     */
    public function store(IModel $user): IUser;

    /**
     * @param int $id
     * @param bool $permanentDelete
     * @return int
     */
    public function deleteById(int $id, bool $permanentDelete = false): int;

    /**
     * @param IModel $user
     * @param bool $permanentDelete
     * @return int
     */
    public function delete(IModel $user, bool $permanentDelete = false): int;

    /**
     * @param IModel $user
     * @param array $selectedAttributes
     * @return int
     * @throws \Cyberma\LayerFrame\Exceptions\CodeException
     * @throws \Cyberma\LayerFrame\Exceptions\Exception
     */
    public function patchById(IModel $user, array $selectedAttributes): int;

    /**
     * @param IModel $user
     * @param array $selectedAttributes
     * @param array $conditions
     * @return int
     * @throws \Cyberma\LayerFrame\Exceptions\CodeException
     * @throws \Cyberma\LayerFrame\Exceptions\Exception
     */
    public function patchByConditions(IModel $user, array $selectedAttributes, array $conditions): int;

    /**
     * @param array $conditions
     * @return int
     */
    public function getCount(array $conditions = []): int;

    /**
     * @param array $attributes
     * @param array $conditions
     * @param string[] $orderBy
     * @param int[] $pagination
     * @return Collection
     */
    public function get(array $attributes = [], array $conditions = [], array $pagination = ['page' => 1, 'perPage' => 20], array $orderBy = ['attribute' => 'id', 'order' => 'desc']): Collection;

    /**
     * @param array $conditions
     * @param array $columnNames
     * @return Collection
     */
    public function getByConditions(array $conditions, array $columnNames = []): Collection;

    /**
     * @param string $attribute
     * @param int|string $value
     * @param array $attributes
     * @return IUser
     *
     */
    public function getSingle(string $attribute, int|string $value, array $attributes = []): IUser;

    /**
     * @param array $usersIDs
     * @param array $attributes
     * @return Collection
     */
    public function getUsersByIDs(array $usersIDs, array $attributes = [], array $pagination = ['page' => 1, 'perPage' => 20]): Collection;
}
