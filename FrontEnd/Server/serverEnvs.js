/* eslint-disable no-undef */
import { loadEnv } from 'vite'
import yargs from 'yargs'
import { hideBin } from 'yargs/helpers'

export default () => {
    const args = yargs(hideBin(process.argv)).argv
    process.env = { ...process.env, ...loadEnv(args.mode ?? 'dev', process.cwd()) }

    const env = (process.env.VITE_ENVIRONMENT_NAME ?? 'production').trim()
    process.env.NODE_ENV = env
    const isProduction = !env.includes('development')

    return {
        env,
        tag: args.tag,
        isProduction,
        base: process.env.BASE || '/',
        port: process.env.VITE_APP_PORT || 8088,
        appUrl: process.env.VITE_APP_URL,
        host: process.env.VITE_APP_HOST
    }
}
