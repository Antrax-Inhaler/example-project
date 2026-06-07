<?php

namespace Database\Factories;

use App\Modules\Role\ModelMaps\RoleMap;
use Cyberma\LayerFrame\Contracts\ModelMaps\IModelMap;
use Cyberma\LayerFrame\Contracts\Models\IModelFactory;
use Database\Factories\Common\Factory;

class RoleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'roleName' => 'root',
            'permissions' => json_encode([
                'addUsers',
                'deleteUsers',
                'uploadImages',
                'uploadImagesForOthers',
                'seeAllProfiles',
                'root',
                'changeUsernames',
                'approveSuggestions',
                'voteSuggestions',
                'addNews',
                'seeIPN',
                'canCopyFiles',
                'canDeleteFiles'
            ]),
            'description' => 'All permissions',
            'fsPermissions' => json_encode(['groups' => ['root']]),
        ];
    }

    function modelMap(): IModelMap
    {
        return new RoleMap();
    }

    function modelFactory(): IModelFactory
    {
        return new \App\Modules\Role\Models\Factories\RoleFactory();
    }

}
