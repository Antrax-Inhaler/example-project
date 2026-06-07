import { IApiError } from '#CommonJs/Communication/Contracts/IApiError'
import { IAssocAny } from '#CommonJs/Types/Associative types'


export class ApiError implements IApiError
{
    constructor (public code?: string, public data?: IAssocAny, public message?: string) {}

    getMessage (fallBack = 'Something went wrong'): string
    {
        return '[' + (this.code ?? '0') + ']: ' + (this.message ?? fallBack)
    }
}


export function createApiError (code?: string, data?: IAssocAny, message?: string): IApiError
{
    return new ApiError(code, data, message)
}
