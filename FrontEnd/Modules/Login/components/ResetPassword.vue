<script lang="ts">
import { IFormMessage } from '#CommonJs/Contracts/IFormMessage'
import KeyOutlineIcon from '#Icons/solid/key-outline.svg'
import LockIcon from '#Icons/solid/lock-closed-outline.svg'
import MailOutlineIcon from '#Icons/solid/mail-outline.svg'
import { getPasswordResetByToken, resetPassword } from '#IoC/Services/ForgotPasswordService'
import { validationMessages } from '#IoC/Validations/LoginValidations'
import { useReloadPageAfterTimeout } from '#Modules/Login/Composables/UseReloadPageAfterTimeout'
import { ErrorMessage, Field, Form } from 'vee-validate'
import { defineComponent, reactive, ref } from 'vue'
import { useRoute } from 'vue-router'
import { object, ref as yupRef, string } from 'yup'


function useResetPasswordForm ()
{
    const resetPasswordSchema = object({
        password: string().required().min(8).max(128).typeError(validationMessages(['password', 8])),
        passwordConfirm: string().oneOf([yupRef('password'), null] as ReadonlyArray<any>, validationMessages(['passwordMatch'])),
    })

    const reset = reactive({
        token: '',
        password: '',
        passwordConfirm: '',
    })

    const formMessage = ref<IFormMessage>({ error: false, message: '' })


    async function onSubmit () {
        try {
             const response = await resetPassword(reset.token, reset.password)

            if (response.error) {
                formMessage.value.error = true
                formMessage.value.message = response.error.getMessage('Password reset failed. Please, try again or contact support.')

                return
            }

            formMessage.value.error = false
            formMessage.value.message = 'Password reset successful. Redirecting to home page ...'

            // delay for 1.5s before redirecting to login
            const { reloadPageAfterTimeout } = useReloadPageAfterTimeout()
            reloadPageAfterTimeout(1500, true)
        }
        catch (err) {
            formMessage.value.error = true
            formMessage.value.message = 'Something went wrong. Please, try again.'
        }
    }


    async function loadPassReset ()
    {
        const route = useRoute()
        const routeQuery = route.query
        if (!routeQuery.token || typeof routeQuery.token !== 'string' || routeQuery.token.length < 40) {
            formMessage.value.error = true
            formMessage.value.message = 'Token is invalid or missing'

            return
        }

        const passwordResetResponse = await getPasswordResetByToken(routeQuery.token)
        if (passwordResetResponse.error) {
            formMessage.value.error = true
            formMessage.value.message = passwordResetResponse.error.getMessage('Token is invalid or missing')

            return
        }
        else if (!passwordResetResponse.data?.token) {
            formMessage.value.error = true
            formMessage.value.message = 'Token is invalid or missing'

            return
        }

        reset.token = passwordResetResponse.data.token
    }

    return { loadPassReset, onSubmit, reset, resetPasswordSchema, formMessage }
}


export default defineComponent({
    components: {
        'vee-form': Form,
        Field: Field,
        ErrorMessage: ErrorMessage
    },

    async setup ()
    {
        const { loadPassReset, onSubmit, reset, resetPasswordSchema, formMessage } = useResetPasswordForm()

        await loadPassReset()

        return {
            onSubmit, reset, LockIcon, MailOutlineIcon, KeyOutlineIcon, resetPasswordSchema, formMessage
        }
    }
})
</script>

<template>
    <div class="wrapper pb-20">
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

        <vee-form :validation-schema="resetPasswordSchema" @submit="onSubmit">
            <div class="form-group">
                <div class="input-group">
                    <span class="input-group-text">
                        <FAIcon :icon="LockIcon" class="top-bar-icon"/>
                    </span>

                    <Field
                        v-model="reset.password"
                        type="password"
                        name="password"
                        class="form-control ps-15"
                        placeholder="New Password"
                    />
                </div>
                <ErrorMessage as="div" class="d-flex justify-content-end text-danger pt-5" name="password" />
            </div>

            <div class="form-group">
                <div class="input-group">
                    <span class="input-group-text">
                        <FAIcon :icon="LockIcon" class="top-bar-icon"/>
                    </span>

                    <Field
                        v-model="reset.passwordConfirm"
                        type="password"
                        name="passwordConfirm"
                        class="form-control ps-15"
                        placeholder="Confirm Password"
                    />
                </div>
                <ErrorMessage as="div" class="d-flex justify-content-end text-danger pt-5" name="passwordConfirm" />
            </div>

            <div class="form-group">
                <div class="input-group">
                    <Field
                        v-model="reset.token"
                        type="hidden"
                        name="token"
                        class="form-control ps-15"
                        placeholder="Confirm Password"
                    />
                </div>
                <ErrorMessage as="div" class="d-flex justify-content-end text-danger pt-5" name="token" />
            </div>

            <div class="row">
                <div class="col-12 text-center d-flex mt-15">
                    <button type="button" class="btn btn-primary flex-grow-1" :disabled="formMessage.error" @click="onSubmit">
                        RESET PASSWORD
                    </button>
                </div>
            </div>
        </vee-form>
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
