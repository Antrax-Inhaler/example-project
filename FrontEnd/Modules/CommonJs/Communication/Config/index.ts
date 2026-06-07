import { app, isServer } from '#IoC/App'

export const axiosHeaders = {
    'X-Requested-With': 'XMLHttpRequest',
    'Content-Type': 'application/json',
    'Referer': isServer ? app.getAppUrl() : undefined // change Referer only on server
}
