import { Application } from '#Core/Application'

export { useAppstore } from '#Store'

const appUrl = import.meta.env.VITE_APP_URL
const apiLink = import.meta.env.VITE_API_URL
const locale = 'en_US'
const cdnLink = import.meta.env.VITE_PUBLIC_CDN


export const staticUrl = (path: string) => cdnLink + '/assets/' + path
export const galleryUrl = (path: string) => (cdnLink + '/gallery-files/' + path)
export const userPublicUrl = (path: string) => cdnLink + '/user/' + path
export const isClient = !import.meta.env.SSR
export const isServer = import.meta.env.SSR


export const app = new Application({
    appUrl, apiLink, locale, cdnLink
})

