<?php
/**
 * Created by Cyberma s.r.o.
 * Web: www.cyberma.net
 * User: Peter Matisko
 * Date: 23.03.2021
 */

namespace App\Modules\User\Repositories;

use App\Modules\User\Contracts\Models\IUserBilling;
use App\Modules\User\Contracts\Repositories\IUserBillingRepository;
use Cyberma\LayerFrame\Contracts\Models\IModel;
use Cyberma\LayerFrame\Contracts\Repositories\IRepository;
use Cyberma\LayerFrame\Contracts\DBStorage\IDBStorage;
use Cyberma\LayerFrame\Contracts\DBMappers\IDBMapper;
use Illuminate\Support\Collection;


class UserBillingRepository implements IUserBillingRepository
{

    private IRepository $repository;
    private IDBStorage $dbStorage;
    private IDBMapper $dbMapper;


    public function __construct(IRepository $repository, IDBStorage $dbStorage, IDBMapper $dbMapper )
    {
        $this->repository = $repository;
        $this->dbStorage = $dbStorage;
        $this->dbMapper = $dbMapper;
    }

    /**
     * @param $userId
     * @param $attributes
     * @return IUserBilling|null
     *
     * @noinspection PhpIncompatibleReturnTypeInspection
     */
    public function getByUserId($userId, $attributes = []) : ?IUserBilling
    {
        $userDB = $this->dbStorage->table($attributes)->where('user_id', $userId)->first();
        $userBilling = $this->dbMapper->demapSingle($userDB);

        return $userBilling;
    }

    /**
     * @param int $id
     * @param array $attributes
     * @return IUserBilling
     *
     * @noinspection PhpIncompatibleReturnTypeInspection
     */
    public function getById(int $id, array $attributes = []): IUserBilling
    {
        return $this->repository->getById($id, $attributes);
    }

    /**
     * @param array $allUsersIDs
     * @param array $attributes
     * @return Collection
     */
    public function getByUserIDs(array $allUsersIDs, array $attributes = []) : Collection
    {
        return $this->repository->get($attributes, ['userId', 'in', $allUsersIDs], ['perPage' => count($allUsersIDs)], []);
    }

    /**
     * @param IModel $user
     * @return IUserBilling
     *
     * @noinspection PhpIncompatibleReturnTypeInspection
     */
    public function store(IModel $userBilling): IUserBilling
    {
        return $this->repository->store($userBilling);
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
     * @param IModel $userBilling
     * @param bool $permanentDelete
     * @return int
     */
    public function delete(IModel $userBilling, bool $permanentDelete = false): int
    {
        return $this->repository->delete($userBilling, $permanentDelete);
    }

    /**
     * @param IModel $user
     * @param array $selectedAttributes
     * @return int
     * @throws \Cyberma\LayerFrame\Exceptions\CodeException
     * @throws \Cyberma\LayerFrame\Exceptions\Exception
     */
    public function patchById(IModel $userBilling, array $selectedAttributes): int
    {
        return $this->repository->patchById($userBilling, $selectedAttributes);
    }

    /**
     * @param IModel $user
     * @param array $selectedAttributes
     * @param array $conditions
     * @return int
     * @throws \Cyberma\LayerFrame\Exceptions\CodeException
     * @throws \Cyberma\LayerFrame\Exceptions\Exception
     */
    public function patchByConditions(IModel $userBilling, array $selectedAttributes, array $conditions): int
    {
        return $this->repository->patchByConditions($userBilling, $selectedAttributes, $conditions);
    }

    /**
     * @param array $attributes
     * @param array $conditions
     * @param array|string[] $orderBy
     * @param array|int[] $pagination
     * @return array
     */
    public function get(array $attributes = [],
                        array $conditions = [],
                        array $orderBy = ['attribute' => 'id', 'order' => 'desc'],
                        array $pagination = ['page' => 1, 'perPage' => 20]): Collection
    {
        return $this->repository->get($attributes, $conditions,$orderBy, $pagination);
    }

    /**
     * @param string $attribute
     * @param int|string $value
     * @param array $attributes
     * @return IUserBilling
     *
     * @noinspection PhpIncompatibleReturnTypeInspection
     */
    public function getSingle(string $attribute, int|string $value, array $attributes = []): IUserBilling
    {
        return $this->repository->getSingle($attribute, $value, $attributes);
    }
}
