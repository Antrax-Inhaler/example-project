<?php

namespace App\Modules\UserNote\Contracts\Models;

use Cyberma\LayerFrame\Contracts\Models\IModel;

/**
 * @property int         $id
 * @property int         $userId
 * @property int         $authorId
 * @property string      $body
 * @property string|\DateTime $createdAt
 * @property string|\DateTime $updatedAt
 */
interface IUserNote extends IModel
{
}