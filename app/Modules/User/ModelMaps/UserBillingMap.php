<?php
/**
 * Created by Cyberma s.r.o.
 * User: Peter Matisko
 * Date: 20.2.2021
 * Time: 22:09
 */

namespace App\Modules\User\ModelMaps;

use App\Modules\User\Contracts\ModelMaps\IUserBillingMap;
use Cyberma\LayerFrame\ModelMaps\ModelMap;


class UserBillingMap extends ModelMap implements IUserBillingMap
{
    const TABLE = 'user_billings';

    const ATTRIBUTES_MAP = [
        'id' => 'id',
        'userId' => 'user_id',
        'company' => 'company',
        'vat' => 'vat',
        'companyNumber' => 'company_number',
        'address1' => 'address1',
        'address2' => 'address2',
        'city' => 'city',
        'state' => 'state',
        'country' => 'country',
        'currency' => 'currency',
        'braintree' => 'braintree',
        'zip'   => 'zip',
        'createdAt' => 'created_at',
        'updatedAt' => 'updated_at',
    ];

    const JSON_COLUMNS = ['braintree'];
}
