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
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['Syne', 'Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                midnight: {
                    50: '#f0f1f5',
                    100: '#d9dce6',
                    200: '#b3b9cd',
                    300: '#8d96b4',
                    400: '#67739b',
                    500: '#4a5578',
                    600: '#3a4260',
                    700: '#2a3048',
                    800: '#1a1e30',
                    900: '#0d0f18',
                    950: '#06070c',
                },
                electric: {
                    50: '#eef8ff',
                    100: '#d9eeff',
                    200: '#bce2ff',
                    300: '#8ed0ff',
                    400: '#59b4ff',
                    500: '#3391ff',
                    600: '#1b6ff5',
                    700: '#1459e1',
                    800: '#1749b6',
                    900: '#193f8f',
                    950: '#142857',
                },
                coral: {
                    50: '#fff1f1',
                    100: '#ffe1e1',
                    200: '#ffc7c7',
                    300: '#ffa0a0',
                    400: '#ff6b6b',
                    500: '#f83b3b',
                    600: '#e51d1d',
                    700: '#c11414',
                    800: '#a01414',
                    900: '#841818',
                    950: '#480707',
                },
            },
        },
    },

    plugins: [forms],
};
