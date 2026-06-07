import chalk from 'chalk'
import { exec } from 'child_process'
import chokidar from 'chokidar'

const scssToWatch = './Server/Styles/admin.scss:./.dev/admin.css'
                   + ' ./Server/Styles/public.scss:./.dev/public.css'
                   + ' ./Server/Styles/profile.scss:./.dev/profile.css'


export function startScssCompilators () {
    console.log(chalk.yellow(' --- Starting scss compiling --- '))

    return new Promise((resolve, reject) => {
        exec('sass ' + scssToWatch, (error) => {
            if (error) {
                console.error(`exec error: ${error}`)
                reject(error)

                return
            }

            console.log(chalk.green('   SCSS compiled'))
            startWatchers()
            resolve()
        })
    })
}

function runScss () {
    exec('sass ' + scssToWatch, (error) => {
        if (error) {
            console.error(`exec error: ${error}`)
        }
    })
}

function startWatchers () {
    console.log(chalk.yellow(' --- Starting SCSS watchers --- '))
    console.log(chalk.green('   Watchers Ready'))

    const watcher = chokidar.watch('scss', {
        ignoreInitial: true,
        awaitWriteFinish: true,
        ignorePermissionErrors: true,
        depth: 99,
        persistent: true,
        cwd: '.',

        ignored: (path, stats) => stats?.isFile() && !path.endsWith('.scss'),
    })

    // Event listeners
    watcher
        .on('change', path => {
            console.log(`File ${path} has been changed. Compiling.`)
            runScss()
        })
        .on('add', path => {
            console.log(`File ${path} has been added. Compiling.`)
            runScss()
        })
        .on('error', error => console.log(`Watcher error: ${error}`))
}
