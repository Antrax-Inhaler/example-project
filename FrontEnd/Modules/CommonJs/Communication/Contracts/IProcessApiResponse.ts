import { Ref } from 'vue'
import { IApiData } from '#CommonJs/Communication/Contracts/IApiData'
import { IFormMessage } from '#CommonJs/Contracts/IFormMessage'

export type IProcessApiResponseMessage = <Data> (apiResponse: IApiData<Data>) => Ref<IFormMessage>
