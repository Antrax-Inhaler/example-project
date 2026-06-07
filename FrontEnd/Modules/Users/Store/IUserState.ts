import { IUser } from '#Modules/Users/Contracts/Models/IUser'

export interface IUserState
{
    currentUser?: IUser,
    loggedIn: boolean,
}
