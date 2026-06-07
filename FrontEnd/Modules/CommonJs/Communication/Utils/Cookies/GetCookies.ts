export function getCookie (cookies: string | string[], name: string): string | null
{
    const cookieArray = Array.isArray(cookies) ? cookies : [cookies]

    for (const cookie of cookieArray) {
        const value = `; ${cookie}`
        const parts = value.split(`; ${name}=`)

        if (parts.length === 2) {
            return parts.pop()?.split(';')?.shift() ?? null
        }
    }

    return null
}
