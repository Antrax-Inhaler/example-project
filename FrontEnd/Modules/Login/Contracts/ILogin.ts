import { IUser } from '#Modules/Users/Contracts/Models/IUser'

export interface ILogin {
    adminDashboard?: boolean,
    url?: string,
    user?: IUser,
}
