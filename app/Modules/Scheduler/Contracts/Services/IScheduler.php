<?php

namespace App\Modules\Scheduler\Contracts\Services;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Carbon;

interface IScheduler
{
    public function schedule(ShouldQueue $job, Carbon $date, string $queue = 'normal', string $repeatAfter = null, int $repeats = 0);
}
