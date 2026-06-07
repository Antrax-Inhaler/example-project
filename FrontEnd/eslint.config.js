import { fixupPluginRules } from '@eslint/compat'
import eslint from '@eslint/js'
import cssPlugin from 'eslint-plugin-css'
import simpleImportSort from 'eslint-plugin-simple-import-sort'
import pluginVue from 'eslint-plugin-vue'
import tseslint from 'typescript-eslint'

export default [
    eslint.configs.recommended,
    ...tseslint.configs.recommended,
    ...pluginVue.configs['flat/recommended'],

    {
        languageOptions: {
            ecmaVersion: 'latest',
            sourceType: 'module',
        },
    },

    {
        files: ['**/*.vue'],

        rules: {
            'vue/html-indent': ['error', 2, {
                attribute: 1,
                baseIndent: 1,
                closeBracket: 0,
                alignAttributesVertically: true,
                ignores: [],
            }],

            'vue/no-lone-template': ['error', {
                ignoreAccessible: false,
            }],

            'vue/html-self-closing': ['error', {
                html: {
                    void: 'never',
                    normal: 'never',
                    component: 'always',
                },

                svg: 'always',
                math: 'always',
            }],

            'vue/max-attributes-per-line': ['error', {
                singleline: {
                    max: 4,
                },

                multiline: {
                    max: 2,
                },
            }],

            'vue/html-closing-bracket-spacing': 'off',
            'vue/multi-word-component-names': 'off',
            'vue/no-v-html': 'off',
            'vue/singleline-html-element-content-newline': 'off',
        }
    },

    {
        plugins: {
            css: fixupPluginRules(cssPlugin),
            'simple-import-sort': simpleImportSort,
        },

        rules: {
            quotes: [2, 'single', 'avoid-escape'],
            semi: ['error', 'never'],

            'no-multi-spaces': ['error', {
                ignoreEOLComments: false,
            }],

            'no-multiple-empty-lines': ['error', {
                max: 2,
                maxEOF: 1,
            }],

            'object-curly-spacing': ['error', 'always'],
            'import/no-unresolved': 'off',
            'no-prototype-builtins': 'off',

            'comma-spacing': ['error', {
                before: false,
                after: true,
            }],

            'keyword-spacing': ['error', {
                before: true,
            }],

            'space-before-blocks': ['error', {
                functions: 'always',
                keywords: 'always',
                classes: 'always',
            }],

            'space-infix-ops': 'error',

            'key-spacing': ['error', {
                beforeColon: false,
                afterColon: true,
            }],

            'arrow-spacing': 'error',
            'block-spacing': 'error',

            'space-before-function-paren': ['error', {
                anonymous: 'always',
                named: 'always',
                asyncArrow: 'always',
            }],


            'simple-import-sort/exports': 'error',
            'simple-import-sort/imports': ['error', {
                groups: [['^\\u0000', '^@?\\w', '^[^.]', '^\\.']],
            }],

            'padding-line-between-statements': ['error', {
                blankLine: 'always',
                prev: 'function',
                next: '*',
            }, {
                blankLine: 'always',
                prev: '*',
                next: 'return',
            }],

            '@typescript-eslint/no-explicit-any': 'off',
            '@typescript-eslint/ban-ts-comment': 'off',
            '@typescript-eslint/no-inferrable-types': 'off',


            'css/no-length-zero-unit': ['error', {
                ignoreCustomProperties: false,
            }],
        }
    },
]

