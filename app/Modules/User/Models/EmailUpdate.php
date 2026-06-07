<?php

/**
 * User: Peter Matisko
 * Date: 05.23.2018
 * Time: 02:57 PM (PST)
 */

namespace App\Modules\User\Models;

use App\Modules\User\Contracts\Models\IEmailUpdate;
use Cyberma\LayerFrame\Models\Model;


class EmailUpdate extends Model implements IEmailUpdate
{

    protected $_userId;

    protected $_originalEmail;

    protected $_newEmail;

    protected $_confirmed;

    protected $_token;


    /**
     * Role constructor.
     * @param array $attributes
     */
    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
    }
}
