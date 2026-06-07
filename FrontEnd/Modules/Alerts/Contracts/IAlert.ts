export type IAlertType = 'success' | 'warning' | 'info' | 'error'

export interface IAlert
{
    type: IAlertType,
    message?: string
}
