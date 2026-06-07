import { Ref, ref } from 'vue'
import { IProcessApiResponseMessage } from '#CommonJs/Communication/Contracts/IProcessApiResponse'
import { ICountry } from '#CommonJs/Utils/Contracts/ICountry'
import { ITimeZone } from '#CommonJs/Utils/Contracts/ITimeZone'
import { getCurrencies as getApiCurrencies } from '#Modules/Geo/Services/CurrencyService'
import { getCountries as getApiCountries } from '#Modules/Geo/Services/LocationService'
import { getTimezones as getApiTimezones } from '#Modules/Geo/Services/TimeService'


export function useGeoDataGetters (processApiResponseMessage: IProcessApiResponseMessage)
{
    async function getCountries (): Promise<Ref<ICountry>> {
        const apiResponse = await getApiCountries()
        processApiResponseMessage(apiResponse)

        const countries = ref<ICountry>({})
        if (apiResponse.error ) {
            return countries
        }

       countries.value = apiResponse.data ?? {}

        return countries
    }


    async function getTimezones (): Promise<Ref<ITimeZone[]>> {

        const apiResponse = await getApiTimezones()
        processApiResponseMessage(apiResponse)

        const timezones = ref<ITimeZone[]>([])
        if (apiResponse.error ) {
            return timezones
        }

        timezones.value = apiResponse.data ?? []

        return timezones
    }


    async function getCurrencies (): Promise<Ref<string[]>> {

        const apiResponse = await getApiCurrencies()
        processApiResponseMessage(apiResponse)

        const currencies = ref<string[]>([])

        if (apiResponse.error ) {
            return currencies
        }

        currencies.value = apiResponse.data ?? []

        return currencies
    }

    return {
        getCountries, getTimezones, getCurrencies
    }
}
