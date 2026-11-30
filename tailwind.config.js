import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    future: {
        hoverOnlyWhenSupported: true,
    },

    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './app/Support/**/*.php',
    ],

    theme: {
        extend: {
            colors: {
                brand: {
                    50: '#eef8f1',
                    100: '#d6efdd',
                    200: '#ade0bf',
                    300: '#7fcb9b',
                    400: '#4fb076',
                    500: '#2e9a5f',
                    600: '#23864f',
                    700: '#1f7a4d',
                    800: '#196340',
                    900: '#154f34',
                    950: '#0b2c1d',
                },
                sun: {
                    50: '#fef9ec',
                    100: '#fdefc9',
                    200: '#fadd8f',
                    300: '#f7c655',
                    400: '#f2b33d',
                    500: '#e8921a',
                    600: '#cc6f12',
                    700: '#a94f13',
                    800: '#8a3e16',
                    900: '#723415',
                },
                clay: {
                    50: '#fdf4f0',
                    100: '#fbe6dd',
                    200: '#f6c9b6',
                    300: '#efa585',
                    400: '#e67d56',
                    500: '#d9643a',
                    600: '#c34d2b',
                    700: '#a23d25',
                    800: '#853425',
                    900: '#6d2e23',
                },
                cream: {
                    DEFAULT: '#fbf8f1',
                    100: '#f6f0e2',
                    200: '#ede3cc',
                },
            },
            transitionTimingFunction: {
                'out-strong': 'cubic-bezier(0.23, 1, 0.32, 1)',
            },
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                display: ['Fraunces', 'Georgia', ...defaultTheme.fontFamily.serif],
            },
        },
    },

    plugins: [forms],
};
