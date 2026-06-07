import { cellFactory } from './CellFactory'
import { Row } from './Row'


export const rowFactory: IRowFactory = () => new Row(cellFactory)

export interface IRowFactory
{
    (): Row
}
