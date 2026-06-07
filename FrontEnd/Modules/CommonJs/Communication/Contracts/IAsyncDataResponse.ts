import { IApiError } from '#CommonJs/Communication/Contracts/IApiError'
import { IAssocAny } from '#CommonJs/Types/Associative types'

export interface IAsyncDataResponse<Data>
{
    rawData: IAssocAny, // data coming from API in a raw format,

    mappedData: Data, // data mapped to a model

    error?: IApiError
}
