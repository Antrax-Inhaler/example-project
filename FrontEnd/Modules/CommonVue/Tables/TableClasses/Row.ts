import { Model } from '#CommonJs/Models/Model'
import { ICellFactory } from './CellFactory'


export class Row extends Model
{
    public name: string = ''
    public isSelected: boolean = false
    private _dataModel: any
    private _cellFactory: ICellFactory

    constructor (cellFactory: ICellFactory)
    {
        super()

        this._cellFactory = cellFactory
    }


    setDataModel (dataModel: any)
    {
        this._dataModel = dataModel
    }


    getDataModel (): any
    {
        return this._dataModel
    }
}
