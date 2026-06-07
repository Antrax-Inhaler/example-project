<?php
/**
 * Created by Cyberma s.r.o.
 * User: Peter Matisko
 * Date: 2.3.2018
 * Time: 22:42
 */

namespace App\Modules\User\InputModels;

use Cyberma\LayerFrame\InputModels\InputModel;


class UsersBillingInput extends InputModel
{
    protected $headerAttributes = [];

    protected $inputFields = [
        'id' => null,
        'userId' => null,
        'address1' => null,
        'address2' => null,
        'company' => null,
        'companyNumber' => null,
        'currency' => null,
        'vat' => null,
        'state' => null,
        'city' => null,
        'country' => null,
    ];

    protected $validatorRules = [
        'updateUserBilling' => [
            'id' => 'required',
            'address1' => 'max:200',
            'address2' => 'max:200',
            'company' => 'max:128',
            'companyNumber' => 'max:20',
            'currency' => 'required|max:3',
            'vat' => 'max:20',
            'state' => 'max:120',
            'city' => 'max:120',
            'country' => 'required|max:2'
        ],

        'createUserBilling' => [
            'address1' => 'max:200',
            'address2' => 'max:200',
            'company' => 'max:128',
            'companyNumber' => 'max:20',
            'currency' => 'required|max:3',
            'vat' => 'max:20',
            'state' => 'max:120',
            'city' => 'max:120',
            'country' => 'required|max:2',
        ]

    ];

    protected $errorCodes = [
        'updateUserBilling' => 'usr121',
        'createUserBilling' => 'usr122',
    ];

    protected $errorMessages = [];


    protected function prepareValidationRules (string $validatedSet) : void
    {
        if($validatedSet === 'updateUserBilling') {
            $this->mergeRules('createUserBilling', 'updateUserBilling');
        }
    }
    /**
     *
     */
    protected function prepareErrorMessages(): array
    {
        return [
            'updateUserBilling' => _('Update User Billing Failed. Entered data not correct.'),
            'createUserBilling' => _('Add User Billing Failed. Entered data not correct.'),
        ];
    }

    /**
     * @return array
     */
    public function prepareValidationMessages() : array
    {
        $messages = [
            'updateUserBilling' => [
                'id.*' => _('ID is required.'),
                'address1.*' => _('Address 1 must have a maximum of 200 characters long.'),
                'address2.*' => _('Address 2 must have a maximum of 200 characters long.'),
                'company.*' => _('Company must have a maximum of 128 characters long.'),
                'companyNumber.*' => _('Company must have a maximum of 20 characters long.'),
                'currency.* ' => _('Currency is require and must have a maximum of 3 characters long.'),
                'vat.*' => _('VAT Number must have a maximum of 20 characters long.'),
                'state.*' => _('State must have a maximum of 120 characters long.'),
                'city.*' => _('City must have a maximum of 120 characters long.'),
                'country.*' => _('Country is required and must be between 2 to 32 character long.'),
            ],
            'createUserBilling' => [
                'userId.*' => _('UserId is required.'),
                'address1.*' => _('Address 1 must be between 3 to 256 character long.'),
                'address2.*' => _('Address 2 must be between 3 to 256 character long.'),
                'company.*' => _('Company must be between 3 to 32 character long.'),
                'companyNumber.*' => _('Company must be between 3 to 32 character long.'),
                'currency.* ' => _('Currency is required and must be between 3 to 32 character long.'),
                'vat.*' => _('Vat must be between 3 to 32 character long.'),
                'state.*' => _('State must be between 3 to 32 character long.'),
                'city.*' => _('City must be between 3 to 64 character long.'),
                'country.*' => _('Country is required and must be between 2 to 32 character long.'),
            ]
        ];

        return $messages;
    }
}
