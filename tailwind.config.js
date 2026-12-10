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
                // Charte graphique du ministère (fictif)
                bordeaux: {
                    50:  '#fbf1f3',
                    100: '#f6e0e5',
                    500: '#9b2c45',
                    600: '#7f1f37',
                    700: '#6b1a2f',
                    800: '#561526',
                    900: '#3f0f1c',
                },
                or: {
                    100: '#faf1d9',
                    400: '#d9b45a',
                    500: '#c9a13b',
                    600: '#a8832a',
                },
                creme: '#fbf8f2',
            },
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                serif: ['"Playfair Display"', ...defaultTheme.fontFamily.serif],
            },
        },
    },

    plugins: [forms],
};