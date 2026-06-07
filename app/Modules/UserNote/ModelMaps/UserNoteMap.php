<?php
// app/Modules/UserNote/ModelMaps/UserNoteMap.php

namespace App\Modules\UserNote\ModelMaps;

use App\Modules\UserNote\Contracts\ModelMaps\IUserNoteMap;
use Cyberma\LayerFrame\ModelMaps\ModelMap;

class UserNoteMap extends ModelMap implements IUserNoteMap
{
    const TABLE = 'user_notes';

    const ATTRIBUTES_MAP = [
        'id'        => 'id',
        'userId'    => 'user_id',
        'authorId'  => 'author_id',
        'body'      => 'body',
        'createdAt' => 'created_at',
        'updatedAt' => 'updated_at',
    ];

    const JSON_COLUMNS = [];

    const COLUMN_ALIAS_MAP = [
        'id'         => 'user_notes.id as id',
        'created_at' => 'user_notes.created_at AS created_at',
        'updated_at' => 'user_notes.updated_at AS updated_at',
    ];

    const HIDEN_COLUMNS = [];

    public function getDBExceptions(): array
    {
        return [];
    }
}