export interface ISubscription {
    id: number
    name: string
    price: string
    currency: string
    interval: string
    active: boolean
    description: string | null
    created_at: string
    updated_at: string
}