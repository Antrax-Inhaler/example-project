import { IModel } from '../Contracts/IModel'
import { IAssocAny } from '#CommonJs/Types/Associative types'


export class Model implements IModel
{
    public id: number|null = null

    protected readonly _setableAttributes: string[] = []

    public setAttributes (attributes: IAssocAny, ignoreEmpty = false): void
    {
        let trueAttrName: string
        for (const attr in attributes) {
            trueAttrName = attr

            if (!(attr in this) && (('_' + attr) in this)) {
                trueAttrName = '_' + attr
            }
            else if (!(attr in this) && !(('_' + attr) in this) && !this._setableAttributes.includes(attr)) {
                continue
            }

            if (!ignoreEmpty || (ignoreEmpty && !!attributes[attr])) {
                this[trueAttrName] = attributes[attr]
            }
        }
    }


    public toArray (selectedAttributes: string[] = [], except: string[] = []): IAssocAny
    {
        selectedAttributes = selectedAttributes.length > 0 ? selectedAttributes : Object.getOwnPropertyNames(this)

        const outAttributes : IAssocAny = {}

        let trueAttrName: string
        for (const attrName of selectedAttributes) {
            if (attrName === '_setableAttributes') continue

            trueAttrName = attrName

            if (!(attrName in this)) {
                if (!(('_' + attrName) in this)) {
                    continue
                }
                trueAttrName = '_' + attrName
            }
            if (except.includes(attrName)) {
                continue
            }

            outAttributes[attrName] = this[trueAttrName]
        }

        return outAttributes
    }


    public get (attribute: string): unknown
    {
        return this[attribute]
    }
}