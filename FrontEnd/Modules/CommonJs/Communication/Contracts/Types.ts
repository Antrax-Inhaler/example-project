// @rawState If rawState is undefined, then fetch the data from API, otherwise, map the data in this variable
// @cookies must be sent on the server side, otherwise Auth is not working
import { IApiData } from '#CommonJs/Communication/Contracts/IApiData'
import { IAssocAny } from '#CommonJs/Types/Associative types'

export declare type IFetchAsyncData = <Data = IAssocAny>(...args: any[]) => Promise<IApiData<Data>>
