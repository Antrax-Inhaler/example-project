<template>
    <el-dialog
        title="Edit Profile"
        v-model="dialogVisible"
        width="600px"
        :close-on-click-modal="false"
        @close="handleClose"
    >
        <el-form :model="form" label-width="130px">

            <h5 class="section-title">Personal</h5>
            <el-form-item label="First Name">
                <el-input v-model="form.firstName" placeholder="First name" />
            </el-form-item>
            <el-form-item label="Last Name">
                <el-input v-model="form.lastName" placeholder="Last name" />
            </el-form-item>
            <el-form-item label="Phone">
                <el-input v-model="form.phone" placeholder="Phone" maxlength="15" />
            </el-form-item>

            <h5 class="section-title mt-3">Account</h5>
            <el-form-item label="Email">
                <el-input v-model="form.email" type="email" placeholder="Email" />
            </el-form-item>
            <el-form-item label="Username">
                <el-input
                    v-model="form.username"
                    placeholder="lowercase letters, numbers, - _"
                    @input="form.username = form.username.toLowerCase().replace(/[^a-z0-9_-]/g, '')"
                />
            </el-form-item>

            <h5 class="section-title mt-3">Billing</h5>

            <el-form-item label="Currency *">
                <el-select
                    v-model="form.billing.currency"
                    placeholder="Select currency"
                    style="width:100%"
                    :loading="loadingCurrencies"
                >
                    <el-option v-for="c in currencies" :key="c" :label="c" :value="c" />
                </el-select>
            </el-form-item>

            <el-form-item label="Country *">
                <el-select
                    v-model="form.billing.country"
                    placeholder="Select country"
                    filterable
                    style="width:100%"
                    :loading="loadingCountries"
                >
                    <el-option
                        v-for="(name, code) in countries"
                        :key="code"
                        :label="`${name} (${code})`"
                        :value="code"
                    />
                </el-select>
            </el-form-item>

            <!-- CT mismatch warning — EU country + non-EUR currency -->
            <el-form-item v-if="mismatch" label=" ">
                <el-alert :title="mismatch" type="warning" show-icon :closable="false" />
            </el-form-item>

            <el-form-item label="Company">
                <el-input v-model="form.billing.company" placeholder="Company name" maxlength="128" />
            </el-form-item>
            <el-form-item label="Company No.">
                <el-input v-model="form.billing.companyNumber" placeholder="Company number" maxlength="20" />
            </el-form-item>
            <el-form-item label="VAT">
                <el-input v-model="form.billing.vat" placeholder="VAT number" maxlength="20" />
            </el-form-item>
            <el-form-item label="Address 1">
                <el-input v-model="form.billing.address1" placeholder="Address line 1" maxlength="200" />
            </el-form-item>
            <el-form-item label="Address 2">
                <el-input v-model="form.billing.address2" placeholder="Address line 2" maxlength="200" />
            </el-form-item>
            <el-form-item label="City">
                <el-input v-model="form.billing.city" placeholder="City" maxlength="120" />
            </el-form-item>
            <el-form-item label="State">
                <el-input v-model="form.billing.state" placeholder="State / Province" maxlength="120" />
            </el-form-item>

        </el-form>

        <template #footer>
            <el-button @click="handleClose">Cancel</el-button>
            <el-button type="primary" :loading="saving" @click="save">Save</el-button>
        </template>
    </el-dialog>
</template>

<script lang="ts">
import { defineComponent, ref, computed, watch, onMounted } from 'vue'
import { ElMessage } from 'element-plus'
import { useProcessApiResponse } from '#CommonJs/Communication/Composables/UseProcessApiResponse'
import { useGeoDataGetters } from '#Modules/Geo/Composables/UseGeoDataGetters'

// EU country codes — mirrors GeoFunctions::isEUcountry() on the backend.
// Unknown codes return false (no error), same as the updated PHP.
const EU_COUNTRIES = new Set([
    'AT', 'BE', 'BG', 'HR', 'CY', 'CZ', 'DE', 'DK', 'EE',
    'ES', 'FI', 'FR', 'HU', 'IE', 'IT', 'LT', 'LU', 'LV',
    'MT', 'NL', 'PL', 'PT', 'RO', 'SE', 'SI', 'SK', 'GR',
])

export default defineComponent({
    name: 'UserEditModal',

    props: {
        showUserEdit: Boolean,
        userData:     Object,
        userId:       Number
    },

    emits: ['closed', 'user-updated'],

    setup(props, { emit }) {
        const saving           = ref(false)
        const dialogVisible    = ref(false)
        const loadingCountries = ref(false)
        const loadingCurrencies = ref(false)

        // Re-use the existing project composable + response handler
        const { formMessage, processApiResponseMessage } = useProcessApiResponse()
        const _processApiResponseMessage = processApiResponseMessage(formMessage)
        const { getCountries, getCurrencies } = useGeoDataGetters(_processApiResponseMessage)

        const countries  = ref<Record<string, string>>({})
        const currencies = ref<string[]>([])

        const form = ref({
            id:        null as number | null,
            roleId:    null as number | null,
            firstName: '',
            lastName:  '',
            email:     '',
            username:  '',
            phone:     '',
            billing: {
                id:            null as number | null,
                userId:        null as number | null,
                currency:      '',
                country:       '',
                company:       '',
                companyNumber: '',
                vat:           '',
                address1:      '',
                address2:      '',
                city:          '',
                state:         ''
            }
        })

        // CT mismatch: EU country paired with non-EUR currency
        const mismatch = computed((): string | null => {
            const country  = form.value.billing.country
            const currency = form.value.billing.currency
            if (!country || !currency) return null
            // Unknown country code → not EU → no warning (mirrors updated isEUcountry())
            if (!EU_COUNTRIES.has(country.toUpperCase())) return null
            if (currency === 'EUR') return null
            const name = countries.value[country] || country
            return `${name} (${country}) is an EU country — EUR is the standard currency. Using ${currency} may cause tax/invoice issues.`
        })

        onMounted(async () => {
            loadingCountries.value  = true
            loadingCurrencies.value = true
            try {
                const [c, cur] = await Promise.all([getCountries(), getCurrencies()])
                countries.value  = c.value  ?? {}
                currencies.value = cur.value ?? []
            } finally {
                loadingCountries.value  = false
                loadingCurrencies.value = false
            }
        })

        watch(() => props.showUserEdit, (isOpen) => {
            dialogVisible.value = !!isOpen
            if (isOpen && props.userData) {
                const u = props.userData as any
                const b = u.billing || {}
                form.value = {
                    id:        u.id        ?? null,
                    roleId:    u.roleId    ?? null,
                    firstName: u.firstName || '',
                    lastName:  u.lastName  || '',
                    email:     u.email     || '',
                    username:  u.username  || '',
                    phone:     u.phone     || '',
                    billing: {
                        id:            b.id            ?? null,
                        userId:        u.id            ?? null,
                        currency:      b.currency      || '',
                        country:       b.country       || '',
                        company:       b.company       || '',
                        companyNumber: b.companyNumber || '',
                        vat:           b.vat           || '',
                        address1:      b.address1      || '',
                        address2:      b.address2      || '',
                        city:          b.city          || '',
                        state:         b.state         || ''
                    }
                }
            }
        }, { immediate: true })

        function getCsrfToken(): string {
            const cookies = document.cookie.split(';')
            for (const cookie of cookies) {
                const [name, value] = cookie.trim().split('=')
                if (name === 'XSRF-TOKEN') return decodeURIComponent(value)
            }
            return ''
        }

        function handleClose() {
            dialogVisible.value = false
            emit('closed')
        }

        async function save() {
            if (!form.value.firstName?.trim()) {
                ElMessage.warning('First name is required'); return
            }
            if (!form.value.email?.trim()) {
                ElMessage.warning('Email is required'); return
            }
            if (!form.value.billing.currency) {
                ElMessage.warning('Currency is required'); return
            }
            if (!form.value.billing.country) {
                ElMessage.warning('Country is required'); return
            }
            if (mismatch.value) {
                ElMessage.error('Please resolve the currency/country mismatch before saving.')
                return
            }

            saving.value = true
            try {
                const payload = {
                    id:        form.value.id,
                    roleId:    form.value.roleId,
                    firstName: form.value.firstName.trim(),
                    lastName:  form.value.lastName?.trim()  || null,
                    email:     form.value.email.trim(),
                    username:  form.value.username?.trim().toLowerCase() || null,
                    phone:     form.value.phone?.trim() || null,
                    billing: {
                        id:            form.value.billing.id,
                        userId:        form.value.billing.userId,
                        currency:      form.value.billing.currency,
                        country:       form.value.billing.country,
                        company:       form.value.billing.company?.trim()       || null,
                        companyNumber: form.value.billing.companyNumber?.trim() || null,
                        vat:           form.value.billing.vat?.trim()           || null,
                        address1:      form.value.billing.address1?.trim()      || null,
                        address2:      form.value.billing.address2?.trim()      || null,
                        city:          form.value.billing.city?.trim()          || null,
                        state:         form.value.billing.state?.trim()         || null
                    }
                }

                const response = await fetch('/api/user/profile', {
                    method: 'PATCH',
                    headers: {
                        'Content-Type':     'application/json',
                        'Accept':           'application/json',
                        'X-XSRF-TOKEN':     getCsrfToken(),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'include',
                    body: JSON.stringify(payload)
                })

                if (!response.ok) {
                    const text = await response.text()
                    throw new Error(`Server error ${response.status}: ${text}`)
                }

                const result = await response.json()

                if (!result.error) {
                    emit('user-updated', result.data)
                    handleClose()
                } else {
                    ElMessage.error(result.message || 'Update failed')
                }
            } catch (err: any) {
                console.error('Update error:', err)
                ElMessage.error(err.message || 'Update failed. Please try again.')
            } finally {
                saving.value = false
            }
        }

        return {
            form, saving, dialogVisible, mismatch,
            countries, currencies, loadingCountries, loadingCurrencies,
            save, handleClose
        }
    }
})
</script>

<style scoped>
.section-title {
    font-size: 0.82rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #6c757d;
    border-bottom: 1px solid #e9ecef;
    padding-bottom: 6px;
    margin-bottom: 12px;
}
</style>