import { IAssocAny } from '#CommonJs/Types/Associative types'
import { getApiData } from '#/App/IoC/Brokers/ApiEndPoints'
import { API_ADMIN_CREATE_TOKEN } from '../Brokers/ApiEndPoints'


export async function createToken (params: IAssocAny = {}): Promise<any>
{
    const authData = await getApiData(API_ADMIN_CREATE_TOKEN, params)

    return authData?.data
}

