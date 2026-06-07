import { IApiData } from '#CommonJs/Communication/Contracts/IApiData'
import { API_COUNTRIES } from '#CommonJs/Utils/Brokers/ApiEndPoints'
import { ICountry } from '#CommonJs/Utils/Contracts/ICountry'
import { getApiData } from '#/App/IoC/Brokers/ApiEndPoints'

export async function getCountries (): Promise<IApiData<ICountry>>
{
    const apiCountries = await getApiData<ICountry>(API_COUNTRIES, {}, 'error', 'Loading of the countries list failed.')

    if (apiCountries.hasError()) {
        return { error: apiCountries.error }
    }

    return {
        data: apiCountries.getData({})
    }
}
