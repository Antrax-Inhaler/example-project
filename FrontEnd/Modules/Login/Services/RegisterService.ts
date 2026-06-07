import { IApiData } from '#CommonJs/Communication/Contracts/IApiData'
import { ISucces } from '#CommonJs/Contracts/ISucces'
import { postApiData } from '#/App/IoC/Brokers/ApiEndPoints'
import { API_REGISTER } from '#Modules/Login/Brokers/ApiEndPoints'


export async function requestRegister (email: string, password: string, location: object, agree: boolean): Promise<IApiData<ISucces>>
{
    const params = {
        email: email,
        password: password,
        location: location,
        termAgree: agree
    }

    const apiRegistration = await postApiData(API_REGISTER, params)

    if (apiRegistration.hasError()) {
        return {
            error: apiRegistration.error,
            data: { success: false }
        }
    }

    return {
        message: apiRegistration.message,
        data: { success: true }
    }
}
