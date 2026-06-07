import { Model } from '#CommonJs/Models/Model'
import { IAssocAny } from '#CommonJs/Types/Associative types'
import { IUser } from '../Contracts/Models/IUser'
import { IUserBilling } from '../Contracts/Models/IUserBilling'


export class User extends Model implements IUser
{
    public roleId: number | null = null
    public phone: string | null = null
    public email: string | null = null
    public firstName: string | null = null
    public lastName: string | null = null
    public username: string | null = null
    public verified: number = 0
    public suspended: number = 0
    public timezone: string | null = null
    public roleName: string = 'guest'
    public permissions: string[] = []
    public password: string | null = null
    public fsPermissions: IAssocAny = { groups: [] } //todo add FSPermissionsType
    public billing: IUserBilling | null = null

    public setBilling (billing: IUserBilling): void
    {
        this.billing = billing
    }


    public belongsToGroup (group: string): boolean
    {
        return 'groups' in this.fsPermissions && this.fsPermissions.groups.includes(group)
    }


    public setAttributes (attributes: IAssocAny, ignoreEmpty = false): void
    {
        super.setAttributes(attributes, ignoreEmpty)

        if (('fsPermissions' in attributes) && !attributes.fsPermissions) {
            this.fsPermissions = { groups: [] }
        }
    }


    get fullName (): string
    {
        let name = this.firstName ? this.firstName : ''
        if (this.lastName)
            name = name + ' ' + this.lastName

        return name
    }


    public isAdmin (): boolean
    {
        return this.permissions.includes('Admin/dashboard') || this.permissions.includes('root')
    }
}
