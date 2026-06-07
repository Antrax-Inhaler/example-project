import chalk from 'chalk'
import express from 'express'
import fs from 'fs'
import path from 'path'
import { fileURLToPath } from 'url'
import { createServer as createViteServer } from 'vite'
import fontAwesome from './font-awesome.js'

const __dirname = path.dirname(fileURLToPath(import.meta.url))


export async function createDevServer (serverEnv) {
    console.log(chalk.blue(' --- Starting Express server --- '))

    const server = express()

    // Create Vite server in middleware mode and configure the app type as
    // 'custom', disabling Vite's own HTML serving logic so parent server
    // can take control
    const vite = await createViteServer({
        configFile: `vite/vite.config.${serverEnv.env}.ts`,
        server: { middlewareMode: true },
        appType: 'custom'
    })

    // Use vite's connect instance as middleware. If you use your own
    // express router (express.Router()), you should use router.use
    // When the server restarts (for example after the user modifies
    // vite.config.js), `vite.middlewares` is still going to be the same
    // reference (with a new internal stack of Vite and plugin-injected
    // middlewares. The following is valid even after restarts.
    server.use(vite.middlewares)
    server.use('/assets', express.static('Static/assets'))
    server.use('/css', express.static('Static/css'))
    server.use('/fonts', express.static('Static/fonts'))
    server.use('/icons', express.static('Static/icons'))
    server.use('/fa-fonts', express.static('Static/fa-fonts'))

    // 1. Read index.html
    let indexHtml = fs.readFileSync(
        path.resolve(__dirname, 'index.html'),
        'utf-8',
    )
    indexHtml = indexHtml.replace('{{meta.version}}', 'dev')

    server.use(/.*/, async (req, res, next) => {
        const url = req.originalUrl

        try {
            // 2. Apply Vite HTML transforms. This injects the Vite HMR client,
            //    and also applies HTML transforms from Vite plugins
            let template = await vite.transformIndexHtml(url, indexHtml)

            const staticAssetExtensions = /\.(css|css.map|js|jpg|jpeg|png|gif|svg|ico|woff|woff2|ttf|eot)$/i
            if (staticAssetExtensions.test(url)) {
                res.status(404).send('File not found')

                return
            }

            let appCssFilePath
            if (url.startsWith('/admin')) {
                appCssFilePath = '../.dev/admin.css'
                template = template.replace('<!-- fa-icons -->', fontAwesome)
            }
            else if (url.startsWith('/my-profile')) {
                appCssFilePath = '../.dev/profile.css'
                template = template.replace('<!-- fa-icons -->', fontAwesome)
            }
            else {
                appCssFilePath = '../.dev/public.css'
            }

            const appCSS = fs.readFileSync(path.resolve(__dirname, appCssFilePath), 'utf8')
            template = template.replace('<!-- app-styles -->', `<style>${appCSS}</style>`)

            // 3. Load the server entry. ssrLoadModule automatically transforms
            //    ESM source code to be usable in Node.js! There is no bundling
            //    required, and provides efficient invalidation similar to HMR.
            const { render } = await vite.ssrLoadModule('./App/Entry/ServerEntry.ts')

            // 4. render the app HTML. This assumes entry-server.js's exported
            //     `render` function calls appropriate framework Entry APIs,
            //    e.g. ReactDOMServer.renderToString()
            const { html: appHtml, headers, head, initialState } = await render(req, serverEnv)

            // 5. Inject the app-rendered HTML into the template.
            const html = template
                .replace('<!--headTags-->', head.headTags)
                .replace('<!--bodyTags-->', head.bodyTags)
                .replace('<!--app-state-->', `window.__INITIAL_STATE__=${initialState}`)
                .replace('<!--app-html-->', appHtml)

            // 6. Send the rendered HTML back.
            res.status(200).set({ ...headers, 'Content-Type': 'text/html' }).end(html)
        } catch (e) {
            // If an error is caught, let Vite fix the stack trace so it maps back
            // to your actual source code.
            vite.ssrFixStacktrace(e)
            next(e)
        }
    })

    server.listen(8088, () => {
        console.log(' ')
        console.log(chalk.green('Express status: ') + chalk.greenBright('Running'))
        console.log(' ')
        console.log(chalk.gray('example-project.net Express server listening on: ') + chalk.yellow(`${serverEnv.appUrl}:${serverEnv.port}`))
        console.log(chalk.green('Open the app on: ') + chalk.yellow(`${serverEnv.appUrl}`))
    })
}
