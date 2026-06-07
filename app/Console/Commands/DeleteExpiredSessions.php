<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;


class DeleteExpiredSessions extends Command
{
    protected $signature = 'sessions:delete-expired {days=7}';

    protected $description = 'Delete expired sessions from the database';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        // Get the number of days from the argument
        $days = $this->argument('days');

        $threshold = now()->subDays($days)->toDateTimeString();

        DB::table('sessions')
            ->where('last_activity', '<', strtotime($threshold))
            ->delete();
    }
}

