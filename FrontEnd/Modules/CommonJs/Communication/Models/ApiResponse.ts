import { IApiError } from '#CommonJs/Communication/Contracts/IApiError'
import { IApiHeader } from '#CommonJs/Communication/Contracts/IApiHeader'
import { IApiResponse } from '#CommonJs/Communication/Contracts/IApiResponse'
import { IAssocAny, IAssocString } from '#CommonJs/Types/Associative types'
import { IMeta } from '../Contracts/IMeta'


export class ApiResponse<Data = IAssocAny> implements IApiResponse<Data>
{
    private _hasError = false

    public data?: Data

    private _error?: IApiError

    public message?: string

    public header?: IApiHeader

    public contentType: string = ''

    public meta?: IMeta

    public responseHeaders: IAssocString = {}

    constructor (hasError = false)
    {
        this._hasError = hasError
    }

    hasError (): boolean
    {
        return this._hasError
    }

    hasData (): boolean
    {
        return !this._hasError && !!this.data
    }

    getData (fallBack: Data): Data
    {
        return this.data && !this._hasError ? this.data : fallBack
    }

    get error (): IApiError
    {
        if (!this._error) throw 'ApiResponse: Error not defined'

        return this._error
    }

    set error (error: IApiError)
    {
        this._error = error
    }
}


export function createApiResponse<Data = IAssocAny> (hasError = false, data?: Data): IApiResponse<Data>
{
    const apiResponse = new ApiResponse<Data>(hasError)

    if (data) {
        apiResponse.data = data
    }

    return apiResponse
}
