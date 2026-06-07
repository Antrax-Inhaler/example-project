export function replaceVariableInString (str: string, variable: string, value): string
{
    const valueAsString: string = (typeof value === 'string' || value instanceof String || value === null) ? value : value.toString()

    return str.replace('{' + variable + '}', valueAsString)
}

export function parseCookies (request)
{
    const list = {}
    const cookieHeader = request.headers?.cookie
    if (!cookieHeader) return list

    cookieHeader.split(';').forEach(function (cookie) {
        // eslint-disable-next-line prefer-const
        let [ name, ...rest] = cookie.split('=')
        name = name?.trim()
        if (!name) return
        const value = rest.join('=').trim()
        if (!value) return
        list[name] = decodeURIComponent(value)
    })

    return list
}

/**
 * Returns hash code of a string
  * https://werxltd.com/wp/2010/05/13/javascript-implementation-of-javas-string-hashcode-method/
 */
export function hashCode (value: string): number
{
    let hash = 0
    if (value.length === 0) return hash

    for (let i = 0; i < value.length; i++) {
        const char = value.charCodeAt(i)
        hash = (hash << 5) - hash + char
        hash |= 0
    }

    return hash
}
