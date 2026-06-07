import { ComponentInternalInstance, onDeactivated, onUnmounted, getCurrentInstance } from 'vue'
import { Context } from '#/App/Contracts/Context'
import { IApiData } from '#CommonJs/Communication/Contracts/IApiData'
import { IFetchAsyncData } from '#CommonJs/Communication/Contracts/Types'
import { IAssocAny } from '#CommonJs/Types/Associative types'
import { useId } from '#Core/Composables/UseId'

export function useAsyncData (context: Context, currentInstance: ComponentInternalInstance | null)
{
    async function getAsyncData<Data = IAssocAny> (fetcher: IFetchAsyncData, args: any[] = []) : Promise<IApiData<Data>> {
        const { isClient, initialState } = context
        const { getId } = useId(currentInstance)

        // get hashed componentID. In case multiple same components are siblings, this will not work // todo solve this
        const key = getId()

        if (!isClient) { // server side, get the data
            const apiResponse = await fetcher<Data>(...args)
            initialState.__asyncData[key] = apiResponse.rawData

            return {
                data: apiResponse.data
            }
        }

        const instance = currentInstance || getCurrentInstance()

        // remove data from initialState when component unmounts or deactivates
        onUnmounted(() => {
            if (isClient) initialState.__asyncData[key] = undefined
        }, instance)
        
        onDeactivated(() => {
            if (isClient) initialState.__asyncData[key] = undefined
        }, instance)

        // client side - get the data, only if it wasn't received on the server side
        if (initialState.__asyncData[key]) { // state exists from the server call, map it, return it
            return await fetcher<Data>(...args, initialState.__asyncData[key])
        }

        // no server-side call before, fetch the data on the client side
        return await fetcher<Data>(...args)
    }

    return {
        getAsyncData
    }
}
