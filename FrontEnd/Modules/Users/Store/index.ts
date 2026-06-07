import { defineStore } from 'pinia'
import { mapInitialState } from '#IoC/Services/AppService'
import { createUser } from '#Modules/Users/Models/Factories/UserFactory'
import { IUserState } from './IUserState'


export const useUserStore = defineStore('userStore', {
    state: (): IUserState => {

        const statesToExtract = { user: 'currentUser', loggedIn: 'loggedIn' }
        const stateMappers = { user: createUser }
        const defaultState = { loggedIn: false }

        return mapInitialState<IUserState>('userStore', statesToExtract, stateMappers, defaultState)
    },
})
