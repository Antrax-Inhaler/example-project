import { IModel } from '../Contracts/IModel'
import { IModelFactory } from '../Contracts/IModelFactory'
import { IAssocAny, IAssocType } from '../Types/Associative types'


export function mapApiDataToSingleModel<M extends IModel, MF extends IModelFactory<M>> (modelFactory: MF)
{
    return (apiData: IAssocAny, ignoreEmpty = true): M => modelFactory(apiData, ignoreEmpty)
}


export function mapApiDataToModelsArray<M extends IModel, MF extends IModelFactory<M>> (modelFactory: MF)
{
    return function (apiModels: Array<any> | IAssocAny, ignoreEmpty = true): M[]
    {
        //in case apiModels is an associative array
        const apiModelsAsArray: Array<any> = typeof apiModels === 'object' ? Object.keys(apiModels).map(key => apiModels[key]) : apiModels

        const modelsSimpleArray: M[] = []
        let model: M

        for (const apiModel of apiModelsAsArray) {
            model = mapApiDataToSingleModel<M, MF>(modelFactory)(apiModel, ignoreEmpty)
            modelsSimpleArray.push(model)
        }

        return modelsSimpleArray
    }
}


export function mapApiDataToModelsAssocArray<M extends IModel, MF extends IModelFactory<M>> (modelFactory: MF)
{
    return function (apiModels: Array<any> | IAssocAny, ignoreEmpty = true): IAssocType<M>
    {
        //in case apiModels is an associative array
        const apiModelsAsArray: Array<any> = typeof apiModels === 'object' ? Object.keys(apiModels).map(key => apiModels[key]) : apiModels

        const modelsAssocArray: IAssocType<M> = {}
        let model: M

        for (const apiModel of apiModelsAsArray) {
            model = mapApiDataToSingleModel<M, MF>(modelFactory)(apiModel, ignoreEmpty)
            if (model.id !== null)
                modelsAssocArray[model.id] = model
        }

        return modelsAssocArray
    }
}

