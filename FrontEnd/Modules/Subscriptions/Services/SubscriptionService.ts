import { IApiData } from '#CommonJs/Communication/Contracts/IApiData'
import { postApiData, getApiData, patchApiData, deleteApiData } from '#/App/IoC/Brokers/ApiEndPoints'
import { 
    API_ADMIN_SUBSCRIPTIONS, 
    API_ADMIN_SUBSCRIPTION,
    API_ADMIN_GET_SUBSCRIPTIONS_SEARCH 
} from '#Modules/Subscriptions/Brokers/ApiEndPoints'
import { ISubscription } from '#Modules/Subscriptions/Contracts/Models/ISubscription'

export async function getSubscriptions(params: any): Promise<IApiData<ISubscription[]>> {
    return getApiData(API_ADMIN_SUBSCRIPTIONS, params)
}

export async function getSubscriptionById(id: number): Promise<IApiData<ISubscription>> {
    const url = API_ADMIN_SUBSCRIPTION.replace('{id}', id.toString())
    return getApiData(url)
}

export async function getSubscriptionsBySearch(keywords: string, params: any): Promise<IApiData<ISubscription[]>> {
    const url = API_ADMIN_GET_SUBSCRIPTIONS_SEARCH.replace('{keywords}', keywords)
    return getApiData(url, params)
}

export async function createSubscription(data: Partial<ISubscription>): Promise<IApiData<ISubscription>> {
    return postApiData(API_ADMIN_SUBSCRIPTIONS, data)
}

export async function updateSubscription(id: number, data: Partial<ISubscription>): Promise<IApiData<ISubscription>> {
    const url = API_ADMIN_SUBSCRIPTION.replace('{id}', id.toString())
    return patchApiData(url, data)
}

export async function deleteSubscription(id: number): Promise<IApiData<void>> {
    const url = API_ADMIN_SUBSCRIPTION.replace('{id}', id.toString())
    return deleteApiData(url)
}