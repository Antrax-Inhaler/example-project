import { Model } from '#IoC/Models/Model'
import { IRole } from '../Contracts/Models/IRole'


export class Role extends Model implements IRole
{
    roleName: string | null = null
    description?: string | null = null
    permissions: string[] = []
    assignedPermissions: Array<number> = []

    public get permissionsAsArray ()
    {
        return Object.values(this.permissions)
    }


    setAssignedPermissions (permissions: Array<number>)
    {
        this.assignedPermissions = permissions
    }
}
