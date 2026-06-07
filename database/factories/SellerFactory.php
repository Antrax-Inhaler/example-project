<?php

namespace Database\Factories;

use App\Modules\Seller\ModelMaps\SellerMap;
use Cyberma\LayerFrame\Contracts\ModelMaps\IModelMap;
use Cyberma\LayerFrame\Contracts\Models\IModelFactory;
use Database\Factories\Common\Factory;

class SellerFactory extends Factory
{
    public function definition(): array
    {
        return [
            'earnedMoney' => $this->faker->randomFloat(2, 20, 100),
            'lastPayment' => $this->faker->dateTimeThisMonth,
            'paymentHistory' => [
                $this->faker->paragraph,
                $this->faker->paragraph,
            ],
            'agreedTerms' => $this->faker->dateTimeThisMonth,
            'agreement' => [
                $this->faker->paragraph,
                $this->faker->paragraph,
            ],
            'about' => $this->faker->paragraph,
        ];
    }

    function modelMap(): IModelMap
    {
        return new SellerMap();
    }

    function modelFactory(): IModelFactory
    {
        return new \App\Modules\Seller\Models\Factories\SellerFactory();
    }

}
