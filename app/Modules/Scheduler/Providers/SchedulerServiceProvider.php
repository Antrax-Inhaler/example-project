<?php

namespace App\Modules\Scheduler\Providers;

use App\Modules\Scheduler\Contracts\ModelMaps\IScheduledJobMap;
use App\Modules\Scheduler\Contracts\Models\IScheduledJobFactory;
use App\Modules\Scheduler\Contracts\Repositories\IScheduledJobRepository;
use App\Modules\Scheduler\Contracts\Services\IScheduler;
use App\Modules\Scheduler\ModelMaps\ScheduledJobMap;
use App\Modules\Scheduler\Models\Factories\ScheduledJobFactory;
use App\Modules\Scheduler\Repositories\ScheduledJobRepository;
use App\Modules\Scheduler\Services\Scheduler;
use Cyberma\LayerFrame\Contracts\DBMappers\IDBMapper;
use Cyberma\LayerFrame\Contracts\DBStorage\IDBStorage;
use Cyberma\LayerFrame\Contracts\Repositories\IRepository;
use Illuminate\Contracts\Support\DeferrableProvider;
use Illuminate\Foundation\Application;
use Illuminate\Support\ServiceProvider;


class SchedulerServiceProvider extends ServiceProvider implements DeferrableProvider
{
    public function register()
    {
        $this->app->bind(IScheduler::class, Scheduler::class);

        $this->app->singleton(IScheduledJobFactory::class, ScheduledJobFactory::class);
        $this->app->singleton(IScheduledJobMap::class, ScheduledJobMap::class);
        $this->app->singleton(IScheduledJobRepository::class, function(Application $app) {

            $scheduledJobFactory = $app->make(IScheduledJobFactory::class);
            $scheduledJobMap = $app->make(IScheduledJobMap::class);
            $scheduledJobDBMapper = $app->make(IDBMapper::class, [
                'modelMap' => $scheduledJobMap,
                'modelFactory' => $scheduledJobFactory
            ]);
            $dbStorage = $app->make(IDBStorage::class, ['modelMap' => $scheduledJobMap]);
            $baseRepository = $app->make(IRepository::class, [
                'dbStorage' => $dbStorage,
                'dbMapper' => $scheduledJobDBMapper,
                'modelFactory' => $scheduledJobFactory,
                'modelMap' => $scheduledJobMap
            ]);

            return new ScheduledJobRepository($baseRepository, $dbStorage, $scheduledJobDBMapper);
        });
    }

    public function provides()
    {
        return [
            IScheduler::class,
            IScheduledJobFactory::class,
            IScheduledJobMap::class,
            IScheduledJobRepository::class,
        ];
    }
}
