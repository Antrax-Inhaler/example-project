import { nextTick } from 'vue'

export const defineAsyncComponentWithCallback = async (loader, callback) => {
    // const component = await loader()
    // nextTick(() => callback())

    return loader.then(component => {
        nextTick(() => callback())

        return component
    })
}
