// FrontEnd/Modules/Users/Services/NotesService.ts

import { getApiData, postApiData } from '#IoC/Brokers/ApiEndPoints'
import { USER_NOTES_URL } from '../Brokers/ApiEndPoints'

export interface IUserNote {
    id:        number
    userId:    number
    authorId:  number
    body:      string
    createdAt: string
}

export async function getUserNotes(userId: number) {
    return getApiData<IUserNote[]>(USER_NOTES_URL(userId))
}

export async function addUserNote(userId: number, body: string) {
    return postApiData<IUserNote>(USER_NOTES_URL(userId), { body })
}