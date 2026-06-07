<?php

namespace App\Modules\UserNote\Models;

use App\Modules\UserNote\Contracts\Models\IUserNote;
use Cyberma\LayerFrame\Models\Model;

class UserNote extends Model implements IUserNote
{
    protected $_userId;
    protected $_authorId;
    protected $_body;

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);

        if (!empty($attributes)) {
            $this->makeAllAttributesDirty();
        }
    }
}