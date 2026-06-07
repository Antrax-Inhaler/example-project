<?php

namespace App\Modules\<%= moduleName %>ss\Providers;

use App\Modules\<%= moduleName %>s\Contracts\ModelMaps\I<%= modelName %>Map;
use App\Modules\<%= moduleName %>s\Contracts\Models\Factories\I<%= modelName %>Factory;
use App\Modules\<%= moduleName %>s\Contracts\Models\I<%= modelName %>;
use App\Modules\<%= moduleName %>s\Contracts\Repositories\I<%= modelName %>Repository;
use App\Modules\<%= moduleName %>s\ModelMaps\<%= modelName %>Map;
use App\Modules\<%= moduleName %>s\Models\Factories\<%= modelName %>Factory;
use App\Modules\<%= moduleName %>s\Models\<%= modelName %>;
use App\Modules\<%= moduleName %>s\Repositories\<%= modelName %>Repository;
use Cyberma\LayerFrame\Contracts\DBMappers\IDBMapper;
use Cyberma\LayerFrame\Contracts\DBStorage\IDBStorage;
use Cyberma\LayerFrame\Contracts\Repositories\IRepository;
use Illuminate\Foundation\Application;
use Illuminate\Support\ServiceProvider;

class <%= modelName %>ServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton(I<%= modelName %>::class, <%= modelName %>::class);
        $this->app->singleton(I<%= modelName %>Map::class, <%= modelName %>Map::class);
        $this->app->singleton(I<%= modelName %>Factory::class, <%= modelName %>Factory::class);

        $this->app->singleton(I<%= modelName %>Repository::class, function(Application $app) {
            $<%= modelNameLower %>Map = $app->make(I<%= modelName %>Map::class);
            $<%= modelNameLower %>Factory = $app->make(I<%= modelName %>Factory::class);
            $<%= modelNameLower %>DBMapper = $app->make(IDBMapper::class, ['modelMap' => $<%= modelNameLower %>Map, 'modelFactory' => $<%= modelNameLower %>Factory]);
            $<%= modelNameLower %>DBStorage = $app->make(IDBStorage::class, ['modelMap' => $<%= modelNameLower %>Map]);
            $dbStorage = $app->make(IDBStorage::class, ['modelMap' => $<%= modelNameLower %>Map]);
            $baseRepository = $app->make(IRepository::class, [
                'dbStorage' => $dbStorage, 'dbMapper' => $<%= modelNameLower %>DBMapper, 'modelFactory' => $<%= modelNameLower %>Factory, 'modelMap' => $<%= modelNameLower %>Map]);

            return new <%= modelName %>Repository($baseRepository, $<%= modelNameLower %>DBStorage, $<%= modelNameLower %>DBMapper);
        });
    }
}
