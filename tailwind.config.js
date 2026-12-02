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
            },
            colors: {
                navy: {
                    50: '#f2f6fb',
                    100: '#e4ebf6',
                    200: '#c8d8ec',
                    300: '#9fbadc',
                    400: '#6f95c6',
                    500: '#4d74ae',
                    600: '#3b5b91',
                    700: '#314a76',
                    800: '#2a3f62',
                    900: '#1b2c47',
                    950: '#0b1729',
                },
            },
            boxShadow: {
                soft: '0 1px 2px 0 rgb(15 23 42 / 0.04), 0 10px 30px -16px rgb(15 23 42 / 0.16)',
                card: '0 1px 3px 0 rgb(15 23 42 / 0.06), 0 18px 40px -20px rgb(15 23 42 / 0.22)',
            },
            keyframes: {
                'fade-up': {
                    '0%': { opacity: '0', transform: 'translateY(8px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
            },
            animation: {
                'fade-up': 'fade-up 0.35s ease-out both',
            },
        },
    },

    plugins: [forms],
};
