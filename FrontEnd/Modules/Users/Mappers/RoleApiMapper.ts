import { IModelFactory } from '#CommonJs/Contracts/IModelFactory'
import { IAssocAny } from '#CommonJs/Types/Associative types'
import { mapApiDataToModelsArray, mapApiDataToSingleModel } from '#IoC/Mappers/ApiMapper'
import { createRole } from '#IoC/Models/Factories/RoleFactory'
import { IRole } from '../Contracts/Models/IRole'


export function mapApiDataToRolesArray (apiModels: Array<any> | IAssocAny = [], ignoreEmpty = true): IRole[]
{
    return mapApiDataToModelsArray<IRole, IModelFactory<IRole>>(createRole)(apiModels, ignoreEmpty)
}


export function mapApiDataToRole (apiModel: IAssocAny = {}, ignoreEmpty = true): IRole
{
    return mapApiDataToSingleModel<IRole, IModelFactory<IRole>>(createRole)(apiModel, ignoreEmpty)
}
