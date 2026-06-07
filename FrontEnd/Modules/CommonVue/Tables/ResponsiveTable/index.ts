/// Table data objects
import { rowFactory } from '../TableClasses/RowFactory'
import { TableData } from '../TableClasses/TableData'
import { tableHeadCellFactory } from '../TableClasses/TableHeadCellFactory'
import { TableRenderer } from './TableRenderer'

export const createTableData = () => new TableData(tableHeadCellFactory, rowFactory)
export const createTableRenderer = () => new TableRenderer()

