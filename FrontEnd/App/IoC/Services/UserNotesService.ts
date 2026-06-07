import { getApiData, postApiData } from '#CommonJs/Communication/Brokers/ApiBroker'
import { IApiResponse } from '#CommonJs/Communication/Contracts/IApiResponse'

export interface IUserNote {
    id:        number
    userId:    number
    authorId:  number
    body:      string
    createdAt: string
}

export async function getUserNotes(userId: number): Promise<IApiResponse<IUserNote[]>> {
    return getApiData<IUserNote[]>(`api/admin/users/${userId}/notes`)
}

export async function createUserNote(userId: number, body: string): Promise<IApiResponse<IUserNote>> {
    return postApiData<IUserNote>(`api/admin/users/${userId}/notes`, { body })
}