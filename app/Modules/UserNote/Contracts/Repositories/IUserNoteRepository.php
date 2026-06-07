<?php
// app/Modules/UserNote/Contracts/Repositories/IUserNoteRepository.php

namespace App\Modules\UserNote\Contracts\Repositories;

use App\Modules\UserNote\Contracts\Models\IUserNote;
use Cyberma\LayerFrame\Contracts\Models\IModel;
use Illuminate\Support\Collection;

interface IUserNoteRepository
{
    public function getByUserId(int $userId, array $pagination = []): Collection;

    public function store(IModel $userNote): IUserNote;
}