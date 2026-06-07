import { IApiData } from '#CommonJs/Communication/Contracts/IApiData'
import { API_CURRENCIES } from '#CommonJs/Utils/Brokers/ApiEndPoints'
import { getApiData } from '#/App/IoC/Brokers/ApiEndPoints'

export async function getCurrencies (): Promise<IApiData<string[]>>
{
    const apiCurencies = await getApiData<string[]>(API_CURRENCIES, {}, 'error', 'Loading of the currencies list failed.')

    if (apiCurencies.hasError()) {
        return { error: apiCurencies.error }
    }

    return {
        data: apiCurencies.getData([])
    }
}
