<?php
/**
 * Created by Cyberma s.r.o.
 * Web: www.cyberma.net
 * User: Peter Matisko
 * Date: 23.03.2021
 */

namespace App\Modules\User\Repositories;

use App\Modules\Role\Contracts\Repositories\IRoleRepository;
use App\Modules\Shared\Contracts\IHasCriteria as ContractsIHasCriteria;
use App\Modules\Shared\Traits\HasCriteria;
use App\Modules\User\Contracts\Models\IUser;
use App\Modules\User\Contracts\Repositories\IUserRepository;
use Cyberma\LayerFrame\Contracts\DBMappers\IDBMapper;
use Cyberma\LayerFrame\Contracts\DBStorage\IDBStorage;
use Cyberma\LayerFrame\Contracts\Models\IModel;
use Cyberma\LayerFrame\Contracts\Repositories\IRepository;
use Illuminate\Support\Collection;
use DB;


class UserRepository implements IUserRepository, ContractsIHasCriteria
{

    use HasCriteria;

    private IRepository $repository;
    private IDBStorage $dbStorage;
    private IDBMapper $dbMapper;
    private IRoleRepository $roleRepository;


    public function __construct(IRepository $repository, IDBStorage $dbStorage, IDBMapper $dbMapper, IRoleRepository $roleRepository)
    {
        $this->repository = $repository;
        $this->dbStorage = $dbStorage;
        $this->dbMapper = $dbMapper;
        $this->roleRepository = $roleRepository;
    }


    public function getDbStorage(): IDBStorage
    {
        return $this->dbStorage;
    }

    /**
     * @param int $id
     * @param array $attributes
     * @return IUser
     *
     * @noinspection PhpIncompatibleReturnTypeInspection
     */
    public function getById(int $id, array $attributes = []): ?IUser
    {
        $user = $this->repository->getById($id, $attributes);
        if(!$user) return null;

        $role = $this->roleRepository->getById($user->roleId);
        $user->setRole($role);

        return $user;
    }

    /**
     * @param string $email
     * @return IUser
     *
     * @noinspection PhpIncompatibleReturnTypeInspection
     */
    public function getByEmail (string $email, array $attributes = []): ?IUser
    {
        $row = $this->repository->get($attributes, ['email', $email]);
        $user = $row->first();
        
        if(!$user) return null;
        
        $role = $this->roleRepository->getById($user->roleId);
        $user->setRole($role);

        return $user;
    }

    /**
     * @param array $attributes
     * @param array $conditions
     * @return IUser|null
     *
     * @noinspection PhpIncompatibleReturnTypeInspection
     */
    public function getFirst(array $attributes = [], array $conditions = []): ?IUser
    {
        return $this->repository->getFirst($attributes, $conditions);
    }

    /**
     * @param string $username
     * @param array $attributes
     * @return IUser|null
     */
    public function getByUsername (string $username, array $attributes = []): ?IUser
    {
        $row = $this->repository->get($attributes, ['username', $username]);
        $user = $row->first();
        if(!$user) return null;

        $role = $this->roleRepository->getById($user->roleId);
        $user->setRole($role);

        return $user;
    }

    /**
     * @param array $attributes
     * @return IUser
     */
    public function getRoot (array $attributes = []): IUser
    {
        return $this->getByUsername('admin', $attributes);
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

    /**
     * @param IModel $user
     * @return IUser
     *
     * @noinspection PhpIncompatibleReturnTypeInspection
     */
    public function store(IModel $user): IUser
    {
        return $this->repository->store($user);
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
     * @param IModel $user
     * @param bool $permanentDelete
     * @return int
     */
    public function delete(IModel $user, bool $permanentDelete = false): int
    {
        return $this->repository->delete($user, $permanentDelete);
    }

    /**
     * @param IModel $user
     * @param array $selectedAttributes
     * @return int
     * @throws \Cyberma\LayerFrame\Exceptions\CodeException
     * @throws \Cyberma\LayerFrame\Exceptions\Exception
     */
    public function patchById(IModel $user, array $selectedAttributes): int
    {
        return $this->repository->patchById($user, $selectedAttributes);
    }

    /**
     * @param IModel $user
     * @param array $selectedAttributes
     * @param array $conditions
     * @return int
     * @throws \Cyberma\LayerFrame\Exceptions\CodeException
     * @throws \Cyberma\LayerFrame\Exceptions\Exception
     */
    public function patchByConditions(IModel $user, array $selectedAttributes, array $conditions): int
    {
        return $this->repository->patchByConditions($user, $selectedAttributes, $conditions);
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
     * @param array $conditions
     * @param array $columnNames
     * @return Collection
     */
    public function getByConditions(array $conditions, array $columnNames = []): Collection
    {
        return $this->dbStorage->queryByConditions($conditions, $columnNames)->get();
    }

    /**
     * @param string $attribute
     * @param int|string $value
     * @param array $attributes
     * @return IUser
     *
     * @noinspection PhpIncompatibleReturnTypeInspection
     */
    public function getSingle(string $attribute, int|string $value, array $attributes = []): IUser
    {
        return $this->repository->getSingle($attribute, $value, $attributes);
    }

    /**
     * @param array $usersIDs
     * @param array $attributes
     * @param array $pagination
     * @return Collection
     */
    public function getUsersByIDs(array $usersIDs, array $attributes = [], array $pagination = ['page' => 1, 'perPage' => 20]): Collection
    {
        return $this->repository->get($attributes, ['id', 'in', $usersIDs], [], $pagination, 'id');
    }
}
