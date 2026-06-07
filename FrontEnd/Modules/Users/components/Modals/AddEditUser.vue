<script lang="ts">
import { useProcessApiResponse } from '#CommonJs/Communication/Composables/UseProcessApiResponse'
import { IProcessApiResponseMessage } from '#CommonJs/Communication/Contracts/IProcessApiResponse'
import { ICountry } from '#CommonJs/Utils/Contracts/ICountry'
import { ITimeZone } from '#CommonJs/Utils/Contracts/ITimeZone'
import { useEventBus } from '#IoC/Composables/useEventBus'
import { useGeoDataGetters } from '#IoC/Composables/UseGeoDataGetters'
import { createUserWithBilling } from '#IoC/Models/Factories/UserFactory'
import { resetPasswordRequest } from '#IoC/Services/ForgotPasswordService'
import { getUserRoles as getApiUserRoles } from '#IoC/Services/RolesService'
import { createUser, getUserById, updateUser } from '#IoC/Services/UsersService'
import { IAlert } from '#Modules/Alerts/Contracts/IAlert'
import Modal from '#Modules/CommonVue/Modal/Modal.vue'
import { ErrorMessage, Field, Form } from 'vee-validate'
import { defineComponent, Ref, ref, toRef, watch } from 'vue'
import { number, object, string } from 'yup'
import { IRole } from '../../Contracts/Models/IRole'
import { IUser } from '../../Contracts/Models/IUser'


function useUser (processApiResponseMessage: IProcessApiResponseMessage)
{
    const user = ref<IUser>(createUserWithBilling())

    const userSchema = object({
        firstName: string().required().nullable().max(64).label('first name'),
        lastName: string().nullable().max(64).label('last name'),
        email: string().email().max(128).required().nullable(),
        username: string().nullable().max(32).matches(/^[a-z0-9][a-z0-9_-]+/),
        phone: string().nullable().max(15),
        roleId: number().required().nullable().label('role'),
        billing: object({
            address1: string().nullable().max(200).label('address1'),
            address2: string().nullable().max(200).label('address2'),
            city: string().nullable().max(120).label('city'),
            company: string().nullable().max(128).label('company name'),
            companyNumber: string().nullable().max(20).label('company number'),
            country: string().nullable().label('country'),
            currency: string().nullable().max(3).label('currency'),
            state: string().nullable().max(120).label('state'),
            vat: string().nullable().max(20).label('vat number'),
        })
    })

    const savingUser = ref(false)

    async function getUser (userId?: number): Promise<Ref<IUser>> {
        if (!userId) return user

        const apiResponse = await getUserById(userId)
        processApiResponseMessage(apiResponse)

        if (apiResponse.data) {
            user.value = apiResponse.data
        }

        return user
    }

    async function saveUser (user: Ref<IUser>): Promise<boolean> {
        savingUser.value = true

        const apiResponse = user.value.id
            ? await updateUser(user.value)
            : await createUser(user.value)

        const formMessage = processApiResponseMessage(apiResponse)

        if (apiResponse.error ) {
            savingUser.value = false

            return false
        }

        if (!user.value.id) {
            user.value.id = apiResponse.data?.id ?? null
        }

        const eventBus = useEventBus<IAlert>('alert/userMessage')
        eventBus.emit({ type: 'success', message: formMessage.value.message })

        savingUser.value = false

        return true
    }

    return {
        user, userSchema, savingUser, saveUser, getUser
    }
}

function useUserRoles (processApiResponseMessage: IProcessApiResponseMessage)
{
    async function getUserRoles (): Promise<Ref<IRole[]>> {
        const userRoles = ref<IRole[]>([])

        const apiResponse = await getApiUserRoles()
        processApiResponseMessage(apiResponse)

        userRoles.value = apiResponse.data ?? []

        return userRoles
    }

    function setDefaultUserRole (user: Ref<IUser>, userRoles: Ref<IRole[]>): void {
        const guestRole = userRoles.value?.find(userRole => userRole.roleName === 'guest')
        const guestRoleId = guestRole ? guestRole.id : null

        user.value.roleId = user.value.roleId ?? guestRoleId
        if (user.value.billing != undefined) {
            user.value.billing.currency = user.value.billing?.currency ?? 'USD'
            user.value.billing.country = user.value.billing?.country ?? 'AF'
        }
    }

    return {
        getUserRoles, setDefaultUserRole
    }
}

function useForgotPassword (processApiResponseMessage: IProcessApiResponseMessage)
{
    async function sendPasswordResetRequest (user: IUser): Promise<void> {
        if (!user.email) return

        const apiResponse = await resetPasswordRequest(user.email, true)
        processApiResponseMessage(apiResponse)

        if ( !apiResponse.error ) {
            const eventBus = useEventBus<IAlert>('alert/userMessage')
            eventBus.emit({ type: 'success', message: 'Please, check your email for the link' })
        }
    }

    return {
        sendPasswordResetRequest
    }
}

function checkIfGeoDataHasError (countries: Ref<ICountry>, timezones: Ref<ITimeZone[]>, currencies: Ref<string[]>): boolean {
    const isGeoDataCountryHasError = Object.keys(JSON.parse(JSON.stringify(countries.value))).length === 0

    return (isGeoDataCountryHasError || timezones.value.length == 0 || currencies.value.length == 0)
}

export default defineComponent({

    components: {
        Modal,
        'vee-form': Form,
        Field,
        ErrorMessage
    },

    props: {
        userId: {
            type: Number,
            required: false,
            default: () => null
        }
    },

    emits: ['close', 'success'],

    async setup (props, { emit })
    {
        const userId = toRef(props, 'userId')
        const title = userId.value ? 'Edit User' : 'Add User'
        const formRef = ref()

        const { formMessage, processApiResponseMessage } = useProcessApiResponse()
        const _processApiResponseMessage = processApiResponseMessage(formMessage, formRef)

        const { user, userSchema, savingUser, saveUser, getUser } = useUser(_processApiResponseMessage)
        const { getUserRoles, setDefaultUserRole } = useUserRoles(_processApiResponseMessage)
        const { getCurrencies, getTimezones, getCountries } = useGeoDataGetters(_processApiResponseMessage)
        const { sendPasswordResetRequest } = useForgotPassword(_processApiResponseMessage)

        watch(() => user, () => {
            formMessage.value = { error: false, message: '' }
        }, { deep: true })

        // eslint-disable-next-line @typescript-eslint/no-unused-vars
        const [_, userRoles, countries, timezones, currencies] = await Promise.all([
            getUser(userId.value),
            getUserRoles(),
            getCountries(),
            getTimezones(),
            getCurrencies(),
        ])

        // set "guest" as default role
        setDefaultUserRole(user, userRoles as Ref<IRole[]>)

        const isGeoDataHasError = checkIfGeoDataHasError(countries as Ref<ICountry>, timezones as Ref<ITimeZone[]>, currencies as Ref<string[]>)

        async function modalConfirm (): Promise<void> {
            const isSuccessful = await saveUser(user)

            if (isSuccessful) {
                emit('success')
            }
        }

        return {
            emit, title,
            user, userSchema, savingUser, modalConfirm,
            userRoles, countries, timezones, currencies,
            formRef, formMessage,
            sendPasswordResetRequest, isGeoDataHasError,
        }
    }
})

</script>

<template>
    <modal
        modal-size="large"
        :title="title"
        :is-scrollable="true"
        confirm-button-text="Save user"
        :is-loading="savingUser"
        :is-disabled="isGeoDataHasError"
        @close="emit('close')"
        @confirm="modalConfirm"
    >
        <vee-form
            ref="formRef"
            v-loading="savingUser"
            :validation-schema="userSchema" as="div"
            class="form"
        >
            <header class="row rowTitle">
                <div class="col-md-12">
                    <h5>Personal Information</h5>
                </div>
            </header>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="firstName" class="mb-2">First Name</label>
                    <Field
                        id="firstName"
                        v-model="user.firstName"
                        class="form-control"
                        name="firstName"
                        placeholder="First Name"
                    />
                    <ErrorMessage class="text-danger" name="firstName" />
                </div>
                <div class="col-md-6 mb-3">
                    <label for="lastName" class="mb-2">Last Name</label>
                    <Field
                        id="lastName"
                        v-model="user.lastName"
                        class="form-control"
                        name="lastName"
                        placeholder="Last Name"
                    />
                    <ErrorMessage class="text-danger" name="lastName" />
                </div>
                <div class="col-md-6 mb-3">
                    <label for="phone" class="mb-2">Phone</label>
                    <Field
                        id="phone"
                        v-model="user.phone"
                        class="form-control"
                        name="phone"
                        placeholder="Phone"
                    />
                    <ErrorMessage class="text-danger" name="phone" />
                </div>
                <div class="col-md-6 mb-3">
                    <label for="timezone" class="mb-2">Timezone</label>
                    <Field
                        id="timezone"
                        v-model="user.timezone"
                        class="form-control"
                        name="timezone"
                        as="select"
                    >
                        <option :value="null" disabled selected>Select timezone</option>

                        <option v-for="(timezone, index) in timezones" :key="index" :value="timezone">
                            {{ timezone }}
                        </option>
                    </Field>
                </div>
            </div>

            <header class="row rowTitle mt-4">
                <div class="col-md-12">
                    <h5>Billing Information</h5>
                </div>
            </header>
            <div v-if="user.billing" class="row">
                <div class="col-md-4 mb-3">
                    <label for="billing.company" class="mb-2">Company Name</label>
                    <Field
                        id="billing.company"
                        v-model="user.billing.company"
                        class="form-control"
                        name="billing.company"
                        placeholder="Company Name"
                    />
                    <ErrorMessage class="text-danger" name="billing.company" />
                </div>
                <div class="col-md-4 mb-3">
                    <label for="billing.companyNumber" class="mb-2">Company Number</label>
                    <Field
                        id="billing.companyNumber"
                        v-model="user.billing.companyNumber"
                        class="form-control"
                        name="billing.companyNumber"
                        placeholder="Company Number"
                    />
                    <ErrorMessage class="text-danger" name="billing.companyNumber" />
                </div>
                <div class="col-md-4 mb-3">
                    <label for="billing.vat" class="mb-2">VAT Number</label>
                    <Field
                        id="billing.vat"
                        v-model="user.billing.vat"
                        class="form-control"
                        name="billing.vat"
                        placeholder="VAT Number"
                    />
                    <ErrorMessage class="text-danger" name="billing.vat" />
                </div>
                <div class="col-md-4 mb-3">
                    <label for="billing.currency" class="mb-2">Currency</label>
                    <Field
                        id="billing.currency"
                        v-model="user.billing.currency"
                        class="form-control"
                        name="billing.currency"
                        as="select"
                    >
                        <option :value="null" disabled selected>Select currency</option>

                        <option v-for="(currency, index) in currencies" :key="index" :value="currency">
                            {{ currency }}
                        </option>
                    </Field>
                    <ErrorMessage class="text-danger" name="billing.currency" />
                </div>
                <div class="col-md-4 mb-3">
                    <label for="billing.address1" class="mb-2">Address1</label>
                    <Field
                        id="billing.address1"
                        v-model="user.billing.address1"
                        class="form-control"
                        name="billing.address1"
                        placeholder="Address1"
                    />
                    <ErrorMessage class="text-danger" name="billing.address1" />
                </div>
                <div class="col-md-4 mb-3">
                    <label for="billing.address2" class="mb-2">Address2</label>
                    <Field
                        id="billing.address2"
                        v-model="user.billing.address2"
                        class="form-control"
                        name="billing.address2"
                        placeholder="Address2"
                    />
                    <ErrorMessage class="text-danger" name="billing.address2" />
                </div>
                <div class="col-md-4 mb-3">
                    <label for="billing.city" class="mb-2">City</label>
                    <Field
                        id="billing.city"
                        v-model="user.billing.city"
                        class="form-control"
                        name="billing.city"
                        placeholder="City"
                    />
                    <ErrorMessage class="text-danger" name="billing.city" />
                </div>
                <div class="col-md-4 mb-3">
                    <label for="billing.state" class="mb-2">State</label>
                    <Field
                        id="billing.state"
                        v-model="user.billing.state"
                        class="form-control"
                        name="billing.state"
                        placeholder="State"
                    />
                    <ErrorMessage class="text-danger" name="billing.state" />
                </div>
                <div class="col-md-4 mb-3">
                    <label for="billing.country" class="mb-2">Country</label>
                    <Field
                        id="billing.country"
                        v-model="user.billing.country"
                        class="form-control"
                        name="billing.country"
                        as="select"
                    >
                        <option :value="null" disabled selected>Select country</option>

                        <option v-for="(country, index) in countries" :key="index" :value="index">
                            {{ country }}
                        </option>
                    </Field>
                    <ErrorMessage class="text-danger" name="billing.country" />
                </div>
            </div>
            <div v-else class="row">
                <div class="col-12">
                    This user doesnt have billing
                </div>
            </div>

            <header class="row rowTitle mt-4">
                <div class="col-md-12">
                    <h5>Account Information</h5>
                </div>
            </header>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="email" class="mb-2">Email</label>
                    <Field
                        id="email"
                        v-model="user.email"
                        class="form-control"
                        name="email"
                        placeholder="Email"
                    />
                    <ErrorMessage class="text-danger" name="email" />
                </div>
                <div class="col-md-4 mb-3">
                    <label for="username" class="mb-2">Username</label>
                    <Field
                        id="username"
                        v-model="user.username"
                        class="form-control"
                        name="username"
                        placeholder="Username"
                    />
                    <ErrorMessage class="text-danger" name="username" />
                </div>
                <div class="col-md-4 mb-3">
                    <label for="roleId" class="mb-2">Role</label>
                    <Field
                        id="roleId"
                        v-model="user.roleId"
                        class="form-control"
                        name="roleId"
                        as="select"
                    >
                        <option :value="null" disabled selected>Select role</option>

                        <option v-for="(role, index) in userRoles" :key="index" :value="role.id">
                            {{ role.roleName }}
                        </option>
                    </Field>
                    <ErrorMessage class="text-danger" name="roleId" />
                </div>
            </div>

            <div v-if="user.id" class="row my-3">
                <div class="col-md-4 offset-md-8 text-end">
                    <button class="btn btn-primary w-100" type="button" @click="sendPasswordResetRequest(user)">Send Password Reset Request</button>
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
    </modal>
</template>

