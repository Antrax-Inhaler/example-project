import { IApiError } from '#CommonJs/Communication/Contracts/IApiError'
import { IApiHeader } from '#CommonJs/Communication/Contracts/IApiHeader'
import { IMeta } from '#CommonJs/Communication/Contracts/IMeta'
import { IAssocAny, IAssocString } from '#CommonJs/Types/Associative types'


export interface IApiResponse<Data = IAssocAny>
{
    hasError (): boolean

    hasData (): boolean

    getData (fallBack: Data): Data

    data?: Data

    error?: IApiError

    message?: string

    header?: IApiHeader

    contentType: string

    meta?: IMeta

    responseHeaders: IAssocString
}
