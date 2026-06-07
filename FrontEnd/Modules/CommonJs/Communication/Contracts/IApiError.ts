import { IAssocAny } from '#CommonJs/Types/Associative types'

export interface IApiError<Data = IAssocAny>
{
    // ywg type of code found in the php modules/Exceptions
    code?: string

    // data can contain errors for individual fields/attributes
    data?: Data

    // general message about the error
    message?: string

    getMessage (fallBack?: string): string
}
