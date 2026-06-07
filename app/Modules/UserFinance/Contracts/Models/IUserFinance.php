<?php

namespace App\Modules\UserFinance\Contracts\Models;

use Cyberma\LayerFrame\Contracts\Models\IModel;

interface IUserFinance extends IModel
{
    public function getUserId(): int;
    public function setUserId(int $userId): void;
    
    public function getBalance(): float;
    public function setBalance(float $balance): void;
    
    public function getCoins(): float;
    public function setCoins(float $coins): void;
    
    public function getBonusCoins(): float;
    public function setBonusCoins(float $bonusCoins): void;
    
    public function getCurrency(): string;
    public function setCurrency(string $currency): void;
}