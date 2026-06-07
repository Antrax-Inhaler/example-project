import { Cell } from './Cell'

export const cellFactory: ICellFactory = () => new Cell()

export interface ICellFactory
{
    (): Cell
}
