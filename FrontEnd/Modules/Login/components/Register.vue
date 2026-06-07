<script lang="ts">
import { ErrorMessage, Field, Form } from 'vee-validate'
import { defineComponent, reactive, ref } from 'vue'
import { RouteLocationNormalizedLoaded, Router, useRoute, useRouter } from 'vue-router'
import { bool, object, ref as yupRef, string } from 'yup'
import { IApiData } from '#CommonJs/Communication/Contracts/IApiData'
import { IFormMessage } from '#CommonJs/Contracts/IFormMessage'
import { IAssocAny } from '#CommonJs/Types/Associative types'
import { ICountry } from '#CommonJs/Utils/Contracts/ICountry'
import { IP_LOCALIZATION_API } from '#Config/public'
import LocationOutlineIcon from '#Icons/solid/location-outline.svg'
import LockIcon from '#Icons/solid/lock-closed-outline.svg'
import MailOutlineIcon from '#Icons/solid/mail-outline.svg'
import { getCountries } from '#IoC/Services/GeoService'
import { requestRegister } from '#IoC/Services/RegisterService'
import { validationMessages } from '#IoC/Validations/LoginValidations'
import { useLoginStore } from '#Modules/Login/Store'
import CirclInfoIcon from '#Icons/regular/circle-info.svg'

interface ILocation {
    detectedCountry: string
    selectedCountry: string
    region: string
    IP: string
}

function useCountries ()
{
    const countries = ref<any[]>()

    getCountries().then((apiResponse: IApiData<ICountry>) => {
            // @ts-ignore
            countries.value = Object.entries(apiResponse.data).map((_country) => {
                return {
                    key: _country[0],
                    label: _country[1]
                }
            })
        }
    )

    return {
        countries
    }
}


function useRegisterForm (route: RouteLocationNormalizedLoaded, router: Router)
{
    const registerSchema = object({
        email: string().email().max(128),
        password: string().required().min(8).max(50).typeError(validationMessages(['password', 8])),
        passwordConfirm: string().oneOf([yupRef<string>('password')], validationMessages(['passwordMatch'])),
        agree: bool().oneOf([true], validationMessages(['terms'])),
    })

    const register = reactive({
        email: '',
        password: '',
        passwordConfirm: '',
        location: {
            detectedCountry: '',
            selectedCountry: '',
            region: '',
            IP: ''
        } as ILocation,
        agree: false,
    })

    const formMessage = ref<IFormMessage>({ error: false, message: '' })
    const loginStore = useLoginStore()

    async function onSubmit (values, actions) {
        try {
            const response = await requestRegister(register.email, register.password, register.location, register.agree)

            if (response.error) {
                formMessage.value.error = true
                formMessage.value.message = response.error.getMessage()

                if (response.error.data?.password) {
                    actions.setFieldError('password', response.error.data.password)
                }

                return
            }

            formMessage.value.error = false
            formMessage.value.message = response.message ?? ''

            loginStore.$patch({ registerEmail: register.email })

            // delay for 1.5s before redirecting to verify-account
            const timer = setTimeout(() => {
                router.push(route.path + '#verify-account')
                clearTimeout(timer)
            }, 1500)

        }
        catch (err: any) {
            formMessage.value.error = true
            formMessage.value.message = err?.message ?? 'Something wrong.'
        }
    }


    async function detectLocation () {

        const storedLocation = localStorage.getItem('location')
        if (storedLocation) {
            // show notification that location is detected
            formMessage.value.error = false
            formMessage.value.message = 'Location has been detected.'

            register.location = JSON.parse(storedLocation) as ILocation

            return
        }

        const response = await fetch(IP_LOCALIZATION_API)
        const location: IAssocAny = await response.json()

        // update location properties
        register.location.detectedCountry = location.country_code
        register.location.selectedCountry = location.country_code
        register.location.region = location.region
        register.location.IP = location.ip

        localStorage.setItem('location',
            JSON.stringify ({
                ...register.location,
                expiry: new Date().getTime() + 43200000
            })
        )

        // show notification that location is detected
        formMessage.value.error = false
        formMessage.value.message = 'Location has been detected.'

        // show notification for only 2s before resetting erros to remove notification
        const timer = setTimeout(() => {
            formMessage.value.error = false
            formMessage.value.message = ''

            clearTimeout(timer)
        }, 3000)
    }

    return { onSubmit, detectLocation, register, registerSchema, formMessage }
}


export default defineComponent({

    components: {
        'vee-form': Form,
        Field: Field,
        ErrorMessage: ErrorMessage
    },

    props: {
        stayOnPage: {
            type: Boolean,
            default: false
         }
    },

    emits: ['login'],

    setup ()
    {
        const router = useRouter()
        const route = useRoute()

        const { countries } = useCountries()
        const { onSubmit, detectLocation, register, registerSchema, formMessage } = useRegisterForm(route, router)

        detectLocation()

        return {
            onSubmit, register, countries, LockIcon, MailOutlineIcon, LocationOutlineIcon, CirclInfoIcon, registerSchema, formMessage
        }
    }
})
</script>

<template>
    <div class="wrapper pb-20">
        <span v-if="formMessage.message"
            class="d-flex align-items-center justify-content-center rounded my-10 py-10 mb-5" :class="{
                'errors text-white bg-danger': formMessage.error,
                'font-weight-bold': !formMessage.error
            }">
            {{ formMessage.message }} 
            <template v-if="formMessage.message.toLowerCase().includes('location')">
                <a href="/privacy-policy#location-data" target="_blank" class="ms-3">
                    <el-tooltip
                        class="box-item"
                        effect="dark"
                        placement="top"
                        popper-class="popper"
                    >
                        <template #content>
                            <span class="text-center">Country detection is for accounting and VAT purposes. The data is <br/>securely stored and shared only with financial authorities if required</span>
                        </template>
                        <FAIcon fill="var(--bs-primary)" height="18px" :icon="CirclInfoIcon"></FAIcon>
                    </el-tooltip>
                </a>
            </template>
        </span>

        <vee-form :validation-schema="registerSchema" @submit="onSubmit">
            <div class="form-group">
                <div class="input-group">
                    <span class="input-group-text">
                        <FAIcon :icon="MailOutlineIcon" class="top-bar-icon"/>
                    </span>

                    <Field
                        v-model="register.email"
                        type="email"
                        name="email"
                        class="form-control ps-15"
                        placeholder="Email address"
                    />
                </div>
                <ErrorMessage class="d-flex justify-content-end text-danger pt-5" name="email" />
            </div>

            <div class="form-group">
                <div class="input-group">
                    <span class="input-group-text">
                        <FAIcon :icon="LocationOutlineIcon" class="top-bar-icon"/>
                    </span>

                    <select v-model="register.location.selectedCountry" class="form-control ps-15">
                        <option value="default" selected>
                            Select a Country
                        </option>
                        <option
                            v-for="country in countries"
                            :key="country.key"
                            :value="country.key"
                        >
                            {{ country.label }}
                        </option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <div class="input-group">
                    <span class="input-group-text">
                        <FAIcon :icon="LockIcon" class="top-bar-icon"/>
                    </span>

                    <Field
                        v-model="register.password"
                        type="password"
                        name="password"
                        class="form-control ps-15"
                        placeholder="Password"
                    />
                </div>
                <ErrorMessage class="d-flex justify-content-end text-danger pt-5" name="password" />
            </div>

            <div class="form-group">
                <div class="input-group">
                    <span class="input-group-text">
                        <FAIcon :icon="LockIcon" class="top-bar-icon"/>
                    </span>

                    <Field
                        v-model="register.passwordConfirm"
                        type="password"
                        name="passwordConfirm"
                        class="form-control ps-15"
                        placeholder="Confirm Password"
                    />
                </div>
                <ErrorMessage class="d-flex justify-content-end text-danger pt-5" name="passwordConfirm" />
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="agree checkbox">
                        <Field
                            id="agree"
                            v-model="register.agree"
                            type="checkbox"
                            name="agree"
                            :value="true"
                            :unchecked-value="false"
                        />
                        <label for="agree" class="form-label ps-30 ms-10">
                            I agree to the <router-link to="#terms" class="text-decoration-none">terms and conditions</router-link>.
                        </label>
                    </div>
                    <ErrorMessage class="d-flex justify-content-end text-danger pt-5" name="agree" />
                </div>

                <div class="col-12 text-center d-flex mt-25">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        SIGN UP
                    </button>
                </div>
            </div>
        </vee-form>

        <div class="text-center">
            <p class="mt-15 mb-0">
                Already have an account?
                <router-link to="#login" class="text-primary text-decoration-none">
                    Login
                </router-link>
            </p>
        </div>
    </div>
</template>

<style lang="scss" scoped>
    @import "#SCSS/Public/Settings";

    button[type=submit] {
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
</style>
