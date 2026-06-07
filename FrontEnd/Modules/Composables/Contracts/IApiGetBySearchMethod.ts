import { IApiData } from '#CommonJs/Communication/Contracts/IApiData'
import { IAssocAny } from '#CommonJs/Types/Associative types'

export type IApiGetBySearchMethod<M> = (keywords: string, params: IAssocAny) => Promise<IApiData<M[]>>
