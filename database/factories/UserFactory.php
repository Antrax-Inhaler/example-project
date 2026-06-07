<?php

namespace Database\Factories;

use App\Modules\User\ModelMaps\UserMap;
use Cyberma\LayerFrame\Contracts\ModelMaps\IModelMap;
use Cyberma\LayerFrame\Contracts\Models\IModelFactory;
use Database\Factories\Common\Factory;

class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'roleId' => 1,
            'username' => $this->faker->userName,
            'firstName' => $this->faker->firstName,
            'email' => $this->faker->email,
            'password' => $this->faker->password,
            'registrationLocation' => '{}',
        ];
    }

    function modelMap(): IModelMap
    {
        return new UserMap();
    }

    function modelFactory(): IModelFactory
    {
        return new \App\Modules\User\Models\Factories\UserFactory();
    }
}
