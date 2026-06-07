import { Exception } from '#IoC/Exceptions/Exception'
import IApplication from './Contracts/IApplication'

declare let window

export class Application implements IApplication
{
    public static app
    private _appUrl: string
    private _locale: string
    private _cdnLink: string
    private _apiLink: string
    private _ssrApiLink: string

    private _vueApp


    constructor ({ appUrl, apiLink, locale, cdnLink })
    {
        this._appUrl = appUrl //web url
        this._apiLink = apiLink
        this._ssrApiLink = apiLink.replace('https:', 'http:')
        this._locale = locale
        this._cdnLink = cdnLink
    }

    getLocale (): string
    {
        return this._locale
    }


    getAppUrl (): string
    {
        return this._appUrl
    }


    getApiLink (isSSR: boolean = false): string
    {
        return isSSR ? this._ssrApiLink : this._apiLink
    }


    getCdnLink (): string
    {
        return this._cdnLink
    }


    getCdnResource ($resource): string
    {
        return this._cdnLink + '/' + $resource
    }

    get meta () {
        if (typeof window === 'undefined') {
            return {}
        }

        // TODO: replace with definition of globalThis
        return (window as any).meta ?? {}
    }

    get vueApp ()
    {
        if (!this._vueApp) {
            throw new Exception('VueApp not defined', '8809')
        }

        return this._vueApp
    }


    setVueApp (app)
    {
        this._vueApp = app
    }
}
