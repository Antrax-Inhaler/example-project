import { useReCaptcha } from 'vue-recaptcha-v3'

export function useRecaptcha ()
{
    const recaptchaComposition = useReCaptcha()

    async function recaptcha (action: string): Promise<string> {
        if (recaptchaComposition) {
            const { recaptchaLoaded, executeRecaptcha } = recaptchaComposition

            // Wait until recaptcha has been loaded.
            await recaptchaLoaded()

            // Execute reCAPTCHA with action.
            return await executeRecaptcha(action)
        }
        else {
            throw new Error('Error instatiating vue-recaptcha-v3.')
        }
    }

    return {
        recaptcha
    }
}
