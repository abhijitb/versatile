const js = require( '@eslint/js' );
const globals = require( 'globals' );

module.exports = [
    {
        ignores: [ 'node_modules/**', 'assets/js/dist/**', 'build/**' ],
    },
    {
        files: [ 'assets/js/src/**/*.js' ],
        languageOptions: {
            ecmaVersion: 'latest',
            sourceType: 'module',
            globals: {
                ...globals.browser,
                ...globals.jquery,
                wp: 'readonly',
                jQuery: 'readonly',
                $: 'readonly',
            },
        },
        rules: {
            ...js.configs.recommended.rules,
            indent: [ 'error', 4 ],
            'linebreak-style': [ 'error', 'unix' ],
            quotes: [ 'error', 'single' ],
            semi: [ 'error', 'always' ],
            'no-unused-vars': 'warn',
            'no-console': 'warn',
            'no-undef': 'error',
        },
    },
];
