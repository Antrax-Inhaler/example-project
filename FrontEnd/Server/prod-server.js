import chalk from 'chalk'
import compression from 'compression'
import express from 'express'
import fs from 'fs'
import path from 'node:path'
import sirv from 'sirv'
import fontAwesome from './font-awesome.js'
import getEnv from './serverEnvs.js'

(async () => {
    const serverEnv = getEnv()
    const server = express()

    const cssFiles = {
        admin: `/css/admin-${serverEnv.tag}.css`,
        profile: `/css/profile-${serverEnv.tag}.css`,
        public: `/css/public-${serverEnv.tag}.css`
    }

    server.use(compression())
    server.use(serverEnv.base, sirv('./dist/client', { extensions: [] }))
    server.use('/css', sirv('./dist/client', { extensions: [] }))
    server.use('/fonts', express.static('Static/fonts'))
    server.use('/assets', express.static('Static/assets'))
    server.use('/icons', express.static('Static/icons'))
    server.use('/fa-fonts', express.static('Static/fa-fonts'))

    // 1. Read index.html
    let indexHtml = fs.readFileSync(path.resolve('./dist/client/Server/index.html'), 'utf-8')
    indexHtml = indexHtml.replace('{{meta.version}}', serverEnv.tag.replace(/^[sp]/, ''))

    // The manifest is required for preloading assets - currently not ready in render() function
    // const manifest = await import('../dist/server/.vite/manifest.json', { assert: { type: 'json' } })
    const { render } = await import(`../dist/server/ServerEntry-${serverEnv.tag}.js`)

    // Serve HTML
    server.use(/.*/, async (request, res) => {
        try {
            const url = request.originalUrl
            let template = indexHtml // original html has to be used for each query, we cnanot modify indexHtml

            const staticAssetExtensions = /\.(css|css.map|js|jpg|jpeg|png|gif|svg|ico|woff|woff2|ttf|eot)$/i
            if (staticAssetExtensions.test(url)) {
                res.status(404).send('File not found')

                return
            }

            let appCssFilePath
            if (url.startsWith('/admin')) {
                appCssFilePath = cssFiles.admin
                template = template.replace('<!-- fa-icons -->', fontAwesome)
            }
            else if (url.startsWith('/my-profile')) {
                appCssFilePath = cssFiles.profile
                template = template.replace('<!-- fa-icons -->', fontAwesome)
            }
            else {
                appCssFilePath = cssFiles.public
            }

            template = indexHtml.replace('<!-- css-links -->', `<link rel="stylesheet" href="${appCssFilePath}">`)


            const { html: appHtml, headers, head, initialState } = await render(request, serverEnv)

            // Inject the app-rendered HTML into the template.
            const html = template
                .replace('<!--headTags-->', head.headTags)
                .replace('<!--bodyTags-->', head.bodyTags)
                .replace('<!--app-state-->', `window.__INITIAL_STATE__=${initialState}`)
                .replace('<!--app-html-->', appHtml)

            res.status(200).set({ ...headers, 'Content-Type': 'text/html' }).send(html)
        } catch (e) {
            res.status(500).end(e.stack)
        }
    })

    server.listen(serverEnv.port, () => {
        console.log(chalk.green('Express status: ') + chalk.greenBright('Running'))
        console.log(chalk.green('example-project.net App listening on: ') + chalk.yellow(`${serverEnv.appUrl}:${serverEnv.port}`))
    })
})()
