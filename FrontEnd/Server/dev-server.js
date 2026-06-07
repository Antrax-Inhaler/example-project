import { createDevServer } from './create-dev-server.js'
import getServerEnvs from './serverEnvs.js'
import { startScssCompilators } from './Styles/scss-watch.js'

async function startApp () {
    const serverEnv = getServerEnvs()

    await startScssCompilators()
    await createDevServer(serverEnv)
}

startApp()
