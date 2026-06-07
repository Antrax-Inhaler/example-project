<?php
// app/Modules/UserNote/Models/Factories/UserNoteFactory.php

namespace App\Modules\UserNote\Models\Factories;

use App\Modules\UserNote\Contracts\Models\IUserNote;
use App\Modules\UserNote\Contracts\Models\IUserNoteFactory;
use App\Modules\UserNote\Models\UserNote;

class UserNoteFactory implements IUserNoteFactory
{
    public function createModel(array $attributes = []): IUserNote
    {
        return new UserNote($attributes);
    }
}