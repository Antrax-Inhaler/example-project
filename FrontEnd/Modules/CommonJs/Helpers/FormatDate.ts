export function displayedFormatDate (dateTime)
{
    let convertedDate = ''
    if (dateTime) {
        const months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December']
        const formatDateTime = new Date(dateTime)
        const amOrPm = (formatDateTime.getHours() <= 12) ? 'AM' : 'PM'
        let hour = formatDateTime.getHours()

        if (hour > 12) {
            hour -= 12
        }
        else if (hour === 0) {
            hour = 12
        }

        convertedDate = months[formatDateTime.getMonth()] + ', ' + formatDateTime.getDate() + ', ' + formatDateTime.getFullYear() + '   ' + ('0' + hour).slice(-2) + ':' + ('0' + formatDateTime.getMinutes()).slice(-2) + amOrPm
    }
    else {
        convertedDate = '-'
    }

    return convertedDate
}


export function formatDate (date)
{
    const dateToString = String(date)
    const stringToDate = new Date(dateToString)

    return stringToDate.getFullYear() + '-' + ('0' + (stringToDate.getMonth() + 1)).slice(-2) + '-' + ('0' + stringToDate.getDate()).slice(-2) + ' ' + stringToDate.getHours() + ':' + stringToDate.getMinutes() + ':' + stringToDate.getSeconds()
}
