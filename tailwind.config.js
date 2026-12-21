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
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                green: {
                    50: '#C7CBB8',
                    100: '#C7CBB8',
                    200: '#6B7F67',
                    300: '#6B7F67',
                    400: '#3E5A3F',
                    500: '#3E5A3F',
                    600: '#1E3A2E',
                    700: '#1E3A2E',
                    800: '#0F1F17',
                    900: '#0F1F17',
                    950: '#0F1F17',
                },
            },
        },
    },

    plugins: [forms],
};
