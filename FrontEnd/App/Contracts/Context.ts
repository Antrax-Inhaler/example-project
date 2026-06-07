export interface Context
{
    isClient: boolean
    initialState: Record<string, any>
    [key: string]: any
}
