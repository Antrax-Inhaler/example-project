import { debounce } from 'lodash-es'
import { Ref, ref } from 'vue'
import { useProcessApiResponse } from '#CommonJs/Communication/Composables/UseProcessApiResponse'
import { IApiData } from '#CommonJs/Communication/Contracts/IApiData'
import { IModel } from '#CommonJs/Contracts/IModel'
import { IPagination } from '#CommonJs/Pagination/Contracts/IPagination'
import { createPagination } from '#CommonJs/Pagination/Models/Factories/PaginationFactory'
import { useEventBus } from '#IoC/Composables/useEventBus'
import { IAlert } from '#Modules/Alerts/Contracts/IAlert'
import { IApiGetBySearchMethod } from '#Modules/Composables/Contracts/IApiGetBySearchMethod'
import { ILoadPaginatedModels } from '#Modules/Composables/Contracts/ILoadPaginatedModels'

export function useApiModelsTable<M extends IModel> (apiGetModels: ILoadPaginatedModels<M>, apiGetBySearchMethod?: IApiGetBySearchMethod<M>,
                                                     deleteModelFromApi?: (id: number) => Promise<IApiData<number>>, alertNamespace?: string)
{
    const { formMessage, processApiResponseMessage: _processApiResponseMessage } = useProcessApiResponse()
    const processApiResponseMessage = _processApiResponseMessage(formMessage)

    const models: Ref<M[]> = ref([])
    const isDataLoading = ref(false)
    const pagination = ref<IPagination>(createPagination())

    async function loadModels (): Promise<void> {
        isDataLoading.value = true

        const paginationAttributes = {
            page: pagination.value.page,
            perPage: pagination.value.perPage,
            orderBy: pagination.value.attribute,
            order: pagination.value.order,
        }

        const paginatedModels = await apiGetModels(paginationAttributes)
        processApiResponseMessage(paginatedModels)

        models.value = paginatedModels.data ?? []

        if (paginatedModels.meta?.pagination) {
            pagination.value = paginatedModels.meta.pagination
        }

        isDataLoading.value = false
    }

    async function paginationChanged (page: number, perPage: number): Promise<void> {
        pagination.value.page = page
        pagination.value.perPage = perPage

        await loadModels()
    }

    async function sort (attribute: string, order: string): Promise<void> {
        pagination.value.attribute = attribute
        pagination.value.order = order

        await loadModels()
    }

    async function deleteModel (modelId: number): Promise<void> {
        if (!deleteModelFromApi) {
            return
        }

        const apiResponse = await deleteModelFromApi(modelId)
        const formMessage = processApiResponseMessage(apiResponse)

        if (!apiResponse.error) {
            const eventBus = useEventBus<IAlert>('alert/' + alertNamespace)
            eventBus.emit({ type: 'success', message: formMessage.value.message })

            await loadModels()
        }
    }

    const modelsSearch = debounce(async (phrase): Promise<void> => {
        if (!apiGetBySearchMethod) {
            return
        }

        if (phrase) {
            isDataLoading.value = true

            const searchResponse = await apiGetBySearchMethod(phrase, { page: 1, perPage: pagination.value.perPage, searchFor: phrase })
            processApiResponseMessage(searchResponse)

            models.value = searchResponse.data ?? []

            if (searchResponse.meta?.pagination) {
                pagination.value = searchResponse.meta.pagination
            }

            isDataLoading.value = false
        }
        else {
            await loadModels()
        }
    }, 450)

    return {
        models, pagination, modelsSearch, isDataLoading,
        loadModels, paginationChanged, sort, deleteModel
    }
}
