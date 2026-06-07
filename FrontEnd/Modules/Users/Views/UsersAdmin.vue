<script lang="ts">
import { debounce } from 'lodash-es'
import { defineComponent, onMounted, ref } from 'vue'
import { useProcessApiResponse } from '#CommonJs/Communication/Composables/UseProcessApiResponse'
import { IProcessApiResponseMessage } from '#CommonJs/Communication/Contracts/IProcessApiResponse'
import { IPagination } from '#CommonJs/Pagination/Contracts/IPagination'
import EditIcon from '#Icons/regular/pen-to-square-regular.svg'
import PlusIcon from '#Icons/regular/plus.svg'
import TrashIcon from '#Icons/regular/trash-regular.svg'
import GearIcon from '#Icons/solid/gear-solid.svg'
import { createPagination } from '#IoC/Common/Factories/PaginationFactory'
import { useEventBus } from '#IoC/Composables/useEventBus'
import { deleteUser as deleteUserFromApi, getUsers, getUsersBySearch } from '#IoC/Services/UsersService'
import { IAlert } from '#Modules/Alerts/Contracts/IAlert'
import ButtonConfirm from '#Modules/CommonVue/Buttons/ButtonConfirm.vue'
import ResponsiveTable from '#Modules/CommonVue/Tables/ResponsiveTable/Table.vue'
import { IUser } from '#Modules/Users/Contracts/Models/IUser'
import AddEditUser from '../components/Modals/AddEditUser.vue'
import UserNotes from '../components/UserNotes.vue'
import { userTableHeaders, userToTableMap } from '../Settings/UsersTableHeaders'


function useUsers (processApiResponseMessage: IProcessApiResponseMessage)
{
    const users = ref<IUser[]>([])
    const isDataLoading = ref(false)
    const pagination = ref<IPagination>(createPagination())

    async function loadUsers (): Promise<void> {
        isDataLoading.value = true

        const paginationAttributes = {
            page: pagination.value.page,
            perPage: pagination.value.perPage,
            orderBy: pagination.value.attribute,
            order: pagination.value.order,
        }

        const paginatedUsers = await getUsers(paginationAttributes)
        processApiResponseMessage(paginatedUsers)

        users.value = paginatedUsers.data ?? []

        if (paginatedUsers.meta?.pagination) {
            pagination.value = paginatedUsers.meta.pagination
        }

        isDataLoading.value = false
    }

    async function paginationChanged (page: number, perPage: number): Promise<void> {
        pagination.value.page = page
        pagination.value.perPage = perPage

        await loadUsers()
    }

    async function sort (attribute: string, order: string): Promise<void> {
        pagination.value.attribute = attribute
        pagination.value.order = order

        await loadUsers()
    }

    async function deleteUser (userId: number): Promise<void> {
        const apiResponse = await deleteUserFromApi(userId)
        const formMessage = processApiResponseMessage(apiResponse)

        if (!apiResponse.error) {
            const eventBus = useEventBus<IAlert>('alert/userMessage')
            eventBus.emit({ type: 'success', message: formMessage.value.message })

            await loadUsers()
        }
    }

    const usersSearch = debounce(async (phrase): Promise<void> => {
        if ( phrase ) {
            isDataLoading.value = true

            const searchResponse = await getUsersBySearch(phrase, { page: 1, perPage: pagination.value.perPage })
            processApiResponseMessage(searchResponse)

            users.value = searchResponse.data ?? []

            if (searchResponse.meta?.pagination) {
                pagination.value = searchResponse.meta.pagination
            }

            isDataLoading.value = false
        }
        else {
            await loadUsers()
        }
    }, 450)

    return {
        users, pagination, usersSearch, isDataLoading,
        loadUsers, paginationChanged, sort, deleteUser
    }
}

function useUserModal ()
{
    const currentUserId = ref<number | null>(null)
    const editModalShowed = ref(false)

    function showEditUserModal (user?: IUser): void {
        editModalShowed.value = true
        if (user) currentUserId.value = user.id
    }

    function userEditModalClosed (): void {
        editModalShowed.value = false
        currentUserId.value = null
    }

    return {
        currentUserId, editModalShowed, showEditUserModal, userEditModalClosed
    }
}

function useNotesModal ()
{
    const notesModalVisible = ref(false)
    const selectedUserId = ref<number | null>(null)
    const selectedUserName = ref<string | null>(null)

    function showNotesModal(userId: number, userName?: string): void {
        selectedUserId.value = userId
        selectedUserName.value = userName || `User ${userId}`
        notesModalVisible.value = true
    }

    function closeNotesModal(): void {
        notesModalVisible.value = false
        selectedUserId.value = null
        selectedUserName.value = null
    }

    return {
        notesModalVisible,
        selectedUserId,
        selectedUserName,
        showNotesModal,
        closeNotesModal
    }
}

export default defineComponent({

    components: {
        ResponsiveTable,
        ButtonConfirm,
        AddEditUser,
        UserNotes,
    },

    async setup ()
    {
        const { formMessage, processApiResponseMessage } = useProcessApiResponse()
        const _processApiResponseMessage = processApiResponseMessage(formMessage)
        const { users, pagination, isDataLoading, loadUsers, paginationChanged, usersSearch, sort, deleteUser } = useUsers(_processApiResponseMessage)
        const { currentUserId, editModalShowed, showEditUserModal, userEditModalClosed } = useUserModal()
        const { notesModalVisible, selectedUserId, selectedUserName, showNotesModal, closeNotesModal } = useNotesModal()

        onMounted(async () => {
            await loadUsers()
        })

        async function userAddEditSuccess (): Promise<void> {
            userEditModalClosed()
            await loadUsers()
        }

        return {
            users, pagination, isDataLoading,
            GearIcon, EditIcon, TrashIcon, PlusIcon,
            userTableHeaders, userToTableMap,

            currentUserId, editModalShowed, showEditUserModal, userEditModalClosed, userAddEditSuccess,
            notesModalVisible, selectedUserId, selectedUserName, showNotesModal, closeNotesModal,

            paginationChanged, sort, deleteUser, usersSearch
        }
    },
})
</script>


<template>
    <div>
        <div class="row mb-4">
            <div class="col-sm-4">
                <button class="btn btn-primary mb-2" :disabled="isDataLoading" @click="showEditUserModal()">
                    <FAIcon :icon="PlusIcon" fill="#ffffff"/>
                    Add User
                </button>
            </div>
            <div class="col-sm-8">
                <div class="text-sm-end">
                    <!-- <button type="button" class="btn btn-primary mb-2 me-1" :disabled="isDataLoading">
                        <FAIcon :icon="GearIcon" fill="#ffffff"/>
                    </button> -->
                </div>
            </div>
        </div>

        <responsive-table
            v-loading="isDataLoading"
            table-title="Users"
            :headers="userTableHeaders"
            :models="users"
            :columns-attributes-map="userToTableMap"
            empty-records-text="No users"
            :paginated="true"
            :pagination="pagination"
            :can-select="false"
            @pagination-changed="paginationChanged"
            @search="usersSearch"
            @sort="sort"
        >
            <template #email="userModel">
                <div class="email">
                    {{ userModel.email }}
                </div>
            </template>

            <template #actions="userModel">
                <button class="btn btn-white waves-effect me-1" @click="showNotesModal(userModel.id, userModel.email)" title="View Notes">
                    📝 Notes
                </button>
                <button class="btn btn-white waves-effect me-1" @click="showEditUserModal(userModel)">
                    <FAIcon :icon="EditIcon" />
                </button>
                <button-confirm question="Are you sure, you want to delete this user?" :button-icon="TrashIcon" @confirmed="deleteUser(userModel.id)"/>
            </template>
        </responsive-table>

        <add-edit-user
            v-if="editModalShowed"
            :user-id="currentUserId ?? undefined"
            @close="userEditModalClosed"
            @success="userAddEditSuccess"
        />

        <!-- Notes Modal -->
        <el-dialog 
            v-model="notesModalVisible" 
            :title="`Notes for ${selectedUserName}`" 
            width="600px"
            @close="closeNotesModal"
        >
            <UserNotes 
                :user-id="selectedUserId ?? 0" 
                v-if="notesModalVisible" 
            />
        </el-dialog>
    </div>
</template>