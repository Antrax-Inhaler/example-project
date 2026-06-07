import fs from 'fs'
import { PurgeCSS } from 'purgecss'

async function runPurge () {
    const purgeCSSResults = await new PurgeCSS().purge({
        css: ['dist/client/**/*.css'],

        // todo add folders
        content: ['Server/index.html', 'Modules/**/*.vue', '**/.jsx'],

        safelist: {
            standard: [],
            deep: [
                /-(leave|enter|appear)(|-(to|from|active))$/,
                /^(?!(|.*?:)cursor-move).+-move$/,
                /^router-link(|-exact)-active$/, /data-v-.*/
            ],
            greedy: []
        },

        output: 'dist/client/',

        defaultExtractor (content) {
            const contentWithoutStyleBlocks = content.replace(/<style[^]+?<\/style>/gi, '')

            return contentWithoutStyleBlocks.match(/[A-Za-z0-9-_/:]*[A-Za-z0-9-_/]+/g) || []
        },
    })

    purgeCSSResults.forEach(( { css, file }) => {
        fs.writeFileSync(file, css)

        console.log('File: [' + file + '] purged and saved')
    })

    console.log('CSS Files purged: ' + purgeCSSResults.length)
}

console.log('Starting purging ....')
runPurge()
