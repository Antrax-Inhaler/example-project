/**
 * Converts seconds into mm:ss
 * 
 * @param seconds 
 * @return string
 */
export function secondsToHoursMinutesSeconds (secondsNum: number) : string
{
    if (isNaN(secondsNum) || secondsNum <= 0) {
        return '00:00'
    }

    let hours: number | string = Math.floor(secondsNum / 3600)
    hours = hours < 10 ? '0' + hours.toFixed(0) : hours

    let minutes: number | string = Math.floor(secondsNum / 60)
    minutes = minutes < 10 ? '0' + minutes.toFixed(0) : minutes

    let seconds: number | string = secondsNum % 60
    seconds = seconds < 10 ? '0' + seconds.toFixed(0) : seconds.toFixed(0)

    return hours + ':' + minutes + ':' + seconds
}