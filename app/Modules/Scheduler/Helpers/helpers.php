<?php

use App\Modules\Scheduler\Contracts\Services\IScheduler;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;

function schedule (ShouldQueue $job, Carbon $date, string $queue = 'normal', ?string $repeatAfter = null, int $repeats = 0)
{
    $scheduler = resolve(IScheduler::class); /* @var IScheduler $scheduler */
    $scheduler->schedule($job, $date, $queue, $repeatAfter, $repeats);
}
