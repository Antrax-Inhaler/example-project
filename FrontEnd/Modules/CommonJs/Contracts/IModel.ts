import { IAssocAny } from '../Types/Associative types'

export interface IModel
{
    id: number|null;

    setAttributes(attributes: IAssocAny, ignoreEmpty?: boolean): void

    toArray(selectedAttributes?: string[], except?: string[]): IAssocAny
}
