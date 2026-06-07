<?php

namespace App\Modules\Scheduler\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;


class TestJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;


    private $var;
    private $var2;

    public function __construct($var, $var2)
    {

        $this->var = $var;
        $this->var2 = $var2;
    }

    public function handle()
    {

    }

}
