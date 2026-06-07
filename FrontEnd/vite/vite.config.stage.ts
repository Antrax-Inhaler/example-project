import { nodeResolve } from '@rollup/plugin-node-resolve'
import vue from '@vitejs/plugin-vue'
import vueJsx from '@vitejs/plugin-vue-jsx'
import path from 'path'
import AutoImport from 'unplugin-auto-import/vite'
import { ElementPlusResolver } from 'unplugin-vue-components/resolvers'
import Components from 'unplugin-vue-components/vite'
import { UserConfig } from 'vite'
import svgLoader from 'vite-svg-loader'
import Uuid from '../Build/plugins/UuId'
import getEnvs from '../Config/envs'

const env = getEnvs()

const plugins = [
    nodeResolve(),
    svgLoader(),
    Uuid(),
    vueJsx(),
    vue(),
    AutoImport({
        resolvers: [ElementPlusResolver({ importStyle: 'sass' } )],
    }),
    Components({
        resolvers: [
            ElementPlusResolver({ importStyle: 'sass' }),
        ],
    }),
]

const config: UserConfig = {
    root: path.resolve(__dirname, '../'),

    mode: env.isProduction ? 'production' : 'development',

    // @ts-ignore
    plugins,

    clearScreen: false,

    resolve: {
        alias: {
            '#Static': env.cwd + '/Static',
            '#Icons': env.cwd + '/Static/icons',
            '#SCSS': env.cwd + '/scss',
            '#Bootstrap': env.cwd + '/scss/Bootstrap 5',
            '#ThemeAdmin': env.cwd + '/scss/Theme Minton',
            '#ThemePublic': env.cwd + '/scss/Theme EduAdmin',
            '#': env.cwd + '/',
            '#Store': env.cwd + '/App/Store',
            '#Modules': env.cwd + '/Modules',
            '#Pages': env.cwd + '/Modules/PublicPages',
            '#Core': env.cwd + '/Modules/CommonJs/App core',
            '#IoC': env.cwd + '/App/IoC',
            '#CommonJs': env.cwd + '/Modules/CommonJs',
            '#CommonVue': env.cwd + '/Modules/CommonVue',
            '#Config': env.cwd + '/Config',
        },
    },

    css: {
        preprocessorOptions: {
            scss: {
                api: 'modern-compiler',
                additionalData: '$cdnFolder: \'' + env.publicCdn + '\';',
                silenceDeprecations: ['mixed-decls', 'color-functions', 'global-builtin', 'import'],
            },
        },
    },

    ssr: {
        noExternal: ['element-plus']
    },

    optimizeDeps: { include: [] },

    build: {
        rollupOptions: {
            input: {
                index: path.resolve(__dirname, '../Server/index.html'),
                public: path.resolve(__dirname, '../scss/Public/Public.scss'),
                profile: path.resolve(__dirname, '../scss/Profile/Profile.scss'),
                admin: path.resolve(__dirname, '../scss/Admin/Admin.scss'),
            },

             treeshake: env.isProduction && !env.isServerBuild,

            output: {
                entryFileNames: `[name]-${env.tag}.js`,
                chunkFileNames: `[name]-${env.tag}.js`,
                assetFileNames: `[name]-${env.tag}.[ext]`,
            },
        },

        sourcemap: true,

        minify: false,

        manifest: true,
    },
}

export default config
