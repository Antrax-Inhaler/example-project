<?php

return [
    App\Providers\AppServiceProvider::class,
    App\Providers\AuthServiceProvider::class,
    App\Providers\EventServiceProvider::class,

    Cyberma\LayerFrame\Providers\LayerFrameServiceProvider::class,
    App\Modules\Scheduler\Providers\SchedulerServiceProvider::class,
    App\Modules\User\Providers\UserServiceProvider::class,
    App\Modules\Role\Providers\RoleServiceProvider::class,
    App\Modules\UserNote\Providers\UserNoteServiceProvider::class,
];
