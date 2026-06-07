import { IApiData } from '#CommonJs/Communication/Contracts/IApiData'
import { IAssocAny } from '#CommonJs/Types/Associative types'

export type ILoadPaginatedModels<M> = (params: IAssocAny) => Promise<IApiData<M[]>>
