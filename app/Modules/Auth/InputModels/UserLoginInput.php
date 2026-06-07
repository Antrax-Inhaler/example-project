<?php
/**
 * Created by Cyberma s.r.o.
 * User: Peter Matisko
 * Date: 2.3.2022
 * Time: 22:42
 */

namespace App\Modules\Auth\InputModels;

use Cyberma\LayerFrame\InputModels\InputModel;


class UserLoginInput extends InputModel
{

    protected $inputFields = [
        'email' => null,
        'remember' => null,
        'password' => null,
        'newPassword' => null,
        'token' => null,
        'verificationCode' => null,
    ];

    protected $validatorRules = [
        'login' => [
            'email' => 'required|email|max:128',
            'remember' => 'nullable|boolean',
            'password' => 'required|max:250'
        ],

        'passResetRequest' => [
            'email' => 'required|email|max:128',
        ],

        'passReset' => [
            'password' => 'required|max:250',
            'token' => 'required|min:40',
        ],

        'webPassResetLink' => [
            'email' => 'required|email|max:128',
            'token' => 'required|min:5',
        ],

    ];

    protected $errorCodes = [
        'login' => 'ath008',
        'passResetRequest' => 'ath009',
        'passReset' => 'ath010',
        'webPassResetLink' => 'ath011',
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
            'login' => _('Login credentials not correct. Try again, please.'),
            'passResetRequest' => _('Password reset request is not valid.'),
            'passReset' => _('Password reset request is not correct.'),
            'webPassResetLink' => _('The password reset link is not correct.'),
        ];
    }

    /**
     * @return array
     */
    public function prepareValidationMessages() : array
    {
        return [
            'login' => [
                'password.*' => _('Password is required.'),
                'remember.*' => _('Remember option must be true or false.') .' ' . _('Please report this issue to our support.'),
                'email.*' => _('Your email does not have a correct format.'),
            ],

            'passResetRequest' => [
                'email.*' => _('Your email does not have a correct format.'),
            ],

            'passReset' => [
                'email.*' => _('Your email does not have a correct format.'),
                'newPassword.*' => _('Password is required and must be at least 6 characters long.'),
                'token.*' => _('Password reset token is not correct or expired. Repeat the request or contact our support, please.'),
                'verificationCode.*' => _('Verification code is not correct.')
            ],

            'webPassResetLink' => [
                'email.*' => _('Your email does not have a correct format.'),
                'token.*' => _('Password reset token is not correct or expired. Repeat the request or contact our support, please.'),
            ],
        ];
    }
}
