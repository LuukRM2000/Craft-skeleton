import eslintConfigVue from '@23g/eslint-config-vue';
export default [
    {
        languageOptions: {
            globals: {
                definePage: 'readonly',
                google: 'readonly',
            },
        },
    },
    ...eslintConfigVue(),
];
