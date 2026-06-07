<?php

namespace App\Modules\UserFinance\ModelMaps;

use App\Modules\UserFinance\Contracts\ModelMaps\IUserFinanceMap;
use Cyberma\LayerFrame\ModelMaps\ModelMap;

class UserFinanceMap extends ModelMap implements IUserFinanceMap
{
    protected array $map = [
        'id' => 'id',
        'user_id' => 'userId',
        'balance' => 'balance',
        'coins' => 'coins',
        'bonusCoins' => 'bonusCoins',
        'currency' => 'currency',
        'created_at' => 'createdAt',
        'updated_at' => 'updatedAt',
    ];
}