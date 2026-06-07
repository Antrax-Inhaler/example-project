import { IPagination } from '#CommonJs/Pagination/Contracts/IPagination'
import { createPagination } from '#CommonJs/Pagination/Models/Factories/PaginationFactory'
import { IAssocAny } from '#CommonJs/Types/Associative types'
import { IMeta } from '../Contracts/IMeta'

export class Meta implements IMeta
{
    public pagination?: IPagination

    constructor (pagination: IAssocAny = {})
    {
        if (pagination) this.pagination = createPagination(pagination)
    }
}

export function createMeta (metaData: IAssocAny = {}): IMeta
{
    return new Meta(metaData?.pagination)
}

