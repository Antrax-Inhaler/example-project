<script lang="ts">
import { computed, defineAsyncComponent, defineComponent, onMounted, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { IAssocAny } from '#CommonJs/Types/Associative types'
import LogOutIcon from '#Icons/regular/right-from-bracket-solid.svg'
import AdminIcon from '#Icons/regular/screwdriver-wrench-solid.svg'
import UserIcon from '#Icons/regular/user.svg'
import LoginIcon from '#Icons/solid/log-in-outline.svg'
import PersonIcon from '#Icons/solid/person-outline.svg'
import { useEventBus } from '#IoC/Composables/useEventBus'
import { requestLogout } from '#IoC/Services/LoginService'
import { IShowLogin } from '#Modules/Graphics/Contracts/IShowLogin'
import { useUserStore } from '#Modules/Users/Store'

function useTopBar() {
    const selectedTab = ref<string | null>(null)
    const stayOnPage = ref<boolean>(false)
    const queryStrings = ref<IAssocAny>({})

    function selectTab(tab: string | null) {
        if (!tab) stayOnPage.value = false

        selectedTab.value = tab
    }


    return {
        selectTab, selectedTab, stayOnPage, queryStrings
    }
}


export default defineComponent({

    components: {
        'login-view': defineAsyncComponent(() => import('#Modules/Login/Views/Login.vue')),
    },

    setup() {
        const route = useRoute()
        const { selectTab, selectedTab, stayOnPage, queryStrings } = useTopBar()
        const userStore = useUserStore()
        const isSignedIn = computed(() => userStore.loggedIn && !!userStore.currentUser?.id)
        const isAdmin = computed(() => isSignedIn.value && userStore.currentUser?.isAdmin())

        const routes = ['login', 'register', 'verify-account', 'forgot-password', 'reset-password']

        // bound to hashchange
        useRouter().afterEach((target) => {
            const hash = target.hash.substring(1)

            if (routes.includes(hash)) {
                selectTab(hash)
            }
        })

        // Detect events if login is opened via other sources
        const eventBus = useEventBus<IShowLogin>('topbar/show-login')
        onMounted(() => {
            eventBus.on((data: IShowLogin) => {
                if (data && data.stayOnPage) stayOnPage.value = true

                if (data &&
                    data.queryString &&
                    typeof data.queryString == 'object') {
                    queryStrings.value = data.queryString
                }

                selectTab('login')
            })

            const rawHash = useRoute().hash
            if (rawHash) {
                const hashValue = rawHash.substring(1, rawHash.includes('?') ? rawHash.indexOf('?') : rawHash.length)

                if (routes.includes(hashValue)) {
                    selectTab(hashValue)
                }
            }
        })

        async function logout() {
            await requestLogout()

            userStore.$patch({ currentUser: undefined, loggedIn: false })

            const timer = setTimeout(() => {
                clearTimeout(timer)

                if (route.fullPath.startsWith('/admin') || route.fullPath.startsWith('/my-profile')) {
                    //@ts-ignore
                    window.location.href = '/'
                } else {
                    window.location.reload()
                }

            }, 500)
        }

        return { selectedTab, selectTab, PersonIcon, LoginIcon, UserIcon, LogOutIcon, isSignedIn, stayOnPage, queryStrings, isAdmin, logout, AdminIcon }
    },
})
</script>

<template>
  <div class="position-relative account-menu">
    <div v-if="!isSignedIn">
      <el-button size="large" @click="selectTab('login')" type="primary">Sign In</el-button>
    </div>
    <div v-else>
      <client-only>
        <el-dropdown>
                <span class="el-dropdown-link">

                  {{ isSignedIn && isAdmin ? 'Admin' : 'My Account' }}
                  <el-icon class="el-icon--right">
                    <!-- <ArrowDown /> -->
                  </el-icon>
                </span>
          <template #dropdown>
            <el-dropdown-menu>
              <el-dropdown-item v-if="isSignedIn && isAdmin">
                <a href="/admin">
                  Dashboard
                </a>
              </el-dropdown-item>
              <el-dropdown-item>
                <a href="/my-profile">
                  Profile
                </a>
              </el-dropdown-item>
              <el-dropdown-item @click="logout">Logout</el-dropdown-item>
            </el-dropdown-menu>
          </template>
        </el-dropdown>
      </client-only>
    </div>
  </div>

  <login-view v-if="selectedTab" :current-tab="selectedTab" :stay-on-page="stayOnPage" :queries="queryStrings"
              @close="selectTab(null)"/>
</template>


<style lang="scss">
    .account-menu {
        .el-dropdown-link {
            font-size: 18px !important;
            color: #fff !important;
        }
    }
</style>
