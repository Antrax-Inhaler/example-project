import { loadEnv } from 'vite'
import yargs from 'yargs'
import { hideBin } from 'yargs/helpers'

export default () => {
    const args = yargs(hideBin(process.argv)).argv

    process.env = { ...process.env, ...loadEnv(args.mode || 'prod', process.cwd()) }

    const env = (process.env.VITE_ENVIRONMENT_NAME ?? 'production').trim()
    const isProduction = !env.includes('development')
    process.env.NODE_ENV = env

    return {
        env,
        cwd: process.cwd(),
        isProduction,
        tag: process.env.npm_config_tag || args.tag || 'x0.0.0',
        port: process.env.VITE_APP_PORT || 8088,
        base: process.env.BASE || '/',
        appUrl: process.env.VITE_APP_URL || 'https://example-project.net',
        isServerBuild: (process.env.npm_lifecycle_event ?? '').includes(':server'),
        publicCdn: process.env.VITE_PUBLIC_CDN || process.env.VITE_APP_URL || 'https://example-project.net',
        splitVendorChunks: process.env.VITE_SPLIT_VENDOR_CHUNKS === 'true',
        analyzeBundle: process.env.VITE_ANALYZE_BUNDLE === 'true',
    }
}
