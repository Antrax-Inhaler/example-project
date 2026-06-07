<?php

namespace Database\Factories;

use App\Modules\Filesystem\FsCommander\ModelMaps\FolderMap;
use Cyberma\LayerFrame\Contracts\ModelMaps\IModelMap;
use Cyberma\LayerFrame\Contracts\Models\IModelFactory;
use Database\Factories\Common\Factory;

class FolderFactory extends Factory
{
    public function definition(): array
    {
        $folderName = $this->faker->word;
        return [
            'name' => $folderName,
            'storageId' => 3,
            'parentId' => null,
            'path' => [null, $folderName],
        ];
    }

    function modelMap(): IModelMap
    {
        return new FolderMap();
    }

    function modelFactory(): IModelFactory
    {
        return new \App\Modules\Filesystem\FsCommander\Models\Factories\FolderFactory(
            new \App\Modules\Filesystem\FsCommander\FsPermissions\FolderPermissions()
        );
    }

}
