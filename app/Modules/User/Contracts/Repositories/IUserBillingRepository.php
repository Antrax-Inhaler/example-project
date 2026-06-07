<?php
/**
 * Created by Cyberma s.r.o.
 * Web: www.cyberma.net
 * User: Peter Matisko
 * Date: 27.02.2021
 */

namespace App\Modules\User\Contracts\Repositories;

use App\Modules\User\Contracts\Models\IUserBilling;
use Cyberma\LayerFrame\Contracts\Models\IModel;
use Illuminate\Support\Collection;


interface IUserBillingRepository
{
    /**
     * @param int $id
     * @param array $attributes
     * @return IUserBilling
     *
     */
    public function getById(int $id, array $attributes = []): IUserBilling;

    /**
     * @param array $allUsersIDs
     * @param array $attributes
     * @return Collection
     */
    public function getByUserIDs(array $allUsersIDs, array $attributes = []): Collection;

    /**
     * @param IModel $userBilling
     * @return IUserBilling
     *
     */
    public function store(IModel $userBilling): IUserBilling;

    /**
     * @param int $id
     * @param bool $permanentDelete
     * @return int
     */
    public function deleteById(int $id, bool $permanentDelete = false): int;

    /**
     * @param IModel $userBilling
     * @param bool $permanentDelete
     * @return int
     */
    public function delete(IModel $userBilling, bool $permanentDelete = false): int;

    /**
     * @param IModel $userBilling
     * @param array $selectedAttributes
     * @return int
     * @throws \Cyberma\LayerFrame\Exceptions\CodeException
     * @throws \Cyberma\LayerFrame\Exceptions\Exception
     */
    public function patchById(IModel $userBilling, array $selectedAttributes): int;

    /**
     * @param IModel $userBilling
     * @param array $selectedAttributes
     * @param array $conditions
     * @return int
     * @throws \Cyberma\LayerFrame\Exceptions\CodeException
     * @throws \Cyberma\LayerFrame\Exceptions\Exception
     */
    public function patchByConditions(IModel $userBilling, array $selectedAttributes, array $conditions): int;

    /**
     * @param array $attributes
     * @param array $conditions
     * @param array|string[] $orderBy
     * @param array|int[] $pagination
     * @return array
     */
    public function get(array $attributes = [], array $conditions = [], array $orderBy = ['attribute' => 'id', 'order' => 'desc'], array $pagination = ['page' => 1, 'perPage' => 20]): Collection;

    /**
     * @param string $attribute
     * @param int|string $value
     * @param array $attributes
     * @return IUserBilling
     *
     */
    public function getSingle(string $attribute, int|string $value, array $attributes = []): IUserBilling;


    public function getByUserId(int $userId, array $attributes = []) : ? IUserBilling;
}
