export function withoutSuffix (string: string, suffix: string) {
    return string.endsWith(suffix) ? string.slice(0, -1 * suffix.length) : string
}
