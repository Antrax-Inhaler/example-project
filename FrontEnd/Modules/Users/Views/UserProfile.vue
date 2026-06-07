<script lang="ts">
import PencilIcon from '#Icons/regular/pencil.svg'
import Title from '#Modules/Dashboard/Layout/Title/Title.vue'
import { IUser } from '#Modules/Users/Contracts/Models/IUser'
import { useUserStore } from '#Modules/Users/Store'
import { ClientOnly } from '#Modules/CommonVue/Utils/ClientOnly'
import { useProcessApiResponse } from '#CommonJs/Communication/Composables/UseProcessApiResponse'
import { useGeoDataGetters } from '#Modules/Geo/Composables/UseGeoDataGetters'
import { defineAsyncComponent, defineComponent, ref, onMounted } from 'vue'
import { ElMessage } from 'element-plus'

// EU codes — used for display-only CT mismatch badge on the profile view
const EU_COUNTRIES = new Set([
    'AT','BE','BG','HR','CY','CZ','DE','DK','EE',
    'ES','FI','FR','HU','IE','IT','LT','LU','LV',
    'MT','NL','PL','PT','RO','SE','SI','SK','GR',
])

export default defineComponent({
    components: {
        'ywg-title': Title,
        'user-edit-modal': defineAsyncComponent(() => import('../components/Modals/UserEditModal.vue')),
        'user-invoices': defineAsyncComponent(() => import('../components/UserInvoices.vue')),
        ClientOnly
    },

    setup() {
        const userStore = useUserStore()
        const user = ref<IUser | null>(null)
        const loading = ref(true)
        const error = ref<string | null>(null)
        const userEditModalShowed = ref(false)
        const currentTab = ref('MyInfo')

        // ── Geo data via existing composable ──────────────────────────────────
        const { formMessage, processApiResponseMessage } = useProcessApiResponse()
        const _processMsg = processApiResponseMessage(formMessage)
        const { getCountries, getCurrencies } = useGeoDataGetters(_processMsg)

        const countries   = ref<Record<string, string>>({})
        const currencies  = ref<string[]>([])
        const geoError    = ref(false)   // soft flag — never blocks the page

        async function loadGeoData() {
            try {
                const [c, cur] = await Promise.all([getCountries(), getCurrencies()])
                // getCountries() returns Ref<ICountry> where ICountry is Record<string,string>
                countries.value  = c.value   && typeof c.value === 'object'   ? c.value   : {}
                currencies.value = Array.isArray(cur.value) ? cur.value : []
            } catch (err) {
                // Geo failure is non-fatal — page still loads, labels degrade gracefully
                geoError.value = true
                console.error('[UserProfile] Failed to load geo data:', err)
            }
        }

        // Safe country label — never throws, falls back to the raw code
        function getCountryByCode(code: string): string {
            if (!code) return '-'
            try {
                return countries.value[code] || code
            } catch {
                return code
            }
        }

        // Safe currency label with symbol
        function getCurrencyLabel(code: string): string {
            if (!code) return '-'
            try {
                if (code === 'EUR') return 'Euro (€)'
                if (code === 'USD') return 'US Dollar ($)'
                // Unknown currency — just return the code, never crash
                return code
            } catch {
                return code
            }
        }

        // Show a soft warning badge if billing has an EU country + non-EUR currency.
        // Returns null for unknown/missing codes — never throws.
        function billingMismatchWarning(billing: any): string | null {
            try {
                if (!billing?.country || !billing?.currency) return null
                if (!EU_COUNTRIES.has(billing.country.toUpperCase())) return null
                if (billing.currency === 'EUR') return null
                const name = getCountryByCode(billing.country)
                return `${name} is an EU country but currency is set to ${billing.currency}. Check billing settings.`
            } catch {
                return null
            }
        }

        function getCsrfToken(): string {
            try {
                const cookies = document.cookie.split(';')
                for (const cookie of cookies) {
                    const [name, value] = cookie.trim().split('=')
                    if (name === 'XSRF-TOKEN') return decodeURIComponent(value)
                }
            } catch { /* ignore */ }
            return ''
        }

        async function loadUser() {
            loading.value = true
            error.value = null

            try {
                const response = await fetch('/api/user/profile', {
                    method: 'GET',
                    headers: {
                        'Accept':           'application/json',
                        'Content-Type':     'application/json',
                        'X-XSRF-TOKEN':     getCsrfToken(),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'include'
                })

                if (!response.ok) {
                    const text = await response.text()
                    let msg = `Server error ${response.status}`
                    try { msg = JSON.parse(text).message || msg } catch { msg = text || msg }
                    throw new Error(msg)
                }

                const result = await response.json()

                if (!result.error && result.data) {
                    // Spread into a new object so Vue always detects the change
                    user.value = null
                    user.value = { ...result.data }
                } else {
                    throw new Error(result.message || 'Failed to load user data')
                }
            } catch (err: any) {
                error.value = err.message || 'Failed to load user data'
                console.error('[UserProfile] Error loading user:', err)
                ElMessage.error({
                    message: 'Unable to load profile. Please refresh the page or contact support.',
                    duration: 5000
                })
            } finally {
                loading.value = false
            }
        }

        async function handleUserUpdated(updatedData?: any) {
            try {
                if (updatedData && typeof updatedData === 'object' && !updatedData.error) {
                    user.value = null
                    user.value = { ...updatedData }
                } else {
                    await loadUser()
                }
            } catch (err) {
                // If the update handler itself throws, still close modal gracefully
                console.error('[UserProfile] handleUserUpdated error:', err)
                await loadUser()
            } finally {
                userEditModalShowed.value = false
                ElMessage.success('Profile updated successfully')
            }
        }

        function showEditModal() { userEditModalShowed.value = true }
        function closeEditModal() { userEditModalShowed.value = false }

        onMounted(async () => {
            // Load user and geo data in parallel — geo failure won't block the profile
            await Promise.allSettled([loadUser(), loadGeoData()])

            try {
                const tabParam = new URLSearchParams(window.location.search).get('tab')
                if (tabParam) currentTab.value = tabParam
            } catch { /* ignore URL parse errors */ }
        })

        return {
            user, loading, error, geoError,
            breadcrumbs: ['My Account'],
            countries, currencies,
            userEditModalShowed, currentTab,
            getCountryByCode, getCurrencyLabel, billingMismatchWarning,
            handleUserUpdated, showEditModal, closeEditModal, loadUser,
            PencilIcon
        }
    }
})
</script>

<template>
    <ClientOnly>
        <div class="profile-container">

            <!-- Loading -->
            <div v-if="loading" class="profile-loading">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="loading-text">Loading your profile...</p>
            </div>

            <!-- Error -->
            <div v-else-if="error" class="profile-error">
                <div class="error-icon">⚠️</div>
                <strong>Error Loading Profile</strong>
                <p>{{ error }}</p>
                <el-button type="primary" size="small" @click="loadUser" class="retry-button">
                    Retry
                </el-button>
            </div>

            <!-- No user -->
            <div v-else-if="!user" class="profile-warning">
                <div class="warning-icon">📋</div>
                <strong>No User Data Found</strong>
                <p>Please make sure you are logged in.</p>
                <el-button type="primary" size="small" @click="loadUser">Refresh</el-button>
            </div>

            <!-- Profile -->
            <div v-else class="profile-content">
                <ywg-title :bread-cumbs="breadcrumbs" page-title="My Account" />

                <!-- Soft geo warning — non-blocking, dismissed easily -->
                <el-alert
                    v-if="geoError"
                    title="Country and currency list could not be loaded. Labels may show codes instead of names."
                    type="warning"
                    show-icon
                    closable
                    style="margin: 0 24px 16px"
                />

                <el-tabs v-model="currentTab" class="profile-tabs">

                    <!-- ── My Info ── -->
                    <el-tab-pane label="My Info" name="MyInfo">

                        <!-- Personal -->
                        <div class="info-section">
                            <div class="section-header">
                                <h3 class="section-title">Personal Information</h3>
                                <el-button type="primary" size="small" @click="showEditModal" class="edit-button">
                                    <FAIcon :icon="PencilIcon" class="me-1" />
                                    Edit Profile
                                </el-button>
                            </div>
                            <div class="info-grid">
                                <div class="info-card">
                                    <div class="info-label">First Name</div>
                                    <div class="info-value">{{ user.firstName || '-' }}</div>
                                </div>
                                <div class="info-card">
                                    <div class="info-label">Last Name</div>
                                    <div class="info-value">{{ user.lastName || '-' }}</div>
                                </div>
                                <div class="info-card">
                                    <div class="info-label">Phone</div>
                                    <div class="info-value">{{ user.phone || '-' }}</div>
                                </div>
                            </div>
                        </div>

                        <!-- Billing -->
                        <div v-if="user.billing" class="info-section">
                            <h3 class="section-title">Billing Information</h3>

                            <!-- CT mismatch badge — display only, non-blocking -->
                            <el-alert
                                v-if="billingMismatchWarning(user.billing)"
                                :title="billingMismatchWarning(user.billing)"
                                type="warning"
                                show-icon
                                closable
                                style="margin-bottom: 16px"
                            />

                            <div class="info-grid">
                                <div class="info-card">
                                    <div class="info-label">Company</div>
                                    <div class="info-value">{{ user.billing.company || '-' }}</div>
                                </div>
                                <div class="info-card">
                                    <div class="info-label">Company Number</div>
                                    <div class="info-value">{{ user.billing.companyNumber || '-' }}</div>
                                </div>
                                <div class="info-card">
                                    <div class="info-label">VAT Number</div>
                                    <div class="info-value">{{ user.billing.vat || '-' }}</div>
                                </div>
                                <div class="info-card">
                                    <div class="info-label">Currency</div>
                                    <div class="info-value">
                                        <span class="currency-badge">{{ getCurrencyLabel(user.billing.currency) || '-' }}</span>
                                    </div>
                                </div>
                                <div class="info-card">
                                    <div class="info-label">Address Line 1</div>
                                    <div class="info-value">{{ user.billing.address1 || '-' }}</div>
                                </div>
                                <div class="info-card">
                                    <div class="info-label">Address Line 2</div>
                                    <div class="info-value">{{ user.billing.address2 || '-' }}</div>
                                </div>
                                <div class="info-card">
                                    <div class="info-label">City</div>
                                    <div class="info-value">{{ user.billing.city || '-' }}</div>
                                </div>
                                <div class="info-card">
                                    <div class="info-label">State/Province</div>
                                    <div class="info-value">{{ user.billing.state || '-' }}</div>
                                </div>
                                <div class="info-card">
                                    <div class="info-label">Country</div>
                                    <div class="info-value">
                                        <span class="country-badge">{{ getCountryByCode(user.billing.country) || '-' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Account -->
                        <div class="info-section">
                            <h3 class="section-title">Account Information</h3>
                            <div class="info-grid">
                                <div class="info-card">
                                    <div class="info-label">Email</div>
                                    <div class="info-value">{{ user.email || '-' }}</div>
                                </div>
                                <div class="info-card">
                                    <div class="info-label">Username</div>
                                    <div class="info-value">{{ user.username || '-' }}</div>
                                </div>
                                <div class="info-card">
                                    <div class="info-label">Role</div>
                                    <div class="info-value">{{ user.roleName || 'User' }}</div>
                                </div>
                            </div>
                        </div>

                    </el-tab-pane>

                    <!-- ── Payments ── -->
                    <el-tab-pane label="Payments" name="Payments">
                        <user-invoices :user-id="user.id" />
                    </el-tab-pane>

                </el-tabs>

                <!-- Edit Modal -->
                <user-edit-modal
                    v-if="userEditModalShowed"
                    :show-user-edit="userEditModalShowed"
                    :user-data="user"
                    :user-id="user.id"
                    @closed="closeEditModal"
                    @user-updated="handleUserUpdated"
                />
            </div>
        </div>
    </ClientOnly>
</template>

<style scoped>
.profile-container {
    max-width: 1400px;
    margin: 0 auto;
    padding: 24px;
}

.profile-loading,
.profile-error,
.profile-warning {
    text-align: center;
    padding: 48px 24px;
    background: #fff;
    border-radius: 12px;
    margin: 0 auto;
    max-width: 600px;
}

.profile-loading {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

.loading-text { margin-top: 16px; color: #6c757d; }

.profile-error {
    background: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.profile-error .error-icon,
.profile-warning .warning-icon { font-size: 48px; margin-bottom: 16px; }

.profile-error p,
.profile-warning p { margin: 12px 0 20px 0; color: inherit; }

.profile-warning {
    background: #fff3cd;
    color: #856404;
    border: 1px solid #ffeeba;
}

.retry-button { margin-top: 8px; }

.profile-content {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    overflow: hidden;
}

.profile-tabs { padding: 0 24px 24px 24px; }

.info-section { margin-bottom: 40px; }
.info-section:last-child { margin-bottom: 0; }

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
    flex-wrap: wrap;
    gap: 16px;
}

.section-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: #2c3e50;
    margin: 0;
    padding-bottom: 8px;
    border-bottom: 2px solid #e9ecef;
    display: inline-block;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 20px;
}

.info-card {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 16px;
    transition: all 0.2s ease;
    border: 1px solid #e9ecef;
}

.info-card:hover {
    background: #fff;
    border-color: #dee2e6;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.info-label {
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 600;
    color: #6c757d;
    margin-bottom: 8px;
}

.info-value {
    font-size: 1rem;
    font-weight: 500;
    color: #2c3e50;
    word-break: break-word;
}

.currency-badge,
.country-badge {
    display: inline-block;
    padding: 4px 12px;
    background: #e9ecef;
    border-radius: 20px;
    font-size: 0.875rem;
    font-weight: 500;
}

.edit-button { white-space: nowrap; }

@media (max-width: 768px) {
    .profile-container { padding: 16px; }
    .profile-tabs { padding: 0 16px 16px 16px; }
    .info-grid { grid-template-columns: 1fr; gap: 16px; }
    .section-header { flex-direction: column; align-items: flex-start; }
    .section-title { width: 100%; }
}

:deep(.el-tabs__header) {
    margin: 0 0 24px 0;
    background: #fff;
    padding: 0 24px;
}
:deep(.el-tabs__nav-wrap::after) { background-color: #e9ecef; }
:deep(.el-tabs__item) { font-weight: 500; color: #6c757d; }
:deep(.el-tabs__item.is-active) { color: #007bff; }
:deep(.el-tabs__active-bar) { background-color: #007bff; }
:deep(.el-button--primary) { background-color: #007bff; border-color: #007bff; }
:deep(.el-button--primary:hover) { background-color: #0056b3; border-color: #0056b3; }
</style>