import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Instrument Sans', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: {
                    DEFAULT: '#0d395c',
                    50: '#f0f4f8',
                    100: '#d9e2ea',
                    200: '#b3c6d5',
                    300: '#8ca9c0',
                    400: '#668cab',
                    500: '#0d395c', // Base
                    600: '#0a2e4a',
                    700: '#082238',
                    800: '#051725',
                    900: '#030b13',
                }
            }
        },
    },
    plugins: [],
};
