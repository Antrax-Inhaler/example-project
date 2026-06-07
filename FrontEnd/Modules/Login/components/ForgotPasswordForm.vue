<script lang="ts">
import { ErrorMessage, Field, Form } from 'vee-validate'
import { defineComponent, reactive, ref } from 'vue'
import { object, string } from 'yup'
import { IFormMessage } from '#CommonJs/Contracts/IFormMessage'
import ArrowBackOutlineIcon from '#Icons/solid/arrow-back-outline.svg'
import MailOutlineIcon from '#Icons/solid/mail-outline.svg'
import { resetPasswordRequest } from '../Services/ForgotPasswordService'


function useForgotPasswordForm ()
{
    const forgotPasswordSchema = object({
        email: string().required().email().label('Emaill adress')
    })

    const forgot = reactive({
        email: '',
    })

    const disabled = ref < boolean > (false)
    const formMessage = ref < IFormMessage > ({ error: false, message: '' })


    async function onSubmit ()
    {
        try {
            disabled.value = true

            const response = await resetPasswordRequest(forgot.email, true)

            if (response.error) {
                formMessage.value.error = true
                formMessage.value.message = response.error.getMessage()

                return
            }

            setTimeout(() => {
                disabled.value = false
            }, 2000)

            formMessage.value.error = false
            console.log(response.message)
            formMessage.value.message = response.message ?? ''
        }
        catch (err) {
            formMessage.value.error = true
            formMessage.value.message = 'Something went wrong'
        }
    }

    return { onSubmit, forgot, disabled, forgotPasswordSchema, formMessage }
}


export default defineComponent({
    components: {
        'vee-form': Form,
        Field: Field,
        ErrorMessage: ErrorMessage,
    },

    setup ()
    {
        const { onSubmit, forgot, disabled, forgotPasswordSchema, formMessage } = useForgotPasswordForm()

        return {
            onSubmit, forgot, MailOutlineIcon, ArrowBackOutlineIcon, disabled, forgotPasswordSchema, formMessage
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

    <vee-form :validation-schema="forgotPasswordSchema" @submit="onSubmit">
      <div class="form-group">
        <div class="input-group">
          <span class="input-group-text">
            <FAIcon :icon="MailOutlineIcon" class="top-bar-icon"/>
          </span>

          <Field
            v-model="forgot.email"
            type="email"
            name="email"
            class="form-control ps-15"
            placeholder="Email address"
          />
        </div>
        <ErrorMessage as="div" class="d-flex justify-content-end text-danger pt-5" name="email" />
      </div>

      <div class="row">
        <div class="col-12 text-center d-flex">
          <button type="submit" class="btn btn-primary flex-grow-1" :disabled="disabled">
            RESET PASSWORD
          </button>
        </div>
      </div>
    </vee-form>

    <div class="text-center mt-15 border-top">
      <p class="pt-25 mb-0">
        <router-link to="#login" class="d-flex align-items-center text-primary text-decoration-none">
          <FAIcon :icon="ArrowBackOutlineIcon" class="top-bar-icon me-5"/>
          back to login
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
