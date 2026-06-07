<?php
/**
 * Created by Cyberma s.r.o.
 * Web: www.cyberma.net
 * User: Peter Matisko
 * Date: 26.02.2021
 */

namespace App\Modules\User\Contracts\Models;

use Cyberma\LayerFrame\Contracts\Models\IModel;

/**
 * Interface IUserBilling
 * @property int $id
 * @property int $userId;
 * @property string $company;
 * @property string $vat;
 * @property string $companyNumber;
 * @property string $address1;
 * @property string $address2;
 * @property string $city;
 * @property string$state;
 * @property string $country;
 * @property string$currency;
 * @property array $braintree = [];
 * @property string $zip;
 * @property string|\DateTime $createdAt
 * @property string|\DateTime $updatedAt
 */
interface IUserBilling extends IModel
{
    public function currencySign ();

    public function hasBraintreeVault() : bool;

    public function getBraintreeData(string $key) : string | int | null;

    public function setBraintreeData(string $key, $value);

    public function getBillingDataForInvoice();
}
