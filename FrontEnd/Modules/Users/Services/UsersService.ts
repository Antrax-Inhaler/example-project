import { Pinia } from 'pinia'
import { IApiData } from '#CommonJs/Communication/Contracts/IApiData'
import { IAssocAny } from '#CommonJs/Types/Associative types'
import { deleteApiData, getApiData, patchApiData, postApiData } from '#/App/IoC/Brokers/ApiEndPoints'
import { mapApiDataToUser, mapApiDataToUsersArray } from '#IoC/Mappers/UserApiMapper'
import { replaceVariableInString } from '#IoC/Utils/StringUtils'
import { createUser as createUserModel } from '#Modules/Users/Models/Factories/UserFactory'
import {
    API_ADMIN_CREATE_USER,
    API_ADMIN_DELETE_USER, API_ADMIN_GET_USERS_SEARCH,
    API_ADMIN_UPDATE_USER, API_ADMIN_USERS, API_ADMIN_USERS_WITH_BILLING,
    API_USERS_UPDATE_PROFILE,
    API_USERS_UPDATE_USER
} from '../Brokers/ApiEndPoints'
import { IUser } from '../Contracts/Models/IUser'

export async function getUsers (params: IAssocAny = {}): Promise<IApiData<IUser[]>>
{
    const apiResponse = await getApiData(API_ADMIN_USERS, params, 'error')

    if (apiResponse.hasError()) {
        return { error: apiResponse.error }
    }

    return {
        data: mapApiDataToUsersArray(apiResponse.data),
        meta: apiResponse.meta
    }
}


export async function getUsersBySearch (keywords: string, params: IAssocAny = {}): Promise<IApiData<IUser[]>>
{
    const apiResponse = await getApiData(replaceVariableInString(API_ADMIN_GET_USERS_SEARCH, 'keywords', keywords), params, 'error')

    if (apiResponse.hasError()) {
        return { error: apiResponse.error }
    }

    return {
        data: mapApiDataToUsersArray(apiResponse.data),
        meta: apiResponse.meta
    }
}


export async function updateUser (user: IUser): Promise<IApiData<IUser>>
{
    if (!user.id) return {} // this should not happen

    const apiResponse = await patchApiData(user.roleId == 1 ? API_ADMIN_UPDATE_USER + user.id : API_USERS_UPDATE_USER + user.id, user.toArray())

    if (apiResponse.hasError()) {
        return { error: apiResponse.error }
    }

    return {
        data: mapApiDataToUser(apiResponse.data),
        message: apiResponse.message ?? ''
    }
}

export async function updateProfile (user: IUser): Promise<IApiData<IUser>>
{
    const apiResponse = await patchApiData(API_USERS_UPDATE_PROFILE, user.toArray())

    if (apiResponse.hasError()) {
        return { error: apiResponse.error }
    }

    return {
        data: mapApiDataToUser(apiResponse.data),
        message: apiResponse.message ?? ''
    }
}


export async function createUser (user: IUser): Promise<IApiData<IUser>>
{
    const apiResponse = await postApiData(API_ADMIN_CREATE_USER, user.toArray())

    if (apiResponse.hasError()) {
        return { error: apiResponse.error }
    }

    return {
        data: mapApiDataToUser(apiResponse.data),
        message: apiResponse.message ?? ''
    }
}


export async function deleteUser (id: number): Promise<IApiData<number>>
{
    const apiResponse = await deleteApiData(API_ADMIN_DELETE_USER + id, {}, 'error')

    if (apiResponse.hasError()) {
        return { error: apiResponse.error }
    }

    return {
        data: apiResponse.data?.numberOfDeleted,
        message: apiResponse.message ?? ''
    }
}


export async function getUserById (userId: number, params: IAssocAny = {}): Promise<IApiData<IUser>>
{
    const apiResponse = await getApiData(replaceVariableInString(API_ADMIN_USERS_WITH_BILLING, 'userId', userId), params, 'error')

    if (apiResponse.hasError()) {
        return { error: apiResponse.error }
    }

    return {
        data: mapApiDataToUser(apiResponse.data)
    }
}

export function initUserState (pinia: Pinia, rawData: IAssocAny = {})
{
    pinia.state.value = {
        userStore: {
            currentUser: createUserModel(rawData.user || {}),
            loggedIn: rawData.loggedIn ?? false
        }
    }
}
