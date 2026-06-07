<?php
/**
 * User: Peter Matisko
 * Date: 05.22.2018
 * Time: 10:00 PM (PST)
 */

namespace App\Modules\Role\InputModels;



use Cyberma\LayerFrame\InputModels\InputModel;


class RolesInput extends InputModel
{

    protected $inputFields = [
        'id'          => null,
        'roleName'    => null,
        'permissions' => null,
        'description' => null,
        'keywords' => null,
    ];

    protected $headerAttributes = [];

    protected $validatorRules = [
        'updateRole' => [
            'id'          => 'required|numeric|min:0',
            'roleName'    => 'required|max:32',
            'permissions' => 'required',
        ],
        'createRole' => [
            'roleName'    => 'required|max:32|unique:roles,role_name',
            'permissions' => 'required'
        ],
        'getRolesBySearch' => [
            'keywords' => 'required|alpha_num_special|max:100'
        ],
    ];

    protected $errorCodes = [
        'updateRole' => 'rol001',
        'createRole'  => 'rol002',
        'getRolesBySearch' => 'rol003',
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
     * Map the error Message base from the
     * registerd actions
     */
    protected function prepareErrorMessages(): array
    {
        return [
            'updateRole' => _('Failed to update roles and permissions.'),
            'createRole'   => _('Failed to add roles and permissions.'),
            'getRolesBySearch' => _('Keyword for the role search is not correct'),
        ];
    }


    protected function prepareValidationRules(string $validatedSet) : void
    {
        if($validatedSet === 'updateRole') {
            $this->mergeRules('createRole', 'updateRole');
        }
    }


    /**
     * Implement this in child classes.
     * Add custom validation messages here
     *
     * @return array|null
     */
    public function prepareValidationMessages() : array
    {
        return [
            "updateRole" => [
                "id.*"                => _('Roled ID is required for updating of data.'),
                "roleName.max"        => _('Role Name is too long.'),
                "roleName.required"   => _('Role Name is required.'),
                // "roleName.unique"     => _('Role Name is already taken.'),
                "permissions.required" => _('Add at least one permission.'),
            ],
            "createRole" => [
                "roleName.required"   => _('Role Name is required.'),
                "roleName.unique"     => _('Role Name is already taken.'),
                "roleName.max"        => _('Role Name is too long.'),
                "permissions.required" => _('Add at least one permission.'),
            ],
            'getRolesBySearch' => [
                'keyword.*' => 'Search keyword must be a string',
            ]
        ];

    }
}
