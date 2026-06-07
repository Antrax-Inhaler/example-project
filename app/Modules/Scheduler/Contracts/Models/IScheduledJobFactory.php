<?php

namespace App\Modules\Scheduler\Contracts\Models;

use Cyberma\LayerFrame\Contracts\Models\IModelFactory;

interface IScheduledJobFactory extends IModelFactory
{
    public function createModel(array $attributes = []): IScheduledJob;
}
