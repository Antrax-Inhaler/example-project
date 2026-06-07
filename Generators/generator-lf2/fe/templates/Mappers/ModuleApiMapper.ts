import { IModelFactory } from '#CommonJs/Contracts/IModelFactory'
import { IAssocAny } from '#CommonJs/Types/Associative types'
import { mapApiDataToModelsArray, mapApiDataToSingleModel } from '#IoC/Mappers/ApiMapper'
import { I<%= modelName %> } from '../Contracts/I<%= modelName %>'
import { create<%= modelName %> } from '../Models/Factories/<%= modelName %>Factory'

// <%= modelName %>
export function mapApiDataTo<%= modelName %>sArray (apiModels: Array<any> | IAssocAny = [], ignoreEmpty = true): I<%= modelName %>[]
{
    return mapApiDataToModelsArray<I<%= modelName %>, IModelFactory<I<%= modelName %>>>(create<%= modelName %>)(apiModels, ignoreEmpty)
}

export function mapApiDataTo<%= modelName %> (apiModel: IAssocAny = {}, ignoreEmpty = true): I<%= modelName %>
{
    return mapApiDataToSingleModel<I<%= modelName %>, IModelFactory<I<%= modelName %>>>(create<%= modelName %>)(apiModel, ignoreEmpty)
}
