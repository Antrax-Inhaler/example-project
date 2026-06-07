import { IApiData } from '#CommonJs/Communication/Contracts/IApiData'
import { getApiData, postApiData } from '#/App/IoC/Brokers/ApiEndPoints'
import { ILogin } from '../Contracts/ILogin'
import { ILoginSocial } from '../Contracts/ILoginSocial'


export async function requestLogin (email: string, password: string, remember = false): Promise<IApiData<ILogin>>
{
    const params = {
        email: email,
        password: password,
        remember: remember
    }

    const apiLogin = await postApiData<ILogin> ('public/login', params) // no global warning, bcs modal login has its own message div

    if (apiLogin.hasError()) {
        return {
            error: apiLogin.error,
        }
    }

    return {
        message: apiLogin.message,
        data: apiLogin.getData({ adminDashboard: false })
    }
}


export async function requestCsrfCookie ()
{
    return await getApiData('public/csrf-cookie')
}


export async function requestEmailValidate (email: string)
{
    return await postApiData('user/email-validate', { email: email })
}


export async function requestLogout ()
{
    return await getApiData('public/logout')
}


export async function requestLoginWithFacebook ()
{
    const apiLogin = await getApiData<ILogin> ('login/facebook/redirect')

    if (apiLogin.hasError()) {
        return {
            accessToken: '',
            error: apiLogin.error?.getMessage()
        }
    }

    return {
        message: apiLogin.message,
        data: apiLogin.getData({ url: apiLogin.data?.url, adminDashboard: false })
    }
}


export async function loginWithFacebookCallback (code: string)
{
    const params = { code }

    const apiLogin = await getApiData<ILoginSocial> ('login/facebook/callback', params)

    if (apiLogin.hasError()) {
        return {
            accessToken: '',
            error: apiLogin.error?.getMessage()
        }
    }

    return apiLogin.getData({ message: apiLogin.message, adminDashboard: false, user: apiLogin.data?.user })
}


export async function requestLoginWithGoogle ()
{
    const apiLogin = await getApiData<ILogin> ('login/google/redirect')

    if (apiLogin.hasError()) {
        return {
            accessToken: '',
            error: apiLogin.error?.getMessage()
        }
    }

    return {
        message: apiLogin.message,
        data: apiLogin.getData({ url: apiLogin.data?.url, adminDashboard: false })
    }
}


export async function loginWithGoogleCallback (authuser: string, code: string, prompt: string, scope: string)
{
    const params = { authuser, code, prompt, scope }

    const apiLogin = await getApiData<ILoginSocial> ('login/google/callback', params)

    if (apiLogin.hasError()) {
        return {
            accessToken: '',
            error: apiLogin.error?.getMessage()
        }
    }

    return apiLogin.getData({ message: apiLogin.message, adminDashboard: false, user: apiLogin.data?.user })
}
