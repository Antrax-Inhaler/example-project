import { IAssocAny } from '#CommonJs/Types/Associative types'
import { IApiData } from '../Contracts/IApiData'
import { IFetchAsyncData } from '../Contracts/Types'

export declare function GetAsyncData<Data = IAssocAny> (fetcher: IFetchAsyncData, args: any[]) : Promise<IApiData<Data>>;
