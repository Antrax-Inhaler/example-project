<?php

namespace App\Modules\UserNotes\Contracts\Services;

use App\Modules\UserNotes\Contracts\Models\IUserNote;
use Illuminate\Support\Collection;

interface IUserNoteService
{
    public function getByUserId(int $userId): Collection;
    public function addNote(int $userId, int $authorId, string $body): IUserNote;
}