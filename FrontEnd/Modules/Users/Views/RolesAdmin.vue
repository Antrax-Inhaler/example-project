<script lang="ts">
import { debounce } from 'lodash-es'
import { defineAsyncComponent, defineComponent, onMounted, ref } from 'vue'
import { useProcessApiResponse } from '#CommonJs/Communication/Composables/UseProcessApiResponse'
import { IProcessApiResponseMessage } from '#CommonJs/Communication/Contracts/IProcessApiResponse'
import { IPagination } from '#CommonJs/Pagination/Contracts/IPagination'
import EditIcon from '#Icons/regular/pen-to-square-regular.svg'
import TrashIcon from '#Icons/regular/trash-regular.svg'
import GearIcon from '#Icons/solid/gear-solid.svg'
import { createPagination } from '#IoC/Common/Factories/PaginationFactory'
import { useEventBus } from '#IoC/Composables/useEventBus'
import { deleteRole as deleteApiRole, getRoles, getRolesBySearch } from '#IoC/Services/RolesService'
import { IAlert } from '#Modules/Alerts/Contracts/IAlert'
import ButtonConfirm from '#Modules/CommonVue/Buttons/ButtonConfirm.vue'
import ResponsiveTable from '#Modules/CommonVue/Tables/ResponsiveTable/Table.vue'
import { IRole } from '#Modules/Users/Contracts/Models/IRole'
import { roleTableHeaders, roleToTableMap } from '#Modules/Users/Settings/RolesTableHeaders'

function useRoles (processApiResponseMessage: IProcessApiResponseMessage)
{
    const roles = ref<IRole[]>([])
    const pagination = ref<IPagination>(createPagination())
    const gettingRoles = ref(false)

    async function loadRoles (): Promise<void> {
        gettingRoles.value = true

        const paginationAttributes = {
            page: pagination.value.page,
            perPage: pagination.value.perPage,
            orderBy: pagination.value.attribute,
            order: pagination.value.order,
        }

        const paginatedRoles = await getRoles(paginationAttributes)
        processApiResponseMessage(paginatedRoles)

        roles.value = paginatedRoles.data ?? []

        if (paginatedRoles.meta?.pagination) {
            pagination.value = paginatedRoles.meta.pagination
        }

        gettingRoles.value = false
    }

    const rolesSearch = debounce(async (phrase): Promise<void> => {
        gettingRoles.value = true

        const searchResponse = await getRolesBySearch(phrase, { page: 1, perPage: pagination.value.perPage })

        roles.value = searchResponse.data ?? []

        if (searchResponse.meta?.pagination) {
            pagination.value = searchResponse.meta.pagination
        }

        gettingRoles.value = false
    }, 450)

    async function paginationChanged (page: number, perPage: number): Promise<void> {
        pagination.value.page = page
        pagination.value.perPage = perPage

        await loadRoles()
    }

    async function sort (attribute: string, order: string): Promise<void> {
        pagination.value.attribute = attribute
        pagination.value.order = order

        await loadRoles()
    }

    async function deleteRole (userId: number): Promise<void> {
        const apiResponse = await deleteApiRole(userId)
        const formMessage = processApiResponseMessage(apiResponse)

        if (!apiResponse.error) {
            const eventBus = useEventBus<IAlert>('alert/userMessage')
            eventBus.emit({ type: 'success', message: formMessage.value.message })
            await loadRoles()
        }
    }

    return {
        roles, pagination, gettingRoles,
        loadRoles, rolesSearch, paginationChanged, sort, deleteRole
    }
}

function useRoleModal ()
{
    const currentRoleId = ref<number | null>(null)
    const editModalShowed = ref(false)

    function showEditRoleModal (role?: IRole): void {
        editModalShowed.value = true

        if (role) currentRoleId.value = role.id
    }

    function roleEditModalClosed (): void {
        editModalShowed.value = false
        currentRoleId.value = null
    }

    return { currentRoleId, editModalShowed, showEditRoleModal, roleEditModalClosed }
}

export default defineComponent({

    components: {
        'role-edit-modal': defineAsyncComponent(() => import('../components/Modals/RoleEditModal.vue')),
        ResponsiveTable,
        ButtonConfirm
    },

    async setup ()
    {
        const formRef = ref()
        const { formMessage, processApiResponseMessage } = useProcessApiResponse()
        const _processApiResponseMessage = processApiResponseMessage(formMessage, formRef)
        const { roles, pagination, gettingRoles, loadRoles, rolesSearch, paginationChanged, sort, deleteRole } = useRoles(_processApiResponseMessage)
        const { currentRoleId, editModalShowed, showEditRoleModal, roleEditModalClosed } = useRoleModal()

        onMounted(async () => {
            await loadRoles()
        })

        async function roleAddEditSuccess (): Promise<void> {
            roleEditModalClosed()
            await loadRoles()
        }

        function isEditableDeletable (roleId: number): boolean {
            const uneditableRoleIds = [1, 2, 3]

            return uneditableRoleIds.findIndex(ri => ri == roleId) < 0
        }

        function getRolePermissionsText (role: IRole): string {
            if (role.permissions.length < 1) return ''

            return role.permissions.reduce((permissionStr, permission, currentIndex) => permissionStr + (currentIndex > 0 ? ', ' : '') + permission, '')
        }

        return {
            roleTableHeaders, roleToTableMap, GearIcon,
            roles, gettingRoles, pagination, rolesSearch, paginationChanged, sort, deleteRole,
            currentRoleId, editModalShowed, showEditRoleModal, roleEditModalClosed,
            roleAddEditSuccess, isEditableDeletable, getRolePermissionsText, EditIcon, TrashIcon
        }
    },

})

</script>

<template>
  <div class="dashboard-roles">
    <div class="row mb-4">
      <div class="col-sm-4">
        <button class="btn btn-primary mb-2" :disabled="gettingRoles" @click="showEditRoleModal()"><i
          class="mdi mdi-plus-circle me-1"></i>Add Role
        </button>
      </div>
      <div class="col-sm-8">
        <div class="text-sm-end">
          <button type="button" :disabled="gettingRoles" class="btn btn-primary mb-2 me-1">
            <FAIcon :icon="GearIcon" fill="#ffffff"/>
          </button>
        </div>
      </div>
    </div>

    <responsive-table
      v-loading="gettingRoles"
      table-title="Roles"
      :headers="roleTableHeaders"
      :models="roles"
      :columns-attributes-map="roleToTableMap"
      empty-records-text="No roles"
      :paginated="true"
      :pagination="pagination"
      :can-select="false"
      @pagination-changed="paginationChanged"
      @sort="sort"
      @search="rolesSearch"
    >
      <template #permissions="roleModel">
        <client-only>
          <el-tooltip :content="getRolePermissionsText(roleModel)">
            {{ getRolePermissionsText(roleModel) }}
          </el-tooltip>
        </client-only>
      </template>
      <template #actions="roleModel">
        <template v-if="isEditableDeletable(roleModel.id)">
          <button class="btn btn-white waves-effect" @click="showEditRoleModal(roleModel)">
            <FAIcon :icon="EditIcon" class="me-2"/>
          </button>
          <button-confirm question="Are you sure, you want to delete this user?" :button-icon="TrashIcon"
                          @confirmed="deleteRole(roleModel.id)"/>
        </template>
      </template>
    </responsive-table>

    <role-edit-modal
      v-if="editModalShowed"
      :role-id="currentRoleId ?? undefined"
      @close="roleEditModalClosed"
      @success="roleAddEditSuccess"
    />
  </div>
</template>

<style lang="scss" scoped>

.action{
    width:200px;
}
:deep(td.permissions) {
    max-width: 25em;
    overflow: hidden;
    text-overflow: ellipsis;
}
</style>
