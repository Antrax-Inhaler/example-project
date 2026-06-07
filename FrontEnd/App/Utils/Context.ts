import { App, inject } from 'vue'
import { Context } from '../Contracts/Context'


const CONTEXT_SYMBOL = Symbol()
export function provideContext (app: App, context: Context) {
    app.provide(CONTEXT_SYMBOL, context)
}

export function useContext () {
    return inject(CONTEXT_SYMBOL) as Context
}
