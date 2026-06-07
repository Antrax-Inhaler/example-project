export default interface IApplication
{
    getLocale(): string

    getAppUrl(): string

    getCdnLink(): string

    getCdnResource($resource): string

    setVueApp(app): void
}
