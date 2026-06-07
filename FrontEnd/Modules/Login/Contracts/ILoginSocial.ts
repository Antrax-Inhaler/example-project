import { IAssocAny } from '#CommonJs/Types/Associative types'

export interface ILoginSocial {
    error?: string
    message?: string,
    adminDashboard?: boolean,
    user?: IAssocAny
}
