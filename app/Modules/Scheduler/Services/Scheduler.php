<?php

namespace App\Modules\Scheduler\Services;

use App\Modules\Scheduler\Contracts\Models\IScheduledJobFactory;
use App\Modules\Scheduler\Contracts\Repositories\IScheduledJobRepository;
use App\Modules\Scheduler\Contracts\Services\IScheduler;
use DateInterval;
use Illuminate\Contracts\Queue\ShouldQueue;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;


class Scheduler implements IScheduler
{

    private IScheduledJobRepository $scheduledJobRepository;
    private IScheduledJobFactory $jobFactory;

    public function __construct(IScheduledJobRepository $scheduledJobRepository, IScheduledJobFactory $jobFactory)
    {
        $this->scheduledJobRepository = $scheduledJobRepository;
        $this->jobFactory = $jobFactory;
    }

    /**
     * @param ShouldQueue $job
     * @param Carbon $date
     * @param string $queue
     * @return void
     */
    public function schedule(ShouldQueue $job, Carbon $date, string $queue = 'normal', string $repeatAfter = null, int $repeats = 0)
    {
        $scheduledJob = $this->jobFactory->createModel();
        $scheduledJob->queue = $queue;
        $scheduledJob->payload = serialize($job);
        $scheduledJob->runAt = $date->toDateTimeString();
        $scheduledJob->repeatAfter = $repeatAfter;
        $scheduledJob->repeats = $repeats;

        $this->scheduledJobRepository->store($scheduledJob);

        Cache::put('scheduler_hasJobs', true);
    }

    /**
     * @return void
     */
    public function queueReadyJobs()
    {
        if(!Cache::get('scheduler_hasJobs')) return;

        $nextRunAtTimestamp = Cache::get('scheduler_nextRunAt');
        $nextRunAt = $nextRunAtTimestamp ? Carbon::make($nextRunAtTimestamp) : Carbon::now();
        $now = Carbon::now();

        // check the cached timestamp of the next job to avoid unnecessary sql reads
        if($nextRunAt->greaterThan($now)) return;

        $readyJobs = $this->scheduledJobRepository->getReadyJobs();
        foreach($readyJobs as $scheduledJob) {
            $jobClass = unserialize($scheduledJob->payload);
            dispatch($jobClass)->onQueue($scheduledJob->queue);
            //Note: if there are a lot of jobs, this can be done using a new dbStorage with a delete multiple method
           if(empty($scheduledJob->repeatAfter) || $scheduledJob->repeats === 0) {
               $this->scheduledJobRepository->delete($scheduledJob);
           }
           else {
               $repeatAfter = new DateInterval($scheduledJob->repeatAfter);
               $runAt = Carbon::make($scheduledJob->runAt);
               $nextRunAt = $runAt->add($repeatAfter);

               // -1 = infinite repeats
               if ($scheduledJob->repeats !== -1) {
                   $scheduledJob->repeats = $scheduledJob->repeats - 1;
               }

               $scheduledJob->runAt = $nextRunAt;

               $this->scheduledJobRepository->store($scheduledJob);
           }
        }

        $upcomingTimestamp = $this->scheduledJobRepository->getUpcomingTaskTimestamp();
        if(empty($upcomingTimestamp)) {
            Cache::put('scheduler_hasJobs', false);

            return;
        }

        // cache the time of the next scheduled job
        Cache::put('scheduler_nextRunAt', $upcomingTimestamp);
    }
}
