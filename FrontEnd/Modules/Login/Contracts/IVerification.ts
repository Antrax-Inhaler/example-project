import { IUser } from '#Modules/Users/Contracts/Models/IUser'

export interface IVerification {
    verified: boolean,
    user?: IUser,
}
