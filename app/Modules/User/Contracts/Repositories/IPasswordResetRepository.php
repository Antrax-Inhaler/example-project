<?php
/**
 * Created by Cyberma s.r.o.
 * Web: www.cyberma.net
 * User: James Malatabon
 * Date: 08.27.2021
 */

namespace App\Modules\User\Contracts\Repositories;

use App\Modules\User\Contracts\Models\IPasswordReset;
use Cyberma\LayerFrame\Contracts\Models\IModel;


interface IPasswordResetRepository
{

    /**
     * @param int $id
     * @param array $attributes
     * @return IPasswordReset
     *
     */
    public function getById(int $id, array $attributes = []): IPasswordReset;

    /**
     * @param int $userId
     * @param string $token
     * @param array $attributes
     * @return IPasswordReset|null
     *
     */
    public function getByToken (string $token, array $attributes = []) : ?IPasswordReset;

    /**
     * @param IModel $passReset
     * @return IPasswordReset
     *
     */
    public function store(IModel $passReset): IPasswordReset;

    /**
     * @param IModel $passReset
     * @param array $selectedAttributes
     * @return int
     * @throws \Cyberma\LayerFrame\Exceptions\CodeException
     * @throws \Cyberma\LayerFrame\Exceptions\Exception
     */
    public function patchById(IModel $passReset, array $selectedAttributes): int;

    /**
     * @param IModel $passReset
     * @param array $selectedAttributes
     * @param array $conditions
     * @return int
     * @throws \Cyberma\LayerFrame\Exceptions\CodeException
     * @throws \Cyberma\LayerFrame\Exceptions\Exception
     */
    public function patchByConditions(IModel $passReset, array $selectedAttributes, array $conditions): int;
}
