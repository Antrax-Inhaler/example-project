<?php

namespace App\Modules\UserFinance\Models\Factories;

use App\Modules\UserFinance\Contracts\Models\IUserFinance;
use App\Modules\UserFinance\Contracts\Models\IUserFinanceFactory;
use App\Modules\UserFinance\Models\UserFinance;
use Cyberma\LayerFrame\Models\Factories\ModelFactory;

class UserFinanceFactory extends ModelFactory implements IUserFinanceFactory
{
    public function createModel(): IUserFinance
    {
        return new UserFinance();
    }
}