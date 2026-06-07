<?php

namespace App\Modules\UserFinance\Contracts\Repositories;

use App\Modules\UserFinance\Contracts\Models\IUserFinance;
use Cyberma\LayerFrame\Contracts\Repositories\IRepository;

/**
 * @extends IRepository<IUserFinance>
 */
interface IUserFinanceRepository extends IRepository
{
    public function getByUserId(int $userId): ?IUserFinance;
}