import { IModelFactory } from '#CommonJs/Contracts/IModelFactory'
import { IAssocAny } from '#CommonJs/Types/Associative types'
import { mapApiDataToModelsArray, mapApiDataToSingleModel } from '#IoC/Mappers/ApiMapper'
import { createUser, createUserBilling } from '#IoC/Models/Factories/UserFactory'
import { IUser } from '../Contracts/Models/IUser'
import { IUserBilling } from '../Contracts/Models/IUserBilling'


export function mapApiDataToUsersArray (apiModels: Array<any> | IAssocAny = [], ignoreEmpty = true): IUser[]
{
    return mapApiDataToModelsArray<IUser, IModelFactory<IUser>>(createUser)(apiModels, ignoreEmpty)
}


export function mapApiDataToUser (apiModel: IAssocAny = {}, ignoreEmpty = true): IUser
{
    const user = mapApiDataToSingleModel<IUser, IModelFactory<IUser>>(createUser)(apiModel, ignoreEmpty)

    if (apiModel?.billing) {
        const billing = mapApiDataToSingleModel<IUserBilling, IModelFactory<IUserBilling>>(createUserBilling)(apiModel.billing, ignoreEmpty)
        user.setBilling(billing)
    }

    return user
}
