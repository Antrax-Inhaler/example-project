import { defineStore } from 'pinia'
import { IAppState } from './IAppState'

export const useAppstore = defineStore('App', {
    state: (): IAppState => ({
        currentRoute: {
            fullPath: '/',
            meta: {
                title: '',
            },
            name: null
        }
    }),
})
