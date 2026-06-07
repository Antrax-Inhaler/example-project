export function formatNumber (num: number|string, decimals: number = 0, hundredSeparator: string = ''): string
{
    let sanitizedNum: number

    // cast num to number to sanitize non-numerical values
    if (typeof(num) == 'string') 
        sanitizedNum = parseFloat(num)
    else 
        sanitizedNum = num

    // should be a valid number
    if (isNaN(sanitizedNum)) return ''

    // cast back sanitized number to string and split into whole and decimal (if applicable) numbers
    const wholeAndDec = sanitizedNum.toString().split('.')

    // Format whole number by adding separator (eg comma) if present
    let formattedNumber = wholeAndDec[0].replace(/\B(?=(\d{3})+(?!\d))/g, hundredSeparator)

    // append decimal (if present)
    if (wholeAndDec.length == 2) {
        formattedNumber += parseFloat(0 + '.' + wholeAndDec[1]).toFixed(decimals).substring(1)
    } else {
        formattedNumber += parseFloat('0').toFixed(decimals).substring(1)
    }

    return formattedNumber
}