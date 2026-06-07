<script lang="ts">
import { ElLoading } from 'element-plus'
import { ErrorMessage, Field, Form } from 'vee-validate'
import { defineComponent, PropType, reactive, Ref, ref, toRef } from 'vue'
import { RouteLocationNormalizedLoaded, useRoute } from 'vue-router'
import { object, string } from 'yup'
import { IFormMessage } from '#CommonJs/Contracts/IFormMessage'
import { IAssocAny } from '#CommonJs/Types/Associative types'
import { isDevelopment } from '#CommonJs/Utils/EnvUtils'
import LockIcon from '#Icons/solid/lock-closed-outline.svg'
import MailIcon from '#Icons/solid/mail-outline.svg'
import { requestCsrfCookie, requestLogin } from '#IoC/Services/LoginService'
import { useReloadPageAfterTimeout } from '#Modules/Login/Composables/UseReloadPageAfterTimeout'
import { useLoginStore } from '#Modules/Login/Store'

interface ILoginData {
    loggedIn: boolean,
    remember?: boolean,
    adminDashboard?: boolean
}


function useLoginForm (emit, route: RouteLocationNormalizedLoaded, stayOnPage: Ref<boolean>, queries: Ref<IAssocAny>)
{
    const { reloadPageAfterTimeout } = useReloadPageAfterTimeout()


    const loginFormsEl = ref<HTMLElement | null>()
    const formMessage = ref<IFormMessage>({ error: false, message: '' })

    const loginSchema = object({
        email: string().email(),
        password: string().min(3) // 3 here is fine, this is login, not a new password entering
    })

    const login = reactive(isDevelopment ? {
        email: 'info@cyberma.net',
        password: '123456',
        remember: false,
    } : {
        email: '',
        password: '',
        remember: false,
    })

    // onMounted(() => {
    //     if(route.query.loginWith) {
    //         const loginWith = route.query.loginWith
    //
    //         if(loginWith === 'facebook') loginWithFacebookCallback()
    //         else if (loginWith === 'google') loginWithGoogleCallback()
    //     }
    // })

    async function onSubmit ()
    {
        const loading = ElLoading.service({
            target: loginFormsEl.value ?? ''
        })

        try {
            await requestCsrfCookie()
            const loginResponse = await requestLogin(login.email, login.password, login.remember)

            // password and email are correct, get user and check if the email is verified
            if (loginResponse.data?.user?.verified === 0) {
                const loginStore = useLoginStore()
                loginStore.setRegisterEmail(loginResponse.data?.user?.email ?? '')

                emit('open-other-tab', { tab: 'verify-account' })
                loading.close()

                return
            }

            if (loginResponse.error) {
                formMessage.value.error = true
                formMessage.value.message = loginResponse.error.getMessage()

                const loginData: ILoginData = {
                    loggedIn: false,
                    remember: false,
                }

                storeLoginInfoToLocalStorage(loginData)
                loading.close()

                return
            }

            const loginApiData = loginResponse.data
            if (!loginApiData) return

            formMessage.value.error = false
            formMessage.value.message = loginResponse.message ?? ''

            const loginData: ILoginData = {
                loggedIn: true,
                remember: login.remember
            }

            if (loginApiData.adminDashboard) {
                loginData.adminDashboard = loginApiData.adminDashboard
            }

            storeLoginInfoToLocalStorage(loginData)
            loading.close()

            reloadPageAfterTimeout(
                1500,
                route.fullPath.includes('unauthorized') || !stayOnPage.value,
                queries.value
            )
        }
        catch (err) {
            formMessage.value.error = true
            formMessage.value.message = 'Login failed'
        }
    }

    // async function loginWithFacebook () {
    //     const loading = ElLoading.service({
    //         target: loginFormsEl.value ?? ''
    //     })
    //
    //     try {
    //         const loginResponse: ILogin = await requestLoginWithFacebook()
    //         if (loginResponse.url) {
    //             window.location.href = loginResponse.url
    //         }
    //     } catch (err) {
    //         console.log(err)
    //     }
    //
    //     loading.close()
    // }
    //
    // async function loginWithGoogle () {
    //     const loading = ElLoading.service({
    //         target: loginFormsEl.value ?? ''
    //     })
    //
    //     try {
    //         const loginResponse: ILogin = await requestLoginWithGoogle()
    //         realoadPageAfterTimeout()
    //     }
    //     catch (err) {
    //         console.log(err)
    //     }
    //
    //     loading.close()
    // }

    // temporarily disabled
    // async function loginWithFacebookCallback () {
    //     const loading = ElLoading.service({
    //         target: loginFormsEl.value ?? ''
    //     })
    //
    //     try {
    //         const routeQueries = route.query as IAssocString
    //
    //         const loginResponse: ILoginSocial = await requestLoginWithFacebookCallback(routeQueries.code)
    //
    //         const loginData: ILoginData = {
    //             remember: login.remember,
    //             adminDashboard: loginResponse.adminDashboard,
    //         }
    //
    //         storeLoginInfoToLocalStorage(loginData)
    //         realoadPageAfterTimeout()
    //     }
    //     catch (err) {
    //         console.log(err)
    //     }
    //
    //     loading.close()
    // }
    //
    // async function loginWithGoogleCallback () {
    //     const loading = ElLoading.service({
    //         target: loginFormsEl.value ?? ''
    //     })
    //
    //     try {
    //         const routeQueries = route.query as IAssocString
    //
    //         const loginResponse: ILoginSocial = await requestLoginWithGoogleCallback(routeQueries.authuser, routeQueries.code, routeQueries.prompt, routeQueries.scope)
    //
    //         const loginData: ILoginData = {
    //             remember: login.remember,
    //             adminDashboard: loginResponse.adminDashboard,
    //         }
    //
    //         storeLoginInfoToLocalStorage(loginData)
    //         realoadPageAfterTimeout()
    //     }
    //     catch (err) {
    //         console.log(err)
    //     }
    //
    //     loading.close()
    // }

    function storeLoginInfoToLocalStorage (loginData: ILoginData) {
        // save to localStorage
        localStorage.setItem('login', JSON.stringify(loginData))
    }


    return { onSubmit, loginSchema, login, loginFormsEl, formMessage }
}


export default defineComponent({

    components: {
        'vee-form': Form,
        Field,
        ErrorMessage
    },

    props: {
        stayOnPage: {
            type: Boolean,
            default: false
        },

        queries: {
            type: Object as PropType<IAssocAny>,
            default: () => ({})
        }
    },

    emits: ['open-other-tab', 'close'],

    setup (props, { emit })
    {
        const route = useRoute()
        const queries = toRef<IAssocAny>(props, 'queries')
        const stayOnPage = toRef<boolean>(props, 'stayOnPage')

        const { onSubmit, loginSchema, login, loginFormsEl, formMessage } = useLoginForm(emit, route, stayOnPage, queries)

        return {
           onSubmit, login, loginSchema, LockIcon, MailIcon, loginFormsEl, formMessage
        }
    }
})
</script>

<template>
    <div ref="loginFormsEl" class="wrapper pb-20">
        <span
            v-if="formMessage.message"
            class="errors d-flex align-items-center justify-content-center text-white rounded my-10 py-10"
            :class="{
                'bg-danger' : formMessage.error,
                'bg-success': !formMessage.error
            }"
        >
            {{ formMessage.message }}
        </span>

        <vee-form :validation-schema="loginSchema" @submit="onSubmit">
            <div class="form-group">
                <div class="input-group">
                    <span class="input-group-text">
                        <FAIcon :icon="MailIcon" class="top-bar-icon"/>
                    </span>

                    <Field
                        v-model="login.email"
                        type="email"
                        name="email"
                        class="form-control ps-15"
                        placeholder="Email address"
                    />
                </div>
                <ErrorMessage name="email" as="div" class="invalid-feedback d-block"/>
            </div>

            <div class="form-group">
                <div class="input-group">
                    <span class="input-group-text">
                        <FAIcon :icon="LockIcon" class="top-bar-icon"/>
                    </span>

                    <Field
                        v-model="login.password"
                        type="password"
                        name="password"
                        class="form-control ps-15"
                        placeholder="Password"
                    />
                </div>
                <ErrorMessage name="password" as="div" class="invalid-feedback d-block"/>
            </div>

            <div class="row">
                <div class="col-6">
                    <div class="remember checkbox">
                        <input
                            id="remember"
                            v-model="login.remember"
                            type="checkbox"
                            name="remember"
                        >

                        <label for="remember" class="form-label ps-30 mb-0">Remember</label>
                    </div>
                </div>

                <div class="col-6 d-flex align-items-center justify-content-end">
                    <div class="forgot-pass text-end">
                        <router-link to="#forgot-password" class="text-decoration-none">
                            Forgot Password?
                        </router-link>
                    </div>
                </div>

                <div class="col-12 text-center d-flex mt-25">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        SIGN IN
                    </button>
                </div>
            </div>
        </vee-form>

        <!--        <div class="row">-->
        <!--            <div class="col-12 mt-15 text-center">-->
        <!--                <p class="mb-0">-->
        <!--                    OR-->
        <!--                </p>-->
        <!--            </div>-->
        <!--            <div class="col-12 mt-15 d-flex">-->
        <!--                <button-->
        <!--                    class="btn btn-primary flex-grow-1 f-12"-->
        <!--                    @click="loginWithFacebook"-->
        <!--                >-->
        <!--                    SIGN IN WITH FACEBOOK-->
        <!--                </button>-->
        <!--            </div>-->
        <!--            <div class="col-12 mt-15 d-flex">-->
        <!--                <button-->
        <!--                    class="btn btn-primary flex-grow-1 f-12"-->
        <!--                    @click="loginWithGoogle"-->
        <!--                >-->
        <!--                    SIGN IN WITH GOOGLE-->
        <!--                </button>-->
        <!--            </div>-->
        <!--        </div>-->

        <div class="text-center">
            <p class="mt-15 mb-0">
                Don't have an account?
                <router-link to="#register" class="text-primary text-decoration-none">
                    Register!
                </router-link> It is free!
            </p>
        </div>
    </div>
</template>

<style lang="scss" scoped>
    @import "#SCSS/Public/Settings";

    button[type=submit] {
        font-size: $fs-12;
    }
    .f-12 {
        font-size: $fs-12;
    }

    .errors {
        font-size: $fs-12;
        height: 40px;
        min-height: 40px;
        max-height: 40px;
        user-select: none;

        transition: background-color 200ms;
    }

    .form-group {
        .input-group {
            border: 1px solid #ddd;
            border-radius: 5px;
        }
    }

    .verify-account {
        font-size: $fs-12;

        a {
            padding-bottom: 5px;
            border-bottom: 1px solid transparent;
            transition: border-color 200ms;

            &:hover {
                border-bottom: 1px solid $blue;
            }
        }
    }
</style>
