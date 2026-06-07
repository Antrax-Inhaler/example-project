<?php

namespace App\Modules\UserFinance\Models;

use App\Modules\UserFinance\Contracts\Models\IUserFinance;
use Cyberma\LayerFrame\Models\Model;

class UserFinance extends Model implements IUserFinance
{
    protected $table = 'user_finances';
    
    protected $fillable = [
        'user_id', 'balance', 'coins', 'bonusCoins', 'currency'
    ];
    
    protected $casts = [
        'balance' => 'decimal:2',
        'coins' => 'decimal:2',
        'bonusCoins' => 'decimal:2',
    ];
    
    public function getUserId(): int
    {
        return $this->user_id;
    }
    
    public function setUserId(int $userId): void
    {
        $this->user_id = $userId;
    }
    
    public function getBalance(): float
    {
        return (float) $this->balance;
    }
    
    public function setBalance(float $balance): void
    {
        $this->balance = $balance;
    }
    
    public function getCoins(): float
    {
        return (float) $this->coins;
    }
    
    public function setCoins(float $coins): void
    {
        $this->coins = $coins;
    }
    
    public function getBonusCoins(): float
    {
        return (float) $this->bonusCoins;
    }
    
    public function setBonusCoins(float $bonusCoins): void
    {
        $this->bonusCoins = $bonusCoins;
    }
    
    public function getCurrency(): string
    {
        return $this->currency;
    }
    
    public function setCurrency(string $currency): void
    {
        $this->currency = $currency;
    }
}