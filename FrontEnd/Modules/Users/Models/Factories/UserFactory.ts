import { IModelFactory } from '#CommonJs/Contracts/IModelFactory'
import { IAssocAny } from '#CommonJs/Types/Associative types'
import { modelFactory } from '#IoC/Models/Factories/ModelFactory'
import { User } from '#IoC/Models/User'
import { UserBilling } from '#IoC/Models/UserBilling'
import { IUser } from '../../Contracts/Models/IUser'
import { IUserBilling } from '../../Contracts/Models/IUserBilling'


export const createUserWithBilling: IModelFactory<IUser> = (attributes: IAssocAny = {}, ignoreEmpty = false): IUser =>
{
    const user = new User()
    user.setAttributes(attributes, ignoreEmpty)

    const userBilling = createUserBilling()
    user.setBilling(userBilling)

    return user
}


export function createUserBilling (attributes: IAssocAny = {}, ignoreEmpty = false): IUserBilling
{
    return modelFactory<IUserBilling>(UserBilling)(attributes, ignoreEmpty)
}


export function createUser (attributes: IAssocAny = {}, ignoreEmpty = false): IUser
{
    return modelFactory<IUser>(User)(attributes, ignoreEmpty)
}
