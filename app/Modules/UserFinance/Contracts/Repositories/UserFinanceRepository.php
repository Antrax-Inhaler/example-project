<?php

namespace App\Modules\UserFinance\Repositories;

use App\Modules\UserFinance\Contracts\Models\IUserFinance;
use App\Modules\UserFinance\Contracts\Repositories\IUserFinanceRepository;
use Cyberma\LayerFrame\Repositories\Repository;

class UserFinanceRepository extends Repository implements IUserFinanceRepository
{
    public function getByUserId(int $userId): ?IUserFinance
    {
        return $this->findOneBy(['user_id' => $userId]);
    }
}