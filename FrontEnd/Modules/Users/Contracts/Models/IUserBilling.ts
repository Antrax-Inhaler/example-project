import { IModel } from '#CommonJs/Contracts/IModel'

export interface IUserBilling extends IModel
{
    userId: number | null
    company: string | null
    vat: string | null
    companyNumber: string | null
    address1: string
    address2: string
    city: string
    state: string
    country: string
    countryName: string
    currency: string
    zip: string | null
    newMonth: any | null
    coins: number
    bonusCoins: number
    bonusCoinsValid: any | null
    freeDownloadsAvailabke: number
    cancelPlan: any | null
}
