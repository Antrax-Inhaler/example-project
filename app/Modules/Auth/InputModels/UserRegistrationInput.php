<?php
/**
 * Created by Cyberma s.r.o.
 * User: Peter Matisko
 * Date: 2.3.2021
 * Time: 22:42
 */

namespace App\Modules\Auth\InputModels;

use Cyberma\LayerFrame\InputModels\InputModel;
use Cyberma\LayerFrame\Exceptions\Exception;


class UserRegistrationInput extends InputModel
{

    // protected $currentInput = 'register';

    protected $inputFields = [
        'email' => null,
        'password' => null,
        'location' => [
            'detectedCountry' => null,
            'selectedCountry' => null,
            'region' => null,
            'IP' => null,
        ],
        'remember' => false,
        'termAgree' => null,
        'verificationCode' => null,
    ];

    protected $validatorRules = [
        'register' => [
            'email' => 'required|email|max:128',
            'password' => 'required|min:8|max:50',
            'location' => 'nullable|array',
            'termAgree' => 'required|boolean',
            'location.detectedCountry' => 'nullable|size:2',
            'location.selectedCountry' => 'nullable|size:2',
            'location.region' => 'nullable|max:100',
            'location.IP' => 'nullable|ip',
        ],

        'verificationCode' => [
            'email' => 'required|email|max:128',
            'verificationCode' => 'required|min:2|max:50'
        ],

        'newVerificationEmail' => [
            'email' => 'required|email|max:128',
        ],
    ];

    protected $errorCodes = [
        'register' => 'ath001',
        'verificationCode' => 'ath002',
        'newVerificationEmail' => 'ath003'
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
            'register' => _('Registration failed. Entered data not correct.'),
            'verificationCode' => _('Verification code is not correct.'),
            'newVerificationEmail' => _('Resending of the verification code did not succeed. Please report this error.'),
        ];
    }

    /**
     * @return array|null
     */
    public function prepareValidationMessages() : array  //implement this in child classes. Add custom validation messages here
    {
        return [
            'register' => [
                'termAgree.required' => _('You have to read and agree with our Terms and Conditions before we can sign you up!'),
                'termAgree.boolean' => _('Agreement with T&C must be true!'),
                'email.*' => _('Your email does not have a correct format.'),
                'location.IP.ip' => _('IP address does not have a valid format.') .' ' . _('Please report this issue to our support.'),
                'location.country.size' => _('The country code does not have a valid format.') .' ' . _('Please report this issue to our support.'),
                'location.region' => _('The region is too long.') .' ' . _('Please report this issue to our support.'),
                'password.*' => _('Provided password doesn\'t meet the required criteria.'),
            ],

            'verificationCode' => [
                'email.*' => _('Email connected to this request is not correct. Please, report this error.'),
                'verificationCode.*' => _('Verification code does not have a correct format. Please, check your email for the correct one.'),
            ]
        ];
    }

    /**
     * @param $requestData
     * @param string $validatedSet
     * @return void
     * @throws Exception
     */
    public function doExtraValidations($requestData, string $validatedSet)
    {
        if($requestData['termAgree'] == false) {
            throw new Exception (_('Registration failed. Terms not accepted.'), 'usr124', ['termAgree' => _('You have to agree with our Terms and Conditions.')]);
        }
    }

    public function bcryptPassword ()
    {
        $this->inputFields['password'] = bcrypt($this->inputFields['password']);
    }
}
