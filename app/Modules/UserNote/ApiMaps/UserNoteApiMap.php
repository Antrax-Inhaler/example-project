<?php
// app/Modules/UserNote/ApiMaps/UserNoteApiMap.php

namespace App\Modules\UserNote\ApiMaps;

class UserNoteApiMap
{
    public const NOTE = [
        'id',
        'userId',
        'authorId',
        'body',
        'createdAt',
    ];
}