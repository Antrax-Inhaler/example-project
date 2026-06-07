<?php
// app/Modules/UserNote/Contracts/Models/IUserNoteFactory.php

namespace App\Modules\UserNote\Contracts\Models;

use Cyberma\LayerFrame\Contracts\Models\IModelFactory;

interface IUserNoteFactory extends IModelFactory
{
    public function createModel(array $attributes = []): IUserNote;
}