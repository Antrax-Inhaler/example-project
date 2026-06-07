import { Model } from '#CommonJs/Models/Model'

export class SubscriptionModel extends Model
{
    public name: string = ''
    public price: string = ''
    public currency: string = ''
    public interval: string = ''
    public active: boolean = true
    public description: string | null = null
    public created_at: string = ''
    public updated_at: string = ''
}