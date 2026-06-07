import { IApiData } from '#CommonJs/Communication/Contracts/IApiData'
import { IAssocAny } from '#CommonJs/Types/Associative types'
import { deleteApiData, getApiData, patchApiData, postApiData } from '#/App/IoC/Brokers/ApiEndPoints'
import { mapApiDataToRole, mapApiDataToRolesArray } from '#IoC/Mappers/RoleApiMapper'
import { replaceVariableInString } from '#IoC/Utils/StringUtils'
import { API_ADMIN_DELETE_ROLE, API_ADMIN_GET_ROLES_SEARCH, API_ADMIN_ROLE, API_ADMIN_ROLES, API_ADMIN_UPDATE_ROLE } from '../Brokers/ApiEndPoints'
import { IRole } from '../Contracts/Models/IRole'


export async function getRoleById (id: number, params: IAssocAny = {}): Promise<IApiData<IRole>>
{
    const apiRole = await getApiData(replaceVariableInString(API_ADMIN_ROLE, 'id', id), params, 'error')

    if (apiRole.hasError()) {
        return { error: apiRole.error }
    }

    return {
        data: mapApiDataToRole(apiRole.data)
    }
}


export async function getRoles (params: IAssocAny = {}): Promise<IApiData<IRole[]>>
{
    const apiResponse = await getApiData(API_ADMIN_ROLES, params, 'error')

    if (apiResponse.hasError()) {
        return { error: apiResponse.error }
    }

    return {
        data: mapApiDataToRolesArray(apiResponse.data?.roles),
        meta: apiResponse.meta
     }
}


export async function getRolesBySearch (keywords: string, params: IAssocAny = {}): Promise<IApiData<IRole[]>>
{
    const apiResponse = await getApiData(replaceVariableInString(API_ADMIN_GET_ROLES_SEARCH, 'keywords', keywords), params, 'error')

    if (apiResponse.hasError()) {
        return { error: apiResponse.error }
    }

    return {
        data: mapApiDataToRolesArray(apiResponse.data?.roles),
        meta: apiResponse.meta
    }
}

export async function getUserRoles (params: IAssocAny = {}) : Promise<IApiData<IRole[]>> {
    const apiResponse = await getApiData(API_ADMIN_ROLES, params)

    if (apiResponse.hasError()) {
        return { error: apiResponse.error }
    }

    return {
        data: mapApiDataToRolesArray(apiResponse.data?.roles)
    }
}

export async function createRole (role: IRole): Promise<IApiData<IRole>>
{
    const apiResponse = await postApiData(API_ADMIN_ROLES, role)

    if (apiResponse.hasError()) {
        return { error: apiResponse.error }
    }

    return {
        data: mapApiDataToRole(apiResponse.data),
        message: apiResponse.message
    }
}

export async function updateRole (roleId: number, role: IRole): Promise<IApiData<IRole>>
{
    const apiResponse = await patchApiData(replaceVariableInString(API_ADMIN_UPDATE_ROLE, 'id', roleId), role)

    if (apiResponse.hasError()) {
        return { error: apiResponse.error }
    }

    return {
        data: mapApiDataToRole(apiResponse.data),
        message: apiResponse.message
    }
}

export async function deleteRole (roleId: number): Promise<IApiData<number>>
{
    const apiResponse = await deleteApiData(replaceVariableInString(API_ADMIN_DELETE_ROLE, 'id', roleId), {}, 'error')

    if (apiResponse.hasError()) {
        return { error: apiResponse.error }
    }

    return {
        data: apiResponse.data?.numberOfDeleted,
        message: apiResponse.message
    }
}
