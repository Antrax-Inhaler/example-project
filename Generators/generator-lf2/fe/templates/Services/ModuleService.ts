import { getApiData } from '#CommonJs/Communication/Brokers/ApiBroker'
import { IApiData } from '#CommonJs/Communication/Contracts/IApiData'
import { IAssocAny } from '#CommonJs/Types/Associative types'
import { API_PUBLIC_<%= modelBrokerName %>_GET_ALL } from '../Brokers/ApiEndPoints'
import { I<%= modelName %> } from '../Contracts/I<%= modelName %>'
import { mapApiDataTo<%= modelName %>sArray } from '../Mappers/<%= modelName %>ApiMapper'

export async function get<%= modelName %>s (params: IAssocAny = {}): Promise<IApiData<I<%= modelName %>[]>>
{
    const apiResponse = await getApiData(API_PUBLIC_<%= modelBrokerName %>_GET_ALL, params, 'error')

    if (apiResponse.hasError()) {
        return { error: apiResponse.error }
    }

    return {
        data: mapApiDataTo<%= modelName %>sArray(apiResponse.data),
        meta: apiResponse.meta
    }
}