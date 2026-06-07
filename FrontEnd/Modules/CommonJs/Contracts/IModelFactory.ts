import { IAssocAny } from '../Types/Associative types'
import { IModel } from './IModel'


export interface IModelFactory<M extends IModel>
{
    (attributes?: IAssocAny, ignoreEmpty?: boolean): M
}
