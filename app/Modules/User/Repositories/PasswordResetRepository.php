<?php
/**
 * Created by Cyberma s.r.o.
 * User: James Malatabon
 * Date: 08.27.2021
 */

namespace App\Modules\User\Repositories;

use App\Modules\User\Contracts\Models\IPasswordReset;
use App\Modules\User\Contracts\Repositories\IPasswordResetRepository;
use Cyberma\LayerFrame\Contracts\DBMappers\IDBMapper;
use Cyberma\LayerFrame\Contracts\DBStorage\IDBStorage;
use Cyberma\LayerFrame\Contracts\Models\IModel;
use Cyberma\LayerFrame\Contracts\Repositories\IRepository;


class PasswordResetRepository implements IPasswordResetRepository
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
     * @return IPasswordReset
     */
    public function getById(int $id, array $attributes = []): IPasswordReset
    {
        return $this->repository->getById($id, $attributes);
    }

    /**
     * @param string $token
     * @param array $attributes
     * @return IPasswordReset|null
     */
    public function getByToken (string $token, array $attributes = []) : ?IPasswordReset
    {
        $conditions = ['token', $token];

        $row = $this->repository->get($attributes, $conditions);

        return $row->first();
    }

    /**
     * @param IModel $passReset
     * @return IPasswordReset
     */
    public function store(IModel $passReset): IPasswordReset
    {
        return $this->repository->store($passReset);
    }

    /**
     * @param IModel $passReset
     * @param array $selectedAttributes
     * @return int
     * @throws \Cyberma\LayerFrame\Exceptions\CodeException
     * @throws \Cyberma\LayerFrame\Exceptions\Exception
     */
    public function patchById(IModel $passReset, array $selectedAttributes): int
    {
        return $this->repository->patchById($passReset, $selectedAttributes);
    }

    /**
     * @param IModel $passReset
     * @param array $selectedAttributes
     * @param array $conditions
     * @return int
     * @throws \Cyberma\LayerFrame\Exceptions\CodeException
     * @throws \Cyberma\LayerFrame\Exceptions\Exception
     */
    public function patchByConditions(IModel $passReset, array $selectedAttributes, array $conditions): int
    {
        return $this->repository->patchByConditions($passReset, $selectedAttributes, $conditions);
    }

}
