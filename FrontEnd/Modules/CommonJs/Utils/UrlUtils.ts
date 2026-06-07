import { galleryUrl } from '#IoC/App'

export function prepareUrlParameters (params: any): string
{
    let paramsString = ''

    if (typeof params === 'object') {
        paramsString = '?'

        for (const pn in params) {
            paramsString += pn + '=' + params[pn] + '&'
        }
        paramsString = paramsString.substring(0, paramsString.length - 1) //remove tail &
    }

    return paramsString
}

export function getImageThumbnailUrl (pathForUrl: string, fileNameForUrl: string): string
{
    return galleryUrl(pathForUrl + '/' + fileNameForUrl.replace(/-*([^-]+)$/, '.$1'))
}
