import { TableHeadCell } from './TableHeadCell'


export const tableHeadCellFactory: ITableHeadCellFactory = () => new TableHeadCell()

export interface ITableHeadCellFactory {
    (): TableHeadCell
}
