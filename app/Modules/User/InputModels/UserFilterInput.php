<?php

namespace App\Modules\User\InputModels;

use Cyberma\LayerFrame\InputModels\InputModel;


class UserFilterInput extends InputModel
{
    protected $inputFields = [
        'hasSeller' => null,
        'hasDesigner' => null,
        'email' => null,
        'name' => null,
        'firstName' => null,
        'lastName' => null,
        'username' => null,
    ];

    protected $validatorRules = [
        'filters' => [
            'hasSeller' => 'nullable|boolean',
            'hasDesigner' => 'nullable|boolean',
            'email' => 'nullable|email',
            'name' => 'nullable|min:3',
            'firstName' => "nullable|min:1",
            'lastName' => "nullable|min:1",
            'username' => "nullable|min:1",
        ]
    ];
}
