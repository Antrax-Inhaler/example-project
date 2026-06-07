import moment from 'moment'

export const months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December']
export const monthsShort = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']

export function dateFromTimeStamp (timeStamp: string)
{
    const date = new Date(timeStamp)

    return monthsShort[date.getMonth()] + ' ' + date.getDay() + ', ' + date.getFullYear()
}

export function formatDateTime (timeStamp: string, format: string = 'YYYY-MM-DD H:i:s'): string
{
    const momentObj = moment(timeStamp)

    return momentObj.format(format)
}