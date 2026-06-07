import { IModel } from '#CommonJs/Contracts/IModel'

export interface ISubscription extends IModel
{
    id: number | null
    userId: number | null
    startsAt: string | null
    endsAt: string | null
    renewsAt: string | null
}
