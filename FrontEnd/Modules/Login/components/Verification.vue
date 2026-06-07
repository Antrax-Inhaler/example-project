<script lang="ts">
import { ErrorMessage, Field, Form } from 'vee-validate'
import { defineComponent, reactive, ref } from 'vue'
import { object, string } from 'yup'
import { IFormMessage } from '#CommonJs/Contracts/IFormMessage'
import KeyOutlineIcon from '#Icons/solid/key-outline.svg'
import MailOutlineIcon from '#Icons/solid/mail-outline.svg'
import { requestVerification, resendVerification } from '#IoC/Services/LoginVerificationService'
import { useReloadPageAfterTimeout } from '#Modules/Login/Composables/UseReloadPageAfterTimeout'
import { useLoginStore } from '#Modules/Login/Store'


function useVerificationForm ()
{
    const loginStore = useLoginStore()

    const resend = reactive({
        text: 'Resend verification code',
        done: false
    })

    const verifySchema = object({
        code: string().required()
    })

    const verify = reactive({
        email: loginStore.registerEmail,
        code: '',
    })

    const formMessage = ref < IFormMessage > ({ error: false, message: '' })
    const { reloadPageAfterTimeout } = useReloadPageAfterTimeout()

    async function onSubmit () {
        try {
            const verificationResponse = await requestVerification(verify.email, verify.code)

            if (verificationResponse.error) {
                formMessage.value.error = true
                formMessage.value.message = verificationResponse.error.getMessage()

                return
            }

            formMessage.value.error = false
            formMessage.value.message = verificationResponse.message ?? ''

            reloadPageAfterTimeout()
        }
        catch (err) {
            formMessage.value.error = true
            formMessage.value.message = 'Verification failed'
        }
    }


    async function reSendVerification ()
    {
        const local = localStorage.getItem('resendStamp')
        let elapsedTime = 240

        if (!local) {
            const lastDate = new Date(String(local))
            const newDate = new Date()
            const timeDiff = (newDate.getTime() - lastDate.getTime()) / 1000

            elapsedTime = timeDiff > 240 ? 240 : Math.floor(timeDiff)
        }

        // do not start timer if state is done
        if (resend.done) {
            return
        }

        try {
            const verificationResponse = await resendVerification(verify.email)

            if (verificationResponse.error) {
                formMessage.value.error = true
                formMessage.value.message = verificationResponse.error.getMessage()

                return
            }

            formMessage.value.error = false
            formMessage.value.message = 'Verification email sent. Please, check your email including the spam folder.'

            // set done state to true
            resend.done = true

            // set local storage
            localStorage.setItem('resendStamp', new Date().toString())

            // show notif for only 2s before resetting erros to remove notification
            const timer = setTimeout(() => {
                formMessage.value.error = false
                formMessage.value.message = ''
                clearTimeout(timer)
            }, 2000)

        }
        catch (err) {
            formMessage.value.error = true
            formMessage.value.message = 'Verification request failed'
        }

        // counter to resent code again
        resend.text = `Verification request can be resent again in ${ Math.ceil(elapsedTime / 60) } minute(s)`
        const resendTimer = setInterval(() => {
            if (elapsedTime <= 5000) {
                clearInterval(resendTimer) // remove timer

                localStorage.removeItem('resendStamp')

                resend.text = 'resend verification code' // set resend text to default value
                resend.done = false // reset done state

                return
            }

            resend.text = `Verification request can be resent again in ${ Math.ceil(elapsedTime / 60) } minute(s)` // set resend text with the ticking elapsedTime
            elapsedTime--
        }, 5000)
    }

    return { onSubmit, reSendVerification, verify, resend, verifySchema, formMessage }
}


export default defineComponent({
    components: {
        'vee-form': Form,
        Field: Field,
        ErrorMessage: ErrorMessage
    },

    emits: ['close'],

    setup ()
    {
        const { onSubmit, reSendVerification, verify, resend, verifySchema, formMessage } = useVerificationForm()

        return {
            onSubmit, reSendVerification, verify, resend, MailOutlineIcon, KeyOutlineIcon, verifySchema, formMessage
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

        <vee-form :validation-schema="verifySchema" @submit="onSubmit">
            <div class="form-group">
                <div class="input-group">
                    <span class="input-group-text">
                        <FAIcon :icon="MailOutlineIcon" class="top-bar-icon"/>
                    </span>

                    <input
                        v-model="verify.email"
                        type="email"
                        name="email"
                        class="form-control ps-15"
                        disabled
                    >
                </div>
                <ErrorMessage as="div" class="d-flex justify-content-end text-danger pt-5" name="email" />
            </div>

            <div class="form-group">
                <div class="input-group">
                    <span class="input-group-text">
                        <FAIcon :icon="KeyOutlineIcon" class="top-bar-icon"/>
                    </span>

                    <Field
                        v-model="verify.code"
                        type="number"
                        name="code"
                        class="form-control ps-15"
                        placeholder="Verification Code"
                    />
                </div>
                <ErrorMessage as="div" class="d-flex justify-content-end text-danger pt-5" name="code" />
            </div>

            <div class="row">
                <div class="col-12 text-center d-flex">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        Verify your account
                    </button>
                </div>
            </div>
        </vee-form>

        <div class="col-12 text-center d-flex justify-content-center border-top mt-15 pt-15">
            <span class="resend-code d-block text-primary" @click="reSendVerification">
                {{ resend.text }}
            </span>
        </div>
    </div>
</template>

<style lang="scss" scoped>
    @import "#SCSS/Public/Settings.scss";

    button[type=submit] {
        font-size: $fs-12;
    }

    .resend-code {
        font-size: $fs-12;
        cursor: pointer;
        border-bottom: 1px solid transparent;
        padding-bottom: 5px;
        user-select: none;
        transition: border-color 200ms;

        &:hover {
            border-bottom: 1px solid $blue;
        }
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
