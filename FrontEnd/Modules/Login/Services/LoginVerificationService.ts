import { IApiData } from '#CommonJs/Communication/Contracts/IApiData'
import { postApiData } from '#/App/IoC/Brokers/ApiEndPoints'
import { IVerification } from '#Modules/Login/Contracts/IVerification'


export async function requestVerification (email: string, verificationCode: string): Promise<IApiData<IVerification>>
{
    const data = {
        email,
        verificationCode
    }

    const apiVerification = await postApiData<IVerification>('user/verify-account', data)

    if (apiVerification.hasError()) {
        return {
            error: apiVerification.error,
        }
    }

    return {
        message: apiVerification.message,
        data: apiVerification.getData({ verified: false })
    }
}


export async function resendVerification (email: string): Promise<IApiData<IVerification>>
{
    const apiVerification = await postApiData<IVerification>('user/new-account-verification-email', { email: email })

    if (apiVerification.hasError()) {
        return {
            error: apiVerification.error,
        }
    }

    return {
        message: apiVerification.message,
        data: apiVerification.getData({ verified: false })
    }
}
