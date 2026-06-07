import { modelFactory } from '#CommonJs/Models/ModelFactory'
import { IPagination } from '#CommonJs/Pagination/Contracts/IPagination'
import { IAssocAny } from '#CommonJs/Types/Associative types'
import { Pagination } from '../Pagination'


export function createPagination (attributes: IAssocAny = {}, ignoreEmpty = false)
{
    return modelFactory<IPagination>(Pagination)(attributes, ignoreEmpty)
}
