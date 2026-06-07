import { IAssocAny } from '#CommonJs/Types/Associative types'

const singletons: IAssocAny[] = []

export function singleton<T = any> (classdef, className: string, ...dependencies) : T
{
    if (!(className in singletons)) {
        singletons[className] = new classdef(...dependencies)
    }

    return singletons[className] as T
}

