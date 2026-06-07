import { parse, stringify } from 'devalue'

export function deserializeState (state: string) {
    try {
        return parse(state || '[{}]')
    }
    catch (error) {
        console.error('[Entry] On state deserialization -', error, state)

        return {}
    }
}


export function serializeState (state: any) {
    try {
        state = stringify(state || {})
            // 1. Duplicate the escape char (\) for already escaped characters (e.g. \n or \").
            .replace(/\\/g, String.raw`\\`)
            // 2. Escape existing single quotes to allow wrapping the whole thing in '...'.
            // Because we are doing the JSON.stringify ourselves (i.e., we're not taking a JSON string as a parameter, in
            // which case we wouldn't know if there is redundant escaping), it's safe to use a regular expression for this.
            .replace(/'/g, String.raw`\'`)

        // Wrap the serialized JSON in quotes so that it's parsed
        // by the browser as a string for better performance.
        return `'${state}'`
    }
    catch (error) {
        console.error('[Entry] On state serialization -', error, state)

        return '[{}]'
    }
}
