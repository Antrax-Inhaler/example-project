<?php

namespace App\Modules\Scheduler\Models\Factories;


use App\Modules\Scheduler\Contracts\Models\IScheduledJob;
use App\Modules\Scheduler\Contracts\Models\IScheduledJobFactory;
use App\Modules\Scheduler\Models\ScheduledJob;


class ScheduledJobFactory implements IScheduledJobFactory
{
    public function createModel(array $attributes = []): IScheduledJob
    {
        return new ScheduledJob($attributes);
    }
}
