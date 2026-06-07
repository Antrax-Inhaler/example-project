import { IApiData } from '#CommonJs/Communication/Contracts/IApiData'
import { API_TIMEZONES } from '#CommonJs/Utils/Brokers/ApiEndPoints'
import { ITimeZone } from '#CommonJs/Utils/Contracts/ITimeZone'
import { getApiData } from '#/App/IoC/Brokers/ApiEndPoints'

export async function getTimezones (): Promise<IApiData<ITimeZone[]>>
{
    const apiTimezones = await getApiData<ITimeZone[]>(API_TIMEZONES, {}, 'error', 'Loading of the timezones list failed.')

    if (apiTimezones.hasError()) {
        return { error: apiTimezones.error }
    }

    return {
        data: apiTimezones.getData([])
    }
}
