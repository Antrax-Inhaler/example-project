import { createHead } from '@unhead/vue'
// Icons
import { OhVueIcon } from 'oh-vue-icons'
import { createPinia, Pinia } from 'pinia'
import { createSSRApp } from 'vue'
import { VueReCaptcha } from 'vue-recaptcha-v3'
import { createRouter, createWebHistory, RouteRecordRaw } from 'vue-router'
import { provideContext } from '#/App/Utils/Context'
import { IAssocAny } from '#CommonJs/Types/Associative types'
import FAIcon from '#Modules/CommonVue/Images/FAIcon.vue'
import StaticImage from '#Modules/CommonVue/Images/StaticImage.vue'
import { ClientOnly } from '#Modules/CommonVue/Utils/ClientOnly'
import { initUserState } from '../IoC/Services/UsersService'
import routes from '../Routes/Routes'
import App from './App.vue'
import { deserializeState } from './Utils/Serialization'

// run this on client, immediately
(async () => {
    const appInstance = createSSRApp(App)
    const routerOptions = {}

    // @ts-ignore
    const initialState = deserializeState(window.__INITIAL_STATE__)

    const router = createRouter({
        ...routerOptions,
        history: createWebHistory(),
        routes: routes as RouteRecordRaw[],
    })

    router.beforeEach(async (to, from, next) => {
        if (to.path.includes('/admin')) {
            const permissions = initialState.pinia?.userStore?.user?.permissions || []
            if (!permissions.includes('Admin/dashboard') && !permissions.includes('root')) {
                next('/unauthorized')

                return
            }
        }
        else if (to.path.includes('/my-profile')) {
            if (!initialState.pinia?.userStore?.loggedIn) {
                next('/unauthorized')

                return
            }
        }

        next()
    })

    const pinia = createPinia()
    await getInitialState(pinia, initialState)

    provideContext(appInstance, { isClient: true, initialState })

    const head = createHead()
    appInstance.use(head)

    appInstance.use(router)
    await router.isReady()

    appInstance.use(pinia)

    // Google reCAPTCHA V3
    // TODO: can this be loaded locally where needed?
    appInstance.use(VueReCaptcha, {
        siteKey: import.meta.env.VITE_GA_CAPTCHA_PUBLIC_KEY,
        loaderOptions: {
            autoHideBadge: true
        }
    })

    // Global components
    appInstance.component('VIcon', OhVueIcon)
    appInstance.component('ClientOnly', ClientOnly)
    appInstance.component('FAIcon', FAIcon)
    appInstance.component('SImg', StaticImage)

    appInstance.mount('#app', true)
})()

/*
Initial state received from JS variable provided by SSR
 */
async function getInitialState (pinia: Pinia, initialState: IAssocAny): Promise<void>
{
    initUserState(pinia, initialState.pinia.userStore)
}
