import { IAssocAny, IAssocString, IAssocType } from '#CommonJs/Types/Associative types'
import { isClient } from '#IoC/App'


export function mapInitialState<Out> (storeName: string, statesToExtract: IAssocString, mapper?: IAssocType<(rawState: IAssocAny) => any>,
                                      defaultValues: IAssocAny = {}): Out
{
    // @ts-ignore
    const parsedState = isClient ? JSON.parse(window?.__INITIAL_STATE__ ?? '{}') as IAssocAny : {}

    const rawState = parsedState?.pinia?.[storeName] || {}

    const mappedState = {}
    for (const [rawName, stateName] of Object.entries(statesToExtract)) {
        if (mapper && mapper[rawName] && rawState[rawName]) {
            mappedState[stateName] = mapper[rawName](rawState[rawName])
        }
        else if (rawState[rawName]) { // if the mapper doesn't exist, use the value as is, e.g. boolean
            mappedState[stateName] = rawState[rawName]
        }
        else { // use default or null
            mappedState[stateName] = defaultValues?.[rawName] ?? null
        }
    }

    return mappedState as Out
}
