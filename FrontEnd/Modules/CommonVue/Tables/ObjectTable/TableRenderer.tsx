import { h } from 'vue'
import { TableData } from '../TableClasses/TableData'

export class TableRenderer
{
    public tableCss: string[] = []
    public headCss: string[] = []
    public bodyCss: string[] = []

    private _tableData? : TableData


    public setTableData (tableData : TableData)
    {
        this._tableData = tableData
    }


    // creates the table header
    private prepareHeader ()
    {

        if (this._tableData === undefined) {
            return
        }

        const head : Array<any> = []
        const columnsOrder : Array<string> = this._tableData.getColumnsOrder()
        const headCells = this._tableData.getHeaders()

        for (const headCellName of columnsOrder) {
            head.push(
                <th class={headCells[headCellName].name}>
                    <strong>{ headCells[headCellName].title }</strong>
                </th>
            )
        }

        return head
    }

    //creates table body
    private prepareBody (slots : any)
    {

        if (this._tableData === undefined) {
            return
        }

        const body : Array<any> = [] //final body JSX array
        const rows : Array<any> = this._tableData.getRows() //array of the row objects

        let renderedModel //model that is rendered
        let cells : Array<any> = [] //cell in the current row
        let colIndex = 0
        const columnAttrMap = this._tableData.getColumnsToAttributesMap() //column name : model attribute name
        const columnsOrder : Array<string> = this._tableData.getColumnsOrder() //order of the columns

        let index = -1
        for (const row of rows) { //each row

            index++

            renderedModel = row.getDataModel()
            cells = []
            colIndex = 0
            for (const column of columnsOrder ) { //each cell in the current row

                if (!columnAttrMap.hasOwnProperty(column)) continue

                if (slots.hasOwnProperty(column)) { //if slot was defined, use it
                    cells.push( <td>{ slots[column](renderedModel, index) }</td> )
                }
                else {
                    cells.push( <td>{ renderedModel.get(columnAttrMap[column]) }</td> )
                }
                colIndex++ //next cell in the current row
            }

            body.push(
                <tr>{ cells }</tr>
            )
        }

        return body
    }


    public render (slots : any)
    {
        return h(
        <div class="responsive-table-plugin">
            <div class="table-rep-plugin">
                <div class="table-responsive" data-pattern="priority-columns">
                    <table class={'table table-striped table-bordered ' + this.tableCss}>
                        <thead class={'objectTableHead ' + this.headCss}>
                            { this.prepareHeader() }
                        </thead>

                        <tbody class={'objectTableBody ' + this.bodyCss}>
                            { this.prepareBody(slots) }
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        )
    }
}

