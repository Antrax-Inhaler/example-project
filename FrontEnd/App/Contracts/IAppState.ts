import { IAssocAny } from '#CommonJs/Types/Associative types'

// raw app state coming from API
export interface IAppState {
    user?: IAssocAny,
    loggedIn: boolean
}
