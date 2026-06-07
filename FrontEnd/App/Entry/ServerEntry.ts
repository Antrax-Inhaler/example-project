import { renderSSRHead } from '@unhead/ssr'
import { createHead } from '@unhead/vue'
import { ID_INJECTION_KEY, ZINDEX_INJECTION_KEY } from 'element-plus'
import { Request } from 'express-serve-static-core'
import { createPinia, Pinia } from 'pinia'
import { createSSRApp } from 'vue'
import { renderToString } from 'vue/server-renderer'
import { createMemoryHistory, createRouter, RouteRecordRaw } from 'vue-router'
import { API_INITIAL_STATE } from '#/App/Brokers/ApiEndPoints'
import { IAppState } from '#/App/Contracts/IAppState'
import { provideContext } from '#/App/Utils/Context'
import { requestMeta } from '#CommonJs/Communication/ApiCommunicator'
import { getApiData } from '#CommonJs/Communication/Brokers/ApiBroker'
import { getCookie } from '#CommonJs/Communication/Utils/Cookies/GetCookies'
import { IAssocAny, IAssocString } from '#CommonJs/Types/Associative types'
import FAIcon from '#Modules/CommonVue/Images/FAIcon.vue'
import StaticImage from '#Modules/CommonVue/Images/StaticImage.vue'
import { ClientOnly } from '#Modules/CommonVue/Utils/ClientOnly'
import { initUserState } from '#Modules/Users/Services/UsersService'
import routes from '../Routes/Routes'
import App from './App.vue'
import { serializeState } from './Utils/Serialization'


export async function render (request: Request, serverEnv: IAssocAny)
{
    const routerOptions = {}
    requestMeta.headers = request.headers
    requestMeta.xsrfToken = request?.headers?.['X-XSRF-TOKEN'] || getCookie(request.headers?.cookie || '', 'XSRF-TOKEN')
    requestMeta.host = serverEnv.host

    const appInstance = createSSRApp(App)

    appInstance.provide(ZINDEX_INJECTION_KEY, { current: 0 })
    appInstance.provide(ID_INJECTION_KEY, { prefix: 100, current: 0 })

    const pinia = createPinia()
    const initialState = {}
    const { headers } = await getInitialState(pinia, initialState) // http headers, especially x-xsrf-token and other security stuff

    provideContext(appInstance, { isClient: false, initialState })

    const head = createHead()
    appInstance.use(head)

    const router = createRouter({ ...routerOptions, history: createMemoryHistory(), routes: routes as RouteRecordRaw[] })
    appInstance.use(router)
    await router.push(request.baseUrl)
    await router.isReady()

    appInstance.use(pinia) // somehow pinia won't show up on vue devtools if it's used at the top.

    // Global components
    appInstance.component('ClientOnly', ClientOnly)
    appInstance.component('FAIcon', FAIcon)
    appInstance.component('SImg', StaticImage)

    // passing Entry context object which will be available via useSSRContext()
    // @vitejs/plugin-vue injects code into a component's setup() that registers
    // itself on ctx.modules. After the render, ctx.modules would contain all the
    // components that have been instantiated during this render call.
    const ctx = {}
    const renderedHead = await renderSSRHead(head)
    const html = await renderToString(appInstance, ctx)

    return {
        html,
        headers,
        head: renderedHead,
        initialState: serializeState(initialState)
    }
}

async function getInitialState (pinia: Pinia, initialState: IAssocAny): Promise<{ headers: IAssocString }>
{
    try {
        initialState.__asyncData = {} // used for asyncData

        const apiResponse = await getApiData<IAppState>(API_INITIAL_STATE)
        const apiData = apiResponse.getData({ loggedIn: false })
        const headers = apiResponse.responseHeaders || {}

        initialState.pinia = {
            userStore: {
                user: apiData.user,
                loggedIn: apiData.loggedIn,
            }
        }

        initUserState(pinia, initialState.pinia.userStore)

        return {
            headers
        }
    }
    catch (e) {
        console.error(e)
        initUserState(pinia, {})

        return {
            headers: {}
        }
    }
}

function renderTeleports (teleports) {
    if (!teleports) return ''

    return Object.entries(teleports).reduce((all, [key, value]) => {
        if (key.startsWith('#el-popper-container-')) {
            return `${all}<div id="${key.slice(1)}">${value}</div>`
        }

        return all
    }, teleports.body || '')
}
