import { ComponentInternalInstance } from 'vue'

export function useId (currentInstance: ComponentInternalInstance | null)
{
    function getId () {
        // @ts-ignore
        if (!currentInstance?.type?.uuid) {
           throw ('UUID is not generated for the component using useAsyncData. Use uuid: true,')
        }

        // @ts-ignore
        return currentInstance?.type?.uuid
    }

    return {
        getId
    }
}
