import 'element-plus/theme-chalk/src/base.scss'
import 'element-plus/theme-chalk/src/checkbox.scss'
import { ElCheckbox } from 'element-plus'
import { h, Ref } from 'vue'
import { IPagination } from '#CommonJs/Pagination/Contracts/IPagination'
import { VueEmit } from '#CommonJs/Types/Vue types'
import ArrowLeftIcon from '#Icons/regular/arrow-left.svg'
import ArrowRightIcon from '#Icons/regular/arrow-right.svg'
import FAIcon from '#Modules/CommonVue/Images/FAIcon.vue'
import { Row } from '../TableClasses/Row'
import { TableData } from '../TableClasses/TableData'

export class TableRenderer
{
    public headCss: string[] = []
    public bodyCss: string[] = []

    private _tableData? : TableData

    public setTableData (tableData : TableData)
    {
        this._tableData = tableData
    }

    // creates the table header
    private prepareHeader (actionsCell, headCellsRefs: Array<Ref<HTMLElement | null>>, numOfHiddenColumns: Ref<number>, emit, canSelect: boolean = true, hasActions: boolean = true, checkAllChange: (value: boolean) => void)
    {
        if (this._tableData === undefined) {
            return
        }

        const head : Array<any> = []
        const columnsOrder : Array<string> = this._tableData.getColumnsOrder()
        const headCells = this._tableData.getHeaders()
        const numOfCells: number = headCellsRefs.length

        head.push(<th></th>)

        if (canSelect) {
            head.push(
                <th style="width: 27px;" class="sorting_disabled dt-checkboxes-cell dt-checkboxes-select-all">
                    <div class="font-16 mb-0 text-center">
                        {h(ElCheckbox, { modelValue: this._tableData.isAllSelected, 'onUpdate:modelValue': (value) => checkAllChange(value as boolean), class: 'm-0' })}
                        <label class="form-check-label">&nbsp;</label>
                        </div>
                </th>
            )
        }

        for (const [i, headCellName] of columnsOrder.entries()) {
            const indexRight = numOfCells - i - 1
            head.push(
                <th class={headCells[headCellName].name + (headCells[headCellName].sortable ? ' sortable' : '')}
                    ref={headCellsRefs[indexRight]} style={{ 'display': indexRight < numOfHiddenColumns.value ? 'none' : 'table-cell', 'position': 'relative' }}
                    onClick={() => this.updateSorting(headCellName, emit)}>
                    { headCells[headCellName].title }
                </th>
            )
        }

        if (hasActions) {
            head.push(
                <th class="actionsHead" ref={actionsCell}>
                    <strong>Actions</strong>
                </th>
            )
        }

        return head
    }

    private updateSorting (headCellName: string, emit)
    {
        if (this._tableData === undefined) {
            return
        }

        const headCells = this._tableData.getHeaders()

        if (!headCells[headCellName].sortable) {
            return
        }

        const newSort = this._tableData?.setSorting(headCellName)
        emit('sort', newSort?.columnName, newSort?.order)
    }

    //creates table body
    private prepareBody (slots : any, numOfColumns: number, numOfHiddenColumns: Ref<number>, expandedRows: Ref<number[]>, expandRowToggle: (row: number) => void,
                        canSelect: boolean = true, hasActions: boolean = true, emptyRecordsText: string, modelCheckToggle: (row: Row, value: boolean) => void)
    {
        if (this._tableData === undefined) {
            return
        }

        const body: Array<any> = [] //final body JSX array
        const rows: Array<Row> = this._tableData.getRows() //array of the row objects

        let cells: any[] = [] //cell in the current row
        const columnAttrMap = this._tableData.getColumnsToAttributesMap() //column name : model attribute name
        const columnsOrder : Array<string> = this._tableData.getColumnsOrder() //order of the columns

        if (rows.length === 0) {
            body.push(
                <tr>
                    <td class="text-center" colspan={ numOfColumns + (hasActions ? 1 : 0) }>{ emptyRecordsText }</td>
                </tr>
            )
        }

        for (const [rowIndex, row] of rows.entries()) { //each row
            const renderedModel = row.getDataModel()

            cells = []

            cells.push(<td class="dtr-control" onClick={() => { if (numOfHiddenColumns.value) expandRowToggle(rowIndex) }}></td>)

            if (canSelect) {
                cells.push(
                    <td class="dt-checkboxes-cell">
                        <div class="font-16 mb-0 text-center">
                            {h(ElCheckbox, { modelValue: row.isSelected, 'onUpdate:modelValue': (value) => modelCheckToggle(row, value as boolean), class: 'm-0' })}
                            <label class="form-check-label">&nbsp;</label>
                        </div>
                    </td>
                )
            }

            for (const [colIndex, column] of columnsOrder.entries()) { //each cell in current row
                const indexRight = numOfColumns - colIndex - 1

                if (!columnAttrMap.hasOwnProperty(column)) continue
                cells.push(
                    <td
                        class={ column }
                        style={{ 'display': indexRight < numOfHiddenColumns.value ? 'none' : 'table-cell' }}
                        onClick={() => { if (numOfHiddenColumns.value) expandRowToggle(rowIndex) }}
                    >
                        {
                            slots.hasOwnProperty(column)
                            ? slots[column](renderedModel, rowIndex)
                            : renderedModel.get(columnAttrMap[column])
                        }
                    </td>
                )
            } //end of each cell

            if (hasActions) {
                cells.push(<td class="actions">{ slots.actions ? slots['actions'](renderedModel, rowIndex) : '' }</td>)
            }

            body.push(
                <tr>
                    { cells }
                </tr>
            )

            if (!expandedRows.value.includes(rowIndex)) {
                continue
            }

            // some columns are hidden, render expanded rows and show the hidden data
            const expandedColumns = columnsOrder.filter((c, index) => index > numOfColumns - numOfHiddenColumns.value - 1)

            const expandedCells: any[] = []
            for (const column of expandedColumns) {
                expandedCells.push(
                    <li>
                        <span class="dtr-title"> { column }: </span>
                        <span class="dtr-data">
                            {
                                slots.hasOwnProperty(column)
                                    ? slots[column](renderedModel, rowIndex)
                                    : renderedModel.get(columnAttrMap[column])
                            }
                        </span>
                    </li>
                )
            }

            body.push(
                <tr class="child">
                    <td class="child" colspan={numOfColumns - numOfHiddenColumns.value + 1} style="padding-left: 2%;">
                        <ul class="dtr-details">
                            { expandedCells }
                        </ul>
                    </td>

                </tr>
            )
        } //end of each row

        return body
    }

    private perpareFooter (emit: VueEmit, tableTitle: string, pagination: IPagination) {
        if (this._tableData === undefined || pagination == undefined) {
            return
        }

        const footer: Array<any> = []
        const pageNumbers: Array<number> = []

        for (let index = 1; index <= pagination.totalPages; index++) {
            pageNumbers.push(index)
        }

        footer.push(
            <div class="col-sm-12 col-md-5">
                <div class="dataTables_info" role="status" aria-live="polite">
                    Showing&nbsp;
                    {tableTitle.toLocaleLowerCase()} {pagination.showingFrom} to&nbsp;
                    {pagination.showingTo} of&nbsp;
                    {pagination.total}
                </div>
            </div>
        )

        footer.push(
            <div class="col-sm-12 col-md-7">
                <div class="dataTables_paginate paging_simple_numbers">
                    <ul class="pagination pagination-rounded">
                        <li class={'paginate_button page-item previous' + (pagination.isFirstPage ? ' disabled' : '')}>
                            <a aria-controls="products-datatable" data-dt-idx="0" tabindex="0" class="page-link"
                                onClick={() => emit('pagination-changed', pagination.page - 1, pagination.perPage)}>{h(FAIcon, { icon: ArrowLeftIcon } as any)}</a>
                        </li>
                        {pageNumbers.map(pageNumber =>
                            <li key={pageNumber} class={'paginate_button page-item' + (pageNumber === pagination.page ? ' active' : '')}>
                                <a aria-controls="products-datatable" data-dt-idx="1" tabindex="0" class="page-link"
                                    onClick={() => emit('pagination-changed', pageNumber, pagination.perPage)} >{pageNumber}</a>
                            </li>
                        )}
                        <li class={'paginate_button page-item next' + (pagination.page >= pagination.totalPages ? ' disabled' : '')} id="products-datatable_next">
                            <a aria-controls="products-datatable" data-dt-idx="3" tabindex="0" class="page-link"
                                onClick={() => emit('pagination-changed', pagination.page + 1, pagination.perPage)}>{h(FAIcon, { icon: ArrowRightIcon } as any)}</a></li>
                    </ul>
                </div>
            </div>
        )

        return footer
    }


    public render (slots : any, emit: VueEmit, tableTitle: string, responsiveTable, actionsCell, hasActions: boolean = true, headCellsRefs: Array<Ref<HTMLElement | null>>,
                   numOfHiddenColumns: Ref<number>, expandedRows: Ref<number[]>, expandRowToggle: (row: number) => void, checkAllChange: (value: boolean) => void,
                   modelCheckToggle: (row: Row, value: boolean) => void, paginated: boolean, pagination: IPagination, canSelect: boolean = true, emptyRecordsText: string)
    {
        const perPages = [10, 20, 50, 100]
        const initialPerPage = perPages.indexOf(pagination.perPage) > -1 ? pagination.perPage : 20
        const hasTopActions = slots.hasOwnProperty('topActions')

        return h(
        <div class="table-responsive" ref={responsiveTable}>
            <div class="dataTables_wrapper dt-bootstrap5 no-footer">
                <div class="row align-items-center">
                    <div class={'col-sm-12 ' + (hasTopActions ? 'col-md-2' : 'col-md-6')}>
                        <div class="dataTables_length">
                            <label class="m-0">Display
                                <select
                                    onChange={(e: any) => emit('pagination-changed', 1, parseInt(e?.target?.value) )}
                                    class="form-select form-select-sm mx-1"
                                    value={initialPerPage}>
                                    {perPages.map(perPage =>
                                        <option key={perPage} value={perPage}>{perPage}</option>
                                    )}
                                </select>
                                items
                            </label>
                        </div>
                    </div>
                    {hasTopActions &&
                        <div class="col-sm-12 col-md-7">{slots['topActions']()}</div>
                    }
                    <div class={'col-sm-12 ' + (hasTopActions ? 'col-md-3' : 'col-md-6')}>
                        <div class="dataTables_filter">
                            <label>Search:
                                <input type="search"
                                       onInput={(e: any) => emit('search', e.target?.value)}
                                       class="form-control form-control-sm" />
                            </label>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-12">
                        <table class={ 'table table-centered dt-responsive nowrap dataTable no-footer dtr-inline ' + (numOfHiddenColumns.value > 0 ? ' collapsed ' : '') }>
                            <thead class={'table-light ' + this.headCss}>
                                <tr>
                                    { this.prepareHeader(actionsCell, headCellsRefs, numOfHiddenColumns, emit, canSelect, hasActions, checkAllChange) }
                                </tr>
                            </thead>

                            <tbody class={this.bodyCss}>
                                { this.prepareBody(slots, headCellsRefs.length, numOfHiddenColumns, expandedRows, expandRowToggle, canSelect, hasActions, emptyRecordsText, modelCheckToggle) }
                            </tbody>
                        </table>
                    </div>
                </div>

                {paginated &&
                    <div class="row">
                        { this.perpareFooter(emit, tableTitle, pagination) }
                    </div>
                }
            </div>
        </div>
        )
    }
}

