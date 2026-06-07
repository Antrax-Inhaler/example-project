<?php

namespace App\Modules\Scheduler\ModelMaps;

use App\Modules\Scheduler\Contracts\ModelMaps\IScheduledJobMap;
use Cyberma\LayerFrame\ModelMaps\ModelMap;


class ScheduledJobMap extends ModelMap implements IScheduledJobMap
{
    const TABLE = 'jobs_scheduled';

    const ATTRIBUTES_MAP = [
        'id' => 'id',
        'queue' => 'queue',
        'payload' => 'payload',
        'runAt' => 'run_at',
        'repeatAfter' => 'repeat_after',
        'repeats' => 'repeats',
        'createdAt' => 'created_at',
        'updatedAt' => 'updated_at',
    ];
}
