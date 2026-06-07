<?php

namespace App\Modules\UserNotes\Contracts\Repositories;

use Cyberma\LayerFrame\Contracts\Repositories\IRepository;
use Illuminate\Support\Collection;

interface IUserNoteRepository extends IRepository
{
    public function getByUserId(int $userId): Collection;
}