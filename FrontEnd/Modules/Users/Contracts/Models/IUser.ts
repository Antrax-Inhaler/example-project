import { IModel } from '#CommonJs/Contracts/IModel'
import { IAssocAny } from '#CommonJs/Types/Associative types'
import { IUserBilling } from './IUserBilling'

export interface IUser extends IModel
{
    roleId: number | null
    phone: string | null
    email: string | null
    firstName: string | null
    lastName: string | null
    username: string | null
    verified: number
    suspended: number
    timezone: string | null
    roleName: string | null
    permissions: string[]
    password?: string | null
    fsPermissions: IAssocAny
    billing: IUserBilling | null

    setBilling (billing: IUserBilling): void

    belongsToGroup (group: string): boolean

    isAdmin (): boolean

    readonly fullName: string
}
