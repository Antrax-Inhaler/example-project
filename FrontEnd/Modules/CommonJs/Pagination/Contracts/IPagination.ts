import { IModel } from '#CommonJs/Contracts/IModel'

export interface IPagination extends IModel
{
    page: number
    perPage: number
    total: number
    attribute: string
    order: string

    get showingFrom (): number

    get showingTo (): number

    get isFirstPage (): boolean

    get totalPages(): number
}
