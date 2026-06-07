<?php

namespace App\Modules\Role\Providers;

use App\Modules\Role\Contracts\ModelMaps\IRoleMap;
use App\Modules\Role\Contracts\Models\IRole;
use App\Modules\Role\Contracts\Models\IRoleFactory;
use App\Modules\Role\Contracts\Repositories\IRoleRepository;
use App\Modules\Role\ModelMaps\RoleMap;
use App\Modules\Role\Models\Role;
use App\Modules\Role\Models\Factories\RoleFactory;
use App\Modules\Role\Repositories\RoleRepository;
use Illuminate\Support\ServiceProvider;
use Illuminate\Foundation\Application;
use Cyberma\LayerFrame\Contracts\DBMappers\IDBMapper;
use Cyberma\LayerFrame\Contracts\DBStorage\IDBStorage;
use Cyberma\LayerFrame\Contracts\Repositories\IRepository;


class RoleServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton(IRole::class, Role::class);
        $this->app->singleton(IRoleMap::class, RoleMap::class);
        $this->app->singleton(IRoleFactory::class, RoleFactory::class);


        $this->app->singleton(IRoleRepository::class, function(Application $app) {
            $roleMap = $app->make(IRoleMap::class);
            $roleFactory = $app->make(IRoleFactory::class);
            $roleDBMapper = $app->make(IDBMapper::class, ['modelMap' => $roleMap, 'modelFactory' => $roleFactory]);
            $dbStorage = $app->make(IDBStorage::class, ['modelMap' => $roleMap]);
            $baseRepository = $app->make(IRepository::class, [
                'dbStorage' => $dbStorage, 'dbMapper' => $roleDBMapper, 'modelFactory' => $roleFactory, 'modelMap' => $roleMap]);

            return new RoleRepository($baseRepository, $dbStorage, $roleDBMapper);
        });
    }
}
