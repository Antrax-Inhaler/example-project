import { IPagination } from '#CommonJs/Pagination/Contracts/IPagination'
import { Model } from '#IoC/Models/Model'


export class Pagination extends Model implements IPagination
{
    public page: number = 1
    public perPage: number = 20
    public total: number = 0
    public attribute: string = 'id'
    public order: string = 'asc'

    get showingFrom (): number
    {
        return this.page == 1 ? 1 : (this.perPage * (this.page - 1)) + 1
    }

    get showingTo (): number
    {
        return this.perPage * this.page > this.total ? this.total : this.perPage * this.page
    }

    get isFirstPage (): boolean
    {
        return this.page === 1
    }

    get totalPages (): number
    {
        return Math.ceil(this.total / this.perPage)
    }
}
