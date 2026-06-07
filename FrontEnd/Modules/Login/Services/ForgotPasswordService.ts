import { IApiData } from '#CommonJs/Communication/Contracts/IApiData'
import { ISucces } from '#CommonJs/Contracts/ISucces'
import { IAssocAny } from '#CommonJs/Types/Associative types'
import { replaceVariableInString } from '#CommonJs/Utils/StringUtils'
import { getApiData, postApiData } from '#/App/IoC/Brokers/ApiEndPoints'
import { API_GET_PASSWORD_RESET_BY_TOKEN } from '../Brokers/ApiEndPoints'
import { IToken } from '../Contracts/IToken'


export async function resetPasswordRequest (email: string, includeLink: boolean = false): Promise<IApiData<ISucces>>
{
    const apiData = await postApiData('public/password-reset-request', { email, includeLink }, {}, 'error')

    if (apiData.hasError()) {
        return { error: apiData.error }
    }

    return {
        data: { success: true },
        message: apiData.message
    }
}


export async function resetPassword (token : string, password: string): Promise<IApiData<ISucces>>
{
    const data = {
        token: token,
        password: password,
    }

    const apiData = await postApiData('public/password-reset', data)

    if (apiData.hasError()) {
        return { error: apiData.error }
    }

    return {
        data: { success: true },
    }
}


export async function getPasswordResetByToken (token: string, params: IAssocAny = {}): Promise<IApiData<IToken>>
{
    const apiData = await getApiData(replaceVariableInString(API_GET_PASSWORD_RESET_BY_TOKEN, 'token', token), params)

    if (apiData.hasError()) {
        return { error: apiData.error }
    }

    return {
        data: { token: apiData.data?.token ?? '' },
    }
}
