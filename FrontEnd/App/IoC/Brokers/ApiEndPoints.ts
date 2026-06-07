import { IApiResponse } from '#CommonJs/Communication/Contracts/IApiResponse'
import { IAssocAny, IAssocString } from '#CommonJs/Types/Associative types'
import { deleteData, getData, patchData, postData, putData } from '#IoC/Brokers/ApiCommunicator'
import { useEventBus } from '#IoC/Composables/useEventBus'
import { IAlert, IAlertType } from '#Modules/Alerts/Contracts/IAlert'


export async function getApiData<Data = IAssocAny> (endPoint: string, params: IAssocAny = {}, emitErrorType?: IAlertType, errorMessage?: string): Promise<IApiResponse<Data>>
{
    const apiData = await getData<Data>(endPoint, params)

    return processApiResponse(apiData, emitErrorType, errorMessage)
}


export async function deleteApiData<Data = IAssocAny> (endPoint: string, params: IAssocAny = {}, emitErrorType?: IAlertType, errorMessage?: string): Promise<IApiResponse<Data>>
{
    const apiData = await deleteData<Data>(endPoint, params)

    return processApiResponse(apiData, emitErrorType, errorMessage)
}


export async function putApiData<Data = IAssocAny> (endPoint: string, data: any,
                                                    params: IAssocAny = {}, emitErrorType?: IAlertType, errorMessage?: string, header: IAssocString = {}): Promise<IApiResponse<Data>>
{
    const apiData = await putData<Data>(endPoint, prepareDataForApi(data, header), params)

    return processApiResponse(apiData, emitErrorType, errorMessage)
}


export async function postApiData<Data = IAssocAny> (endPoint: string, data: any,
                                                     params: IAssocAny = {}, emitErrorType?: IAlertType, errorMessage?: string, header: IAssocString = {}): Promise<IApiResponse<Data>>
{
    const apiData = await postData<Data> (endPoint, prepareDataForApi(data, header), params, header)

    return processApiResponse(apiData, emitErrorType, errorMessage)
}


export async function patchApiData<Data = IAssocAny> (endPoint: string, data: any,
                                                      params: IAssocAny = {}, emitErrorType?: IAlertType, errorMessage?: string, header: IAssocString = {}): Promise<IApiResponse<Data>>
{
    const apiData = await patchData<Data>(endPoint, prepareDataForApi(data, header), params)

    return processApiResponse(apiData, emitErrorType, errorMessage)
}


function processApiResponse<Data> (apiData: IApiResponse<Data>, emitErrorType?: IAlertType, errorMessage?: string): IApiResponse<Data>
{
    if (!apiData.hasError()) return apiData

    if (emitErrorType) {
        const eventBus = useEventBus<IAlert>('alert/userMessage')

        eventBus.emit({ type: emitErrorType, message: apiData.error?.getMessage(errorMessage) })
    }

    return apiData
}


export function prepareDataForApi (data: any, head: IAssocString = {})
{
    return data instanceof FormData ? data : {
        'header': {
            ...head,
        },
        'body': data,
    }
}
