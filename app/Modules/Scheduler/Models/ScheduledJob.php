<?php

namespace App\Modules\Scheduler\Models;

use App\Modules\Scheduler\Contracts\Models\IScheduledJob;
use Cyberma\LayerFrame\Models\Model;


class ScheduledJob extends Model implements IScheduledJob
{
    protected string $_payload = '';

    protected $_runAt;

    protected string $_queue = '';

    protected string | null $_repeatAfter = '';

    protected int $_repeats = 0;

    /**
     * @param array $attributes
     */
    public function __construct($attributes = [])
    {
        parent::__construct($attributes);
    }
}
