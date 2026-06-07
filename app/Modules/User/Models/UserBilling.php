<?php
/**
 * Created by Cyberma s.r.o.
 * User: Peter Matisko
 * Date: 20.2.2021
 * Time: 19:35
 */

namespace App\Modules\User\Models;

use Cyberma\LayerFrame\Models\Model;
use App\Modules\User\Contracts\Models\IUserBilling;

class UserBilling extends Model implements IUserBilling
{

    protected $_userId;

    protected $_company;

    protected $_vat;

    protected $_companyNumber;

    protected $_address1;

    protected $_address2;

    protected $_city;

    protected $_state;

    protected $_country;

    protected $_currency;

    protected $_braintree = [];

    protected $_zip;


    /**
     * User constructor.
     * @param array $attributes
     */
    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);

    }


    public function currencySign ()
    {
        return  $this->_currency == 'USD' ? '$' : '&euro;';
    }


    public function hasBraintreeVault() : bool
    {
        return $this->braintree !== null || $this->braintree !== [];
    }


    /**
     * @param string $key  -- customerId, addressId, paymentToken
     * @return string|int|null
     */
    public function getBraintreeData(string $key) : string | int | null
    {
        if(gettype($this->_braintree) !== 'array') {
            return null;
        }
        if($this->_braintree === null || !array_key_exists($key, $this->_braintree)) {
            return null;
        }

        return $this->_braintree[$key];
    }


    public function setBraintreeData(string $key, $value)
    {
        if($this->_braintree === null || gettype($this->_braintree) === 'string') {
            $this->_braintree = [];
        }

        $this->_braintree[$key] = $value;

        $this->makeAttributeDirty('braintree');
    }


    public function getBillingDataForInvoice()
    {
        return [
            'company' => $this->_company,
            'currency'  => $this->_currency,
            'city'  => $this->_city,
            'address1' => $this->_address1,
            'address2'  => $this->_address2,
            'zip'  => $this->_zip,
            'state' => $this->_state,
            'country' => $this->_country,
            'vat'  => $this->_vat,
            'companyNumber' => $this->_companyNumber,
        ];
    }

}
