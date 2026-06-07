import { IModel } from '#CommonJs/Contracts/IModel'

export interface IRole extends IModel
{
    id: number | null
    roleName: string | null
    description?: string | null
    permissions: string[]
    assignedPermissions: Array<number>

    setAssignedPermissions (permissions: Array<number>): void

    permissionsAsArray: Array<string>
}
