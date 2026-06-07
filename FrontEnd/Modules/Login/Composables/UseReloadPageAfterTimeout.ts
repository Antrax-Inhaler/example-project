import { IAssocAny } from '#CommonJs/Types/Associative types'
import { prepareUrlParameters } from '#CommonJs/Utils/UrlUtils'

export function useReloadPageAfterTimeout ()
{
    function reloadPageAfterTimeout (timeout = 1500, redirectHome = false, queries: IAssocAny = {}) {
        const timer = setTimeout(() => {
            clearTimeout(timer)
            const urlParams = prepareUrlParameters(queries)

            if (redirectHome) {
                window.location.assign(window.location.origin + urlParams)
            }
            else {
                window.location.assign(window.location.origin + window.location.pathname + urlParams)
            }

        }, timeout)
    }

    return { reloadPageAfterTimeout }
}
