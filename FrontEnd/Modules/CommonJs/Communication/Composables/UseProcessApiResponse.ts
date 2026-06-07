import { Ref, ref } from 'vue'
import { IApiData } from '#CommonJs/Communication/Contracts/IApiData'
import { IFormMessage } from '#CommonJs/Contracts/IFormMessage'


export function useProcessApiResponse ()
{
    const formMessage = ref<IFormMessage>({ error: false, message: '' })

    // This function takes form Ref and formMessage as references and returns the actual processApiResponseMessage method that updates them with the server message
    function processApiResponseMessage <Data> (formMessage: Ref<IFormMessage>, formRef?: Ref) {
        return function (apiResponse: IApiData<Data>): Ref<IFormMessage> {

            if (apiResponse.error) {
                formMessage.value.message = apiResponse.error.getMessage()
                formMessage.value.error = true

                if (formRef) {
                    for (const [field, errorMsg] of Object.entries(apiResponse.error.data ?? {})) {
                        formRef.value.setFieldError(field, errorMsg)
                    }
                }
            }
            else {
                formMessage.value.message = apiResponse.message ?? ''
                formMessage.value.error = false
            }

            return formMessage
        }
    }

    return {
        processApiResponseMessage,
        formMessage
    }
}
