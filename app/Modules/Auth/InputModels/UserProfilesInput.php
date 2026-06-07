<?php
/**
 * Created by Cyberma s.r.o.
 * User: Peter Matisko
 * Date: 2.3.2018
 * Time: 22:42
 */

namespace App\Modules\Auth\InputModels;

use Cyberma\LayerFrame\InputModels\InputModel;


class UserProfilesInput extends InputModel
{
    protected $inputFields = [
        'username' => null,
        'email' => null,
        'password' => null,
        'newPassword' => null,
        'firstname' => null,
        'lastname' => null,
        'phone' => null,
        'address1' => null,
        'address2' => null,
        'company' => null,
        'vat' => null,
        'state' => null,
        'city' => null,
        'country' => null,
        'timezone' => null,
    ];

    protected $validatorRules = [
        'updateAccount' => [
            'email' => 'required|email|max:128',
            'username' => 'required|min:6|max:32',
        ],
        'updatePassword' => [
            'password' => 'required|min:6|max:32',
            'newPassword' => 'required|min:6|max:32',
        ],
        'updateProfile' => [
            'firstname' => 'max:32',
            'lastname' => 'max:32',
            'phone' => 'max:20',
            'company' => 'max:32',
            'vat' => 'max:32',
            'address1' => 'max:256',
            'address2' => 'max:256',
            'state' => 'max:32',
            'city' => 'max:64',
            'country' => 'required|min:2|max:32',
            'timezone' => 'required|min:2|max:64'
        ],

    ];

    protected $errorCodes = [
        'updateAccount' => 'ath012',
        'updatePassword' => 'ath013',
        'updateProfile' => 'ath014'
    ];

    protected $errorMessages = [];


    /**
     * ItemInput constructor.
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     *
     */
    protected function prepareErrorMessages(): array
    {
        return [
            'updateAccount' => _('Update Account Failed. Entered data not correct.'),
            'updateProfile' => _('Update User Information Failed. Entered data not correct.'),
            'updatePassword' => _('Update Password Failed. Entered data not correct.'),

        ];
    }

    /**
     * @return array|null
     */
    public function prepareValidationMessages() : array  //implement this in child classes. Add custom validation messages here
    {
        $messages = [
            'updateAccount' => [
                'email.*' => _('Your email does not have a correct format.'),
                'username.*' => _('Your username must be between 6 to 32 character long.'),
               ],

            'updatePassword' => [
                'password.*' => _('Your password must be between 6 to 32 character long.'),
                'newPassword.*' => _('Your new password must be between 6 to 32 character long.'),
               ],
            'updateProfile' => [
                'firstname.*' => _('Your firstname must be between 3 to 32 character long.'),
                'lastname.*' => _('Your lastname must be between 3 to 32 character long.'),
                'phone.*' => _('Your phone must be between 3 to 20 character long.'),
                'address1.*' => _('Your address1 must be between 3 to 256 character long.'),
                'address2.*' => _('Your address2 must be between 3 to 256 character long.'),
                'company.*' => _('Your company must be between 3 to 32 character long.'),
                'vat.*' => _('Your vat must be between 3 to 32 character long.'),
                'state.*' => _('Your state must be between 3 to 32 character long.'),
                'city.*' => _('Your city must be between 3 to 64 character long.'),
                'country.required' => _('Your country is required.'),
                'country.min|max' => _('Your country must be between 3 to 32 character long.'),
                'timezone.required' => _('Your timezone is required.'),
                'timezone.min|max' => _('Your timezone must be between 3 to 64 character long.'),
            ],

        ];

        if (isset ($messages[$this->currentInput]))
            return $messages[$this->currentInput];
        else
            return [];
    }


    public function bcryptPassword ()
    {
        $this->inputFields['password'] = bcrypt($this->inputFields['password']);
    }

    public function bcryptNewPassword ()
    {
        $this->inputFields['newPassword'] = bcrypt($this->inputFields['newPassword']);
    }
}
