import Axios, { AxiosInstance, AxiosResponse } from 'axios'
import Cookies from 'js-cookie'
import { IApiResponse } from '#CommonJs/Communication/Contracts/IApiResponse'
import { createApiError } from '#CommonJs/Communication/Models/ApiError'
import { createApiResponse } from '#CommonJs/Communication/Models/ApiResponse'
import { IAssocAny, IAssocString } from '#CommonJs/Types/Associative types'
import { app, isClient, isServer } from '#IoC/App'
import { createMeta } from './Models/Meta'

export const requestMeta = { headers: {}, xsrfToken: null } as IAssocAny
export const axiosInstance = {} as { axios: AxiosInstance }

const forwardedHeaders = [
    'access-control-allow-credentials',
    'set-cookie'
]

// XSRF token needs to be added to all API calls as a header. Axios picks up XSRF cookie, but not the header
function addAxiosInterceptor (axiosInstance: AxiosInstance) {
    axiosInstance.interceptors.request.use(
        (config) => {
            const xsrfToken = Cookies.get('XSRF-TOKEN')

            if (xsrfToken) {
                config.headers['X-XSRF-TOKEN'] = xsrfToken
            }

            return config
        },
        (error) => {
            return Promise.reject(error)
        }
    )
}

function axios ()
{
    // Client
    if (isClient && axiosInstance.axios) {
        return axiosInstance.axios as AxiosInstance
    } else if (isClient) {
        axiosInstance.axios = Axios.create({
            withCredentials: true,
            withXSRFToken: true
        })
        addAxiosInterceptor(axiosInstance.axios)

        return axiosInstance.axios as AxiosInstance
    }

    // Server
    const headers = {
        cookie: requestMeta.headers.cookie,
        host: requestMeta.host
    }

    if (isServer && requestMeta.xsrfToken) {
        headers['X-XSRF-TOKEN'] = requestMeta.xsrfToken
    }

    axiosInstance.axios = Axios.create({
        withCredentials: true,
        withXSRFToken: headers['X-XSRF-TOKEN'],
        headers,
    })

    return axiosInstance.axios as AxiosInstance
}


export async function getData<Data = IAssocAny> (command: string, params: IAssocAny = {}): Promise<IApiResponse<Data>>
{
    try {
        const apiLink = app.getApiLink(isServer) + '/'

        const paramsString = (Object.keys(params).length === 0) ? '' : _prepareUrlParameters(params)

        const response = await axios().get(apiLink + command + paramsString)

        const responseContentType = typeof response.headers['Content-Type'] === 'string' ? response.headers['Content-Type'] : ''

        return response?.data?.error === false || responseContentType.startsWith('image/') ? _processSuccess<Data>(response) : _processError<Data>(response)
    }
    catch (error) {
        return _processException<Data>(error)
    }
}


export async function postData<Data = IAssocAny> (command: string, data: any, params: IAssocString = {}, headers: IAssocString = {}): Promise<IApiResponse<Data>>
{
    try {
        const apiLink = app.getApiLink(isServer) + '/'

        const paramsString = (Object.keys(params).length === 0) ? '' : _prepareUrlParameters(params)

        const response = await axios().post(apiLink + command + paramsString, data, {
            headers: {
                'Content-Type': 'application/json',
                ...headers,
            },
        })

        return response?.data?.error === false ? _processSuccess<Data>(response) : _processError<Data>(response)
    }
    catch (error) {
        return _processException<Data>(error)
    }
}


export async function putData<Data = IAssocAny> (command: string, data: any, params: IAssocString = {}, headers: IAssocString = {}): Promise<IApiResponse<Data>>
{
    try {
        const apiLink = app.getApiLink(isServer) + '/'

        const paramsString = (Object.keys(params).length === 0) ? '' : _prepareUrlParameters(params)

        const response = await axios().put(apiLink + command + paramsString, data, {
            headers: {
                'Content-Type': 'application/json',
                ...headers,
            },
        })

        return response?.data?.error === false ? _processSuccess<Data>(response) : _processError<Data>(response)
    }
    catch (error) {
        return _processException<Data>(error)
    }
}


export async function patchData<Data = IAssocAny> (command: string, data: any, params: IAssocString = {}, headers: IAssocString = {}): Promise<IApiResponse<Data>>
{
    try {
        const apiLink = app.getApiLink(isServer) + '/'

        const paramsString = (Object.keys(params).length === 0) ? '' : _prepareUrlParameters(params)

        const response = await axios().patch(apiLink + command + paramsString, data, {
            headers: {
                'Content-Type': 'application/json',
                ...headers,
            },
        })

        return response?.data?.error === false ? _processSuccess<Data>(response) : _processError<Data>(response)
    }
    catch (error) {
        return _processException<Data>(error)
    }
}


export async function deleteData<Data = IAssocAny> (command: string, params = {}): Promise<IApiResponse<Data>>
{
    try {
        const apiLink = app.getApiLink(isServer) + '/'

        const paramsString = (Object.keys(params).length === 0) ? '' : _prepareUrlParameters(params)

        const response = await axios().delete(apiLink + command + paramsString)

        return response?.data?.error === false ? _processSuccess<Data>(response) : _processError<Data>(response)
    }
    catch (error) {
        return _processException<Data>(error)
    }
}


function _prepareUrlParameters (params: any): string
{
    let paramsString = ''

    if (typeof params === 'object') {
        paramsString = '?'

        for (const pn in params) {
            paramsString += pn + '=' + params[pn] + '&'
        }
        paramsString = paramsString.substring(0, paramsString.length - 1) //remove tail &
    }

    return paramsString
}


function _processException<Data> (error)
{
    console.log('Axios Exception: ', error)

    const apiResponse = createApiResponse<Data>(true)

    if ([500, 401, 403].includes(error.response?.status) && !error.response?.data?.code) { // unhandled internal server error
        apiResponse.error = createApiError('500')
    }
    else {
        const { code, data, message } = error.response.data
        apiResponse.error = createApiError(code, data, message)
    }

    return apiResponse
}

function forwardHeaders<Data> (response: AxiosResponse, apiResponse: IApiResponse<Data>)
{
    for (const forwardedHeader of forwardedHeaders) {
        apiResponse.responseHeaders[forwardedHeader] = response.headers?.[forwardedHeader]
    }
}


function _processError<Data> (response)
{
    const apiResponse = createApiResponse<Data>(true)

    const { code, data, message } = response.data
    apiResponse.error = createApiError(code, data, message)

    if (isServer) {
        forwardHeaders<Data>(response, apiResponse)
    }

    return apiResponse
}


function _processSuccess<Data> (response: AxiosResponse): IApiResponse<Data>
{
    const apiResponse = createApiResponse<Data>(false)

    const responseContentType = typeof response.headers['Content-Type'] === 'string' ? response.headers['Content-Type'] : ''

    if (responseContentType.startsWith('image/')) {
        apiResponse.data = response.data
    }
    else {
        apiResponse.data = response.data?.data || {}
    }

    apiResponse.message = response.data?.message
    apiResponse.header = response.data?.header ?? {}
    apiResponse.contentType = responseContentType

    if (isServer) {
        forwardHeaders<Data>(response, apiResponse)
    }

    if (response.data.meta) {
        apiResponse.meta = createMeta(response.data.meta)
    }

    return apiResponse
}
