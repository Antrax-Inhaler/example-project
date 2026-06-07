import { Model } from '#IoC/Models/Model'
import { IUserBilling } from '../Contracts/Models/IUserBilling'

export class UserBilling extends Model implements IUserBilling
{
    userId: number | null = null
    company: string | null = null
    vat: string | null = null
    companyNumber: string | null = null
    address1: string = ''
    address2: string = ''
    city: string = ''
    state: string = ''
    country: string = ''
    countryName: string = ''
    currency: string = ''
    zip: string | null = null
    newMonth: any | null = null //TODO should be date
    coins: number = 0
    bonusCoins: number = 0
    bonusCoinsValid: any | null = null //ToDo should be date
    freeDownloadsAvailabke: number = 0
    cancelPlan: any | null = null //ToDo should be date
}
