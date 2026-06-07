<script lang="ts">
import { debounce } from 'lodash-es'
import { defineComponent, onMounted, Ref, ref } from 'vue'
import { IPagination } from '#CommonJs/Pagination/Contracts/IPagination'
import GearIcon from '#Icons/solid/gear-solid.svg'
import EditIcon from '#Icons/regular/pen-to-square-regular.svg'
import TrashIcon from '#Icons/regular/trash-regular.svg'
import PlusIcon from '#Icons/regular/plus.svg'
import { createPagination } from '#IoC/Common/Factories/PaginationFactory'
import { getSubscriptions, getSubscriptionsBySearch, deleteSubscription } from '#IoC/Services/SubscriptionService'
import ButtonConfirm from '#Modules/CommonVue/Buttons/ButtonConfirm.vue'
import ResponsiveTable from '#Modules/CommonVue/Tables/ResponsiveTable/Table.vue'
import { ISubscription } from '#Modules/Subscriptions/Contracts/Models/ISubscription'
import { SubscriptionModel } from '#Modules/Subscriptions/Models/SubscriptionModel'
import { subscriptionTableHeaders, subscriptionToTableMap } from '../Settings/SubscriptionsTableHeaders'
import SubscriptionEditModal from '#Modules/Users/components/Modals/SubscriptionEditModal.vue'
import { ElMessage } from 'element-plus'

function useSubscriptions()
{
    const subscriptions: Ref<ISubscription[]> = ref([])
    const pagination = ref<IPagination>(createPagination())
    const loading = ref(false)

    async function loadSubscriptions(): Promise<void> {
        loading.value = true
        const paginationAttributes = {
            page: pagination.value.page,
            perPage: pagination.value.perPage,
            orderBy: pagination.value.attribute,
            order: pagination.value.order,
        }

        const paginatedSubscriptions = await getSubscriptions(paginationAttributes)

        subscriptions.value = (paginatedSubscriptions.data ?? []).map(item => {
            const model = new SubscriptionModel()
            model.setAttributes(item as any)
            return model
        }) as any

        if (paginatedSubscriptions.meta?.pagination) {
            pagination.value = paginatedSubscriptions.meta?.pagination
        }
        loading.value = false
    }

    const subscriptionsSearch = debounce(async (phrase) => {
        if (phrase) {
            loading.value = true
            const searchResponse = await getSubscriptionsBySearch(phrase, { page: 1, perPage: pagination.value.perPage })

            subscriptions.value = (searchResponse.data ?? []).map(item => {
                const model = new SubscriptionModel()
                model.setAttributes(item as any)
                return model
            }) as any

            if (searchResponse.meta?.pagination) {
                pagination.value = searchResponse.meta?.pagination
            }
            loading.value = false
        } else {
            await loadSubscriptions()
        }
    }, 450)

    async function paginationChanged(page: number, perPage: number) {
        pagination.value.page = page
        pagination.value.perPage = perPage

        await loadSubscriptions()
    }

    async function sort(attribute: string, order: string) {
        pagination.value.attribute = attribute
        pagination.value.order = order

        await loadSubscriptions()
    }

    async function deleteSubscriptionById(id: number): Promise<void> {
        const apiResponse = await deleteSubscription(id)

        if (!apiResponse.error) {
            ElMessage.success('Subscription deleted successfully')
            await loadSubscriptions()
        } else {
            ElMessage.error('Failed to delete subscription')
        }
    }

    return {
        subscriptions,
        pagination,
        loading,
        loadSubscriptions,
        subscriptionsSearch,
        paginationChanged,
        sort,
        deleteSubscriptionById
    }
}

function useSubscriptionsModal() {
    const currentSubscriptionId = ref<number | undefined>(undefined)
    const editModalShowed = ref(false)

    function showEditSubscriptionModal(subscriptionId: number | undefined = undefined) {
        editModalShowed.value = true
        currentSubscriptionId.value = subscriptionId
    }

    function subscriptionEditModalClosed() {
        editModalShowed.value = false
        currentSubscriptionId.value = undefined
    }

    return {
        currentSubscriptionId,
        editModalShowed,
        showEditSubscriptionModal,
        subscriptionEditModalClosed
    }
}

export default defineComponent({

    components: {
        'subscription-edit-modal': SubscriptionEditModal,
        ResponsiveTable,
        ButtonConfirm
    },

    setup() {
        const {
            subscriptions,
            pagination,
            loading,
            loadSubscriptions,
            subscriptionsSearch,
            paginationChanged,
            sort,
            deleteSubscriptionById
        } = useSubscriptions()

        const {
            currentSubscriptionId,
            editModalShowed,
            showEditSubscriptionModal,
            subscriptionEditModalClosed
        } = useSubscriptionsModal()

        onMounted(async () => {
            await loadSubscriptions()
        })

        async function subscriptionsUpdated() {
            subscriptionEditModalClosed()
            await loadSubscriptions()
        }

        async function subscriptionsCreated() {
            subscriptionEditModalClosed()
            await loadSubscriptions()
        }

        return {
            // Data
            subscriptions,
            pagination,
            loading,
            editModalShowed,
            currentSubscriptionId,

            // Table configuration
            subscriptionTableHeaders,
            subscriptionToTableMap,

            // Icons
            GearIcon,
            EditIcon,
            TrashIcon,
            PlusIcon,

            // Methods
            loadSubscriptions,
            subscriptionsSearch,
            paginationChanged,
            sort,
            showEditSubscriptionModal,
            subscriptionEditModalClosed,
            deleteSubscriptionById,
            subscriptionsUpdated,
            subscriptionsCreated
        }
    },
})
</script>

<template>
    <div class="dashboard-subscriptions">
        <div class="row mb-4">
            <div class="col-sm-4">
                <button class="btn btn-primary mb-2" @click="showEditSubscriptionModal()">
                    <FAIcon :icon="PlusIcon" fill="#ffffff" class="me-1" />
                    Add Subscription
                </button>
            </div>
            <div class="col-sm-8">
                
            </div>
        </div>

        <responsive-table
            v-loading="loading"
            table-title="Subscriptions"
            :headers="subscriptionTableHeaders"
            :models="subscriptions"
            :columns-attributes-map="subscriptionToTableMap"
            empty-records-text="No subscriptions found"
            :paginated="true"
            :pagination="pagination"
            @pagination-changed="paginationChanged"
            @sort="sort"
            @search="subscriptionsSearch"
        >
            <template #actions="subscriptionModel">
                <button class="btn btn-white waves-effect me-2" @click="showEditSubscriptionModal(subscriptionModel.id)">
                    <FAIcon :icon="EditIcon" />
                </button>
                <button-confirm
                    question="Are you sure you want to delete this subscription?"
                    :button-icon="TrashIcon"
                    @confirmed="deleteSubscriptionById(subscriptionModel.id)"
                />
            </template>
        </responsive-table>

        <subscription-edit-modal
            v-if="editModalShowed"
            :show-subscription-edit="editModalShowed"
            :subscription-id="currentSubscriptionId"
            :subscription-index="0"
            @closed="subscriptionEditModalClosed"
            @subscriptions-updated="subscriptionsUpdated"
            @subscriptions-created="subscriptionsCreated"
        />
    </div>
</template>

<style lang="scss" scoped>
.dashboard-subscriptions {
    .action {
        width: 200px;
    }
}
</style>