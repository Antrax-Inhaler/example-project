import { Model } from '#CommonJs/Models/Model'
import { IAssocAny, IAssocString, IAssocType } from '#CommonJs/Types/Associative types'
import { Row } from './Row'
import { IRowFactory } from './RowFactory'
import { TableHeadCell } from './TableHeadCell'
import { ITableHeadCellFactory } from './TableHeadCellFactory'

declare global {
    interface Array<T> {
        move(from : number, to : number): Array<T>;
    }
}

Array.prototype.move = function (from : number, to : number) {
    this.splice(to, 0, this.splice(from, 1)[0])

    return this
}


export class TableData
{
    public name: string = ''
    public title: string = ''
    public cssAllColumns: Array<string> = []
    public cssHead: Array<string> = []
    public cssBody: Array<string> = []
    public sortingColumn?: string | null = null
    public sortingOrder?: string | null = null
    public isAllSelected: boolean = false
    public selected: Array<any> = []

    private _identifier: string = 'id'
    private _headFactory: ITableHeadCellFactory
    private _rowFactory: IRowFactory
    private _columnsOrder: string[] = []
    private _rows: Array<Row> = []
    private _modelUniques: Array<any> = [] //register uniques (usually id) of all the models to prevent duplicates
    private _columnsToAttributesMap: IAssocString = {} //maps attributes of the dataModel into proper column

    private _headCells: IAssocType<TableHeadCell> = {} //key of the array is the column name

    constructor (headFactory: ITableHeadCellFactory, rowFactory: IRowFactory)
    {
        this._headFactory = headFactory
        this._rowFactory = rowFactory
    }


    public addHeader (attributes: IAssocAny, position?: number) //position undefined means end of table (most right)
    {
        this._headCells[attributes.name] = this._headFactory()
        this._headCells[attributes.name].setAttributes(attributes)

        //insert at the end or in the specified position
        if (position === undefined || position >= this.numOfColumns() || position < 0) {
            if (!this._columnsOrder.includes(attributes.name))
                this._columnsOrder.push(attributes.name)
        }
        else {
            if (!this._columnsOrder.includes(attributes.name))
                this._columnsOrder.splice(position, 0, attributes.name) //put into the specified position
        }
    }


    public getHeaders (): IAssocType<TableHeadCell>
    {
        return this._headCells
    }


    public addRow (model: Model, position?: number) //position undefined means end of table (most right)
    {

        if (this._modelUniques.includes(model[this._identifier])) {
            return //model exists, don't add it again
        }

        const row = this._rowFactory()
        row.setDataModel(model)


        //insert at the end or in the specified position
        if (position === undefined || position >= this.numOfRows() || position < 0) {
               this._rows.push(row)
        }
        else {
            this._rows.splice(position, 0, row) //put into the specified position
        }

        this._modelUniques.push(model[this._identifier])
    }


    public clearRows ()
    {
        this._rows = []
        this._modelUniques = []
    }


    public clearCols ()
    {
        this._columnsOrder = []
    }


    public getRows (): Array<Row>
    {
        return this._rows
    }


    public setColumnsToAttributesMap (map: IAssocString)
    {
        this._columnsToAttributesMap = map

        for (const col in this._columnsToAttributesMap) { //  'col_attr': null  is the same as 'col_attr': 'col_attr' - avoid repeating the same attribute name
            if (!this._columnsToAttributesMap[col])
                this._columnsToAttributesMap[col] = col
        }
    }


    public getColumnsToAttributesMap (): IAssocString
    {
        return this._columnsToAttributesMap
    }


    public moveColumn (from, to)
    {
        if (to > this.numOfColumns()) {
            to = this.numOfColumns()
        }
        else if (to < 0)
            to = 0

        this._columnsOrder.move(from, to)
    }


    public moveRow (from, to)
    {
        if (to > this.numOfRows()) {
            to = this.numOfRows()
        }
        else if (to < 0)
            to = 0

        this._rows.move(from, to)
    }


    private numOfRows (): number
    {
        return this._rows?.length
    }


    private numOfColumns (): number
    {
        return Object.keys(this._headCells)?.length
    }


    public getColumnsOrder (): Array<string>
    {
        return this._columnsOrder
    }


    public setSorting (columnName: string)
    {
        this.sortingOrder = this.sortingColumn != columnName ? 'asc' : this.sortingOrder === 'asc' ? 'desc' : 'asc'
        this.sortingColumn = columnName

        return {
            columnName,
            order: this.sortingOrder
        }
    }

    public toggleSelectAllModels (isSelected: boolean)
    {
        this.isAllSelected = isSelected

        this._rows.forEach(row => {
            row.isSelected = isSelected
        })
    }


    public toggleSelectModel (row: Row, isSelected: boolean)
    {
        row.isSelected = isSelected
    }


    public getSelectedModelIds ()
    {
        return this._rows
            .filter(row => row.isSelected)
            .map(row => row.getDataModel()[this._identifier])
    }
}
