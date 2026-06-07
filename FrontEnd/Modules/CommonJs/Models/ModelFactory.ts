import { IModel } from '../Contracts/IModel'
import { IModelFactory } from '../Contracts/IModelFactory'
import { IAssocAny } from '../Types/Associative types'


export function modelFactory<M extends IModel> (modelType): IModelFactory<M>
{
    return function (attributes: IAssocAny = {}, ignoreEmpty = false): M
    {
        const _modelType: new () => M = modelType
        const model = new _modelType()

        if (Object.keys(attributes).length > 0) {
            model.setAttributes(attributes, ignoreEmpty)
        }

        return model
    }
}
