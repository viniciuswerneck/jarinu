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
                brand: {
                    50: '#f2f7f6',
                    100: '#dfecea',
                    200: '#c0d9d5',
                    300: '#96bfba',
                    400: '#6ba09b',
                    500: '#4f8581',
                    600: '#3e6b69',
                    700: '#345756',
                    800: '#2c4747',
                    900: '#283c3c',
                    950: '#132222',
                },
            },
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
