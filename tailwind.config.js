import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            colors: {
                background: '#fbf9f4',
                surface: '#fbf9f4',
                'surface-container-lowest': '#ffffff',
                'surface-container-low': '#f5f3ee',
                'surface-container': '#f0eee9',
                'surface-container-high': '#eae8e3',
                'surface-variant': '#e4e2dd',
                'on-surface': '#1b1c19',
                'on-surface-variant': '#43474c',
                primary: '#021625',
                'primary-container': '#172b3a',
                'on-primary': '#ffffff',
                'on-primary-container': '#7e93a5',
                secondary: '#b5242e',
                'on-secondary': '#ffffff',
                'secondary-container': '#fe5a5c',
                'on-secondary-container': '#60000d',
                tertiary: '#00190e',
                'tertiary-fixed': '#94f6c4',
                'on-tertiary-fixed-variant': '#005236',
                outline: '#73777c',
                'outline-variant': '#c3c7cc',
            },
            fontFamily: {
                sans: ['Plus Jakarta Sans', 'Figtree', ...defaultTheme.fontFamily.sans],
                headline: ['Newsreader', 'Georgia', 'serif'],
            },
            spacing: {
                'space-xs': '0.25rem',
                'space-sm': '0.5rem',
                'space-md': '1rem',
                'space-lg': '1.5rem',
                'space-xl': '2.5rem',
                margin: '2.5rem',
                'margin-mobile': '1rem',
            },
            borderRadius: {
                DEFAULT: '0.125rem',
                lg: '0.25rem',
                xl: '0.5rem',
            },
        },
    },

    plugins: [forms],
};
