<?php
namespace App\Modules\Role\Services;

use App\Modules\Role\Contracts\Models\IRole;
use App\Modules\Role\Contracts\Repositories\IRoleRepository;
use Illuminate\Support\Collection;
use Cyberma\LayerFrame\Contracts\Pagination\IPaginator;


class RolesService
{

    private IRoleRepository $roleRepository;


    public function __construct(IRoleRepository $roleRepository)
    {
        $this->roleRepository = $roleRepository;
    }

    /**
     * @param IPaginator $paginator
     * @return Collection
     */
    public function getRoles(IPaginator $paginator) : Collection
    {
        $roles = $this->roleRepository->get([], [], $paginator->getPagination(), $paginator->getOrderBy());

        return $roles;
    }

    /**
     * @param array $conditions
     * @return int
     */
    public function getRolesCount(array $conditions = []) : int
    {
        return $this->roleRepository->getCount($conditions);
    }

    /**
     * @param string $keywords
     * @param IPaginator $pagination
     * @return Collection
     */
    public function searchInRoles(string $keywords, IPaginator $pagination): Collection
    {
        $searchedAttributes = ['roleName', 'description', 'permissions'];

        return $this->roleRepository->searchInAttributes($keywords, $searchedAttributes, [], $pagination->getPagination());
    }

    /**
     * @param IRole $role
     * @return IRole
     */
    public function updateRole(IRole $role): IRole
    {
        $this->roleRepository->store($role);

        return $role;
    }

    /**
     * @param int $roleId
     * @return IRole
     */
    public function getRole(int $roleId) : IRole
    {
        $role =  $this->roleRepository->getById($roleId);
        return $role;
    }

    /**
     * @param $roleId
     */
    public function deleteRole($roleId) : int
    {
        return $this->roleRepository->deleteById($roleId);
    }

    /**
     * @param IRole $role
     * @return IRole
     */
    public function createRole(IRole $role) : IRole
    {
        $this->roleRepository->store($role);

        return $role;
    }



}
