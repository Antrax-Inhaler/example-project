<?php
// app/Modules/UserNote/Providers/UserNoteServiceProvider.php

namespace App\Modules\UserNote\Providers;

use App\Modules\UserNote\Contracts\ModelMaps\IUserNoteMap;
use App\Modules\UserNote\Contracts\Models\IUserNoteFactory;
use App\Modules\UserNote\Contracts\Repositories\IUserNoteRepository;
use App\Modules\UserNote\ModelMaps\UserNoteMap;
use App\Modules\UserNote\Models\Factories\UserNoteFactory;
use App\Modules\UserNote\Repositories\UserNoteRepository;
use App\Modules\UserNote\Services\UserNotesService;
use Cyberma\LayerFrame\Contracts\DBMappers\IDBMapper;
use Cyberma\LayerFrame\Contracts\DBStorage\IDBStorage;
use Cyberma\LayerFrame\Contracts\Repositories\IRepository;
use Illuminate\Foundation\Application;
use Illuminate\Support\ServiceProvider;

class UserNoteServiceProvider extends ServiceProvider
{
public function register(): void
{
    // DELETE these 6 lines — they were accidentally pasted outside the closure:
    // $app->make(IRepository::class, [
    //     'dbStorage'    => $dbStorage,
    //     'dbMapper'     => $dbMapper,
    //     'modelFactory' => $factory,
    //     'modelMap'     => $map,
    // ]);

    $this->app->singleton(IUserNoteFactory::class, UserNoteFactory::class);
    $this->app->singleton(IUserNoteMap::class, UserNoteMap::class);

    $this->app->singleton(IUserNoteRepository::class, function (Application $app) {
        $factory  = $app->make(IUserNoteFactory::class);
        $map      = $app->make(IUserNoteMap::class);

        $dbMapper = $app->make(IDBMapper::class, [
            'modelMap'     => $map,
            'modelFactory' => $factory,
        ]);

        $dbStorage = $app->make(IDBStorage::class, ['modelMap' => $map]);

        $baseRepository = $app->make(IRepository::class, [
            'dbStorage'    => $dbStorage,
            'dbMapper'     => $dbMapper,
            'modelFactory' => $factory,
            'modelMap'     => $map,
        ]);

return new UserNoteRepository($baseRepository, $dbStorage, $dbMapper, $factory);    });

    $this->app->singleton(UserNotesService::class, UserNotesService::class);
}
}