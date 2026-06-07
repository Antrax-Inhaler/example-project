<script lang="ts">
import '@vueform/multiselect/themes/default.css'
import { useProcessApiResponse } from '#CommonJs/Communication/Composables/UseProcessApiResponse'
import { IProcessApiResponseMessage } from '#CommonJs/Communication/Contracts/IProcessApiResponse'
import { useEventBus } from '#IoC/Composables/useEventBus'
import { createRole } from '#IoC/Models/Factories/RoleFactory'
import { createRole as createApiRole, getRoleById, updateRole } from '#IoC/Services/RolesService'
import { IAlert } from '#Modules/Alerts/Contracts/IAlert'
import Modal from '#Modules/CommonVue/Modal/Modal.vue'
import { ElOption, ElSelect } from 'element-plus'
import { ErrorMessage, Field, Form } from 'vee-validate'
import { defineComponent, onMounted, Ref, ref, toRef, VNodeRef } from 'vue'
import { object, string } from 'yup'
import { IRole } from '../../Contracts/Models/IRole'


function useRole (processApiResponseMessage: IProcessApiResponseMessage)
{
    const role = ref<IRole>(createRole())
    const availablePermissions = ref<string[]>([])

    const roleSchema = object({
        roleName: string().required().label('Name')
    })

    const savingRole = ref(false)

    async function getRoleAndPermissionsById (roleId: number|undefined): Promise<Ref<IRole>> {
        if (roleId) {
            const apiResponse = await getRoleById(roleId)

            if (apiResponse.data) role.value = apiResponse.data
        }

        let adminRole = role.value

        // Get admin role and extract the permissions
        if (roleId !== 1) {
            const apiAdminRoleResponse = await getRoleById(1)

            if (!apiAdminRoleResponse.data) return role

            adminRole = apiAdminRoleResponse.data
        }

        availablePermissions.value = adminRole.permissionsAsArray.map(permission => permission)

        return role
    }

    async function saveRole (role: Ref<IRole>): Promise<boolean> {
        savingRole.value = true

        const apiResponse = role.value.id
            ? await updateRole(role.value.id, role.value)
            : await createApiRole(role.value)

        const formMessage = processApiResponseMessage(apiResponse)

        if (apiResponse.error ) {
            savingRole.value = false

            return false
        }

        if (!role.value.id) {
            role.value.id = apiResponse.data?.id ?? null
        }

        const eventBus = useEventBus<IAlert>('alert/userMessage')
        eventBus.emit({ type: 'success', message: formMessage.value.message })

        savingRole.value = false

        return true
    }

    return {
        role, roleSchema, savingRole,
        getRoleAndPermissionsById, saveRole,
        availablePermissions,
    }
}

export default defineComponent({

    components: {
        'ywg-modal': Modal,
        'vee-form': Form,
        Field,
        ErrorMessage,
        ElSelect,
        ElOption
    },

     props: {
        roleId: {
            type: Number,
            default: null,
        },
    },

    emits: ['close', 'success'],

    async setup (props, { emit })
    {
        const roleId = toRef(props, 'roleId')
        const title = roleId.value ? 'Edit Role' : 'Add Role'
        const formRef = ref<VNodeRef>()

        const { formMessage, processApiResponseMessage } = useProcessApiResponse()
        const _processApiResponseMessage = processApiResponseMessage(formMessage, formRef)

        const { role, roleSchema, savingRole, getRoleAndPermissionsById, saveRole, availablePermissions } = useRole(_processApiResponseMessage)

        onMounted(async () => {
            role.value = (await getRoleAndPermissionsById(roleId.value)).value
        })

        async function modalConfirm () {
            const isSuccessful = await saveRole(role)

            if (isSuccessful) {
                emit('success')
            }
        }


        return {
            title, emit,
            role, roleSchema, savingRole, availablePermissions,
            formRef, formMessage,
            modalConfirm
        }
    },

})

</script>

<template>
    <ywg-modal
        :title="title"
        :is-scrollable="true"
        confirm-button="Save Role"
        :is-loading="savingRole"
        @close="emit('close')"
        @confirm="modalConfirm"
    >
        <vee-form
            ref="formRef"
            v-loading="savingRole"
            :validation-schema="roleSchema" as="div"
            class="form"
        >
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="roleName" class="mb-2">Role Name</label>
                    <Field
                        id="roleName"
                        v-model="role.roleName"
                        class="form-control"
                        name="roleName"
                        placeholder="Role Name"
                    />
                    <ErrorMessage class="text-danger" name="roleName" />
                </div>

                <div class="col-sm-12 mb-5">
                    <label for="permissions" class="mb-2">Permissions</label>
                    <br>
                    <Field
                        id="permissions"
                        v-slot="{ handleChange, handleBlur }"
                        class="form-control"
                        name="permissions"
                    >
                        <el-select
                            v-model="role.permissions"
                            multiple
                            filterable
                            allow-create
                            placeholder="add or remove permissions"
                            @change="handleChange"
                            @blue="handleBlur"
                        >
                            <el-option
                                v-for="(permission, index) in availablePermissions"
                                :key="permission + ' - ' + index"
                                :label="permission"
                                :value="permission"
                            />
                        </el-select>
                    </Field>
                    <ErrorMessage class="text-danger" name="permissions" />
                </div>
            </div>
        </vee-form>
        <template v-if="formMessage.message" #footer-message>
            <div
                class="d-block text-white pt-2 pb-2 px-5 text-center rounded"
                :class="{
                    'bg-danger' : formMessage.error,
                    'bg-success': !formMessage.error
                }"
            >
                {{ formMessage.message }}
            </div>
        </template>
    </ywg-modal>
</template>
