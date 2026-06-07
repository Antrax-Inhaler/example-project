<?php
/**
 * Created by Cyberma s.r.o.
 * User: Roltaire Solis
 * Date: 04.04.2023
 */

namespace App\Modules\Contact\InputModels;

use Cyberma\LayerFrame\InputModels\InputModel;


class ContactInput extends InputModel
{
    protected $inputFields = [
        'firstName' => null,
        'lastName'  => null,
        'email'     => null,
        'subject'   => null,
        'message'   => null,
    ];

    protected $validatorRules = [
        'sendContactUsEmail' => [
            'firstName' => 'required|string',
            'lastName'  => 'nullable|string',
            'email'     => 'required|email|max:128',
            'subject'   => 'required|string',
            'message'   => 'required|string'
        ],
    ];

    protected $errorCodes = [
        'sendContactUsEmail' => 'cntc001',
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
            'sendContactUsEmail' => _('Failed to send contact us message.'),
        ];
    }

    /**
     * @return array
     */
    public function prepareValidationMessages() : array
    {
        return [
            'sendContactUsEmail' => [
                'firstName.*' => _('First Name is required.'),
                'email.*' => _('Your email does not have a correct format.'),
                'subject.*' => _('First Name is required.'),
                'message.*' => _('First Name is required.'),
            ],
        ];
    }
}
