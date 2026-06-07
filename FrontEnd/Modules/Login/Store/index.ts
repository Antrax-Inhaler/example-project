import { defineStore } from 'pinia'
import { mapInitialState } from '#IoC/Services/AppService'
import { ILoginState } from './ILoginState'


export const useLoginStore = defineStore('loginStore', {

    state: (): ILoginState => {
        const statesToExtract = { registerEmail: 'registerEmail' }
        const stateMappers = {}
        const defaultState = { registerEmail: '' }

        return mapInitialState<ILoginState>('loginStore', statesToExtract, stateMappers, defaultState )
    },

    actions: {
        setRegisterEmail (email: string) {
            this.registerEmail = email
        }
    }
})
