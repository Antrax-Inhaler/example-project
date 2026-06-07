import { Model } from '#IoC/Models/Model'
import { ISubscription } from '../Contracts/Models/ISubscription'


export class Subscription extends Model implements ISubscription
{
    public userId: number | null = null
    public startsAt: string | null = null
    public endsAt: string | null = null
    public renewsAt: string | null = null

}
