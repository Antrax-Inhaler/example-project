import { IApiError } from '#CommonJs/Communication/Contracts/IApiError'
import { IMeta } from '#CommonJs/Communication/Contracts/IMeta'
import { IAssocAny } from '#CommonJs/Types/Associative types'

export interface IApiData<Data>
{
    data?: Data // mapped data

    rawData?: IAssocAny, // data coming from API - raw format

    message?: string

    error?: IApiError

    meta?: IMeta
}
