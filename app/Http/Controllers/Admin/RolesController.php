<?php

namespace App\Http\Controllers\Admin;

use App\Modules\Role\Services\RolesService;
use App\Http\Controllers\Common\APIController;
use Cyberma\LayerFrame\Exceptions\Exception;
use Cyberma\LayerFrame\Contracts\InputParsers\IInputParser;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Modules\Role\ApiMaps\RoleApiMap;
use App\Modules\Role\Contracts\Models\IRoleFactory;
use Cyberma\LayerFrame\Contracts\ApiMappers\IApiMapper;
use App\Modules\Role\InputModels\RolesInput;
use Cyberma\LayerFrame\Contracts\Pagination\IPaginator;
use App\Modules\Role\Contracts\Models\IRole;
use Illuminate\Http\Response;


class RolesController extends APIController
{
    private IInputParser $inputParser;
    private RolesService $rolesService;
    private IApiMapper $apiMapper;

    public function __construct(IInputParser $inputParser, RolesService $rolesService, IApiMapper $apiMapper)
    {
        parent::__construct();
        $this->inputParser = $inputParser;
        $this->rolesService = $rolesService;
        $this->apiMapper = $apiMapper;
    }

    /**
     * @param Request $request
     * @param int $id
     * @return JsonResponse|Response
     */
    public function getRole(Request $request, int $id)
    {
        try {
            $role = $this->rolesService->getRole($id);

            $mappedRole = $this->apiMapper->mapModelToApi($role, RoleApiMap::ALL_ROLES_TABLE);

            return $this->returnSuccess(_('Role read successfully.'), $mappedRole);
        }
        catch(Exception $e) {
            return $this->exceptionHandler->translateToResponse($e, $request->headers->get('content-type'));
        }
    }

    /**
     * @param Request $request
     * @param IPaginator $paginator
     * @return JsonResponse|Response
     */
    public function getRoles(Request $request, IPaginator $paginator)
    {
        try {
            $roles = $this->rolesService->getRoles($paginator);
            $totalRoles = $this->rolesService->getRolesCount();
            $allPermissions = [];

            $rolesArray = $roles->map(function (IRole $r) use (&$allPermissions) {
                $role = $this->apiMapper->mapModelToApi($r, RoleApiMap::ALL_ROLES_TABLE);

                if($role['roleName'] === 'root') {
                    $allPermissions = $role['permissions'];
                }

                return $role;
            });

            $meta = [
                'pagination' => array_merge($paginator->getPagination(),
                    ['total' => $totalRoles],
                    $paginator->getOrderBy()
                ),
            ];

            return $this->returnSuccess(_('Roles read successfully.'), [
                'roles' => $rolesArray,
                'allPermissions' => $allPermissions,
            ], $meta);
        }
        catch(Exception $e) {
            return $this->exceptionHandler->translateToResponse($e, $request->headers->get('content-type'));
        }
    }

    /**
     * @param Request $request
     * @param RolesInput $rolesInput
     * @param IPaginator $paginator
     * @param string $keywords
     */
    public function getRolesBySearch(Request $request, RolesInput $rolesInput, IPaginator $paginator, string $keywords)
    {
        try {
            $rolesInput = $this->inputParser->parse($rolesInput, ['keywords' => $keywords], 'getRolesBySearch');
            $roles = $this->rolesService->searchInRoles($rolesInput->keywords, $paginator);
            $totalRoles = $this->rolesService->getRolesCount(); // TODO: adjust total results based on search
            $allPermissions = [];

            $rolesArray = $roles->map(function (IRole $r) use (&$allPermissions) {
                $role = $this->apiMapper->mapModelToApi($r, RoleApiMap::ALL_ROLES_TABLE);

                if($role['roleName'] === 'root') {
                    $allPermissions = $role['permissions'];
                }

                return $role;
            });

            $meta = [
                'pagination' => array_merge($paginator->getPagination(),
                    ['total' => $totalRoles],
                    $paginator->getOrderBy()
                ),
            ];

            return $this->returnSuccess(_('Roles read successfully.'), [
                'roles' => $rolesArray,
                'allPermissions' => $allPermissions,
            ], $meta);
        }
        catch(Exception $e) {
            return $this->exceptionHandler->translateToResponse($e, $request->headers->get('content-type'));
        }
    }

    /**
     * @param Request $request
     * @param IRoleFactory $roleFactory
     * @param RolesService $rolesService
     * @param RolesInput $rolesInput
     * @return JsonResponse|Response
     */
    public function updateRole(Request $request, IRoleFactory $roleFactory, RolesService $rolesService, RolesInput $rolesInput)
    {
        try {
            $rolesInput = $this->inputParser->parse($rolesInput, $request->body, 'updateRole');

            $role = $roleFactory->createModel($rolesInput->toArray());
            $role = $this->rolesService->updateRole($role);
            $roleArray = $this->apiMapper->mapModelToApi($role, RoleApiMap::ALL_ROLES_TABLE);

            return $this->returnSuccess(_('Update Role Successful.'), $roleArray);
           }
           catch(Exception $e) {
            return  $this->exceptionHandler->translateToResponse($e, $request->headers->get('content-type'));
        }
    }

    /**
     * @param Request $request
     * @param IRoleFactory $roleFactory
     * @param RolesInput $rolesInput
     * @return JsonResponse|Response
     */
    public function createRole(Request $request, IRoleFactory $roleFactory, RolesInput $rolesInput)
    {
        try {
            $rolesInput = $this->inputParser->parse($rolesInput, $request->body, 'createRole');

            $role = $roleFactory->createModel($rolesInput->toArray());
            $role = $this->rolesService->createRole($role);

            $roleArray = $this->apiMapper->mapModelToApi($role, RoleApiMap::ALL_ROLES_TABLE);

            return $this->returnSuccess(_('Create Role Successful.'), $roleArray);
        }
        catch(Exception $e) {
            return  $this->exceptionHandler->translateToResponse($e, $request->headers->get('content-type'));
        }
    }

    /**
     * @param Request $request
     * @param int $roleId
     * @param RolesService $rolesService
     * @return JsonResponse|Response
     */
    public function deleteRole(Request $request, int $roleId, RolesService $rolesService)
    {
        try {
            $numberOfDelete = $rolesService->deleteRole($roleId);

            return $this->returnSuccess(_('Role deleted successfully.'), ['numberOfDelete', $numberOfDelete]);

        }
        catch (Exception $e) {
            return $this->exceptionHandler->translateToResponse($e, $request->headers->get('content-type'));
        }
    }
}
