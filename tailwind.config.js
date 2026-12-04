import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/**
 * FINORA design tokens.
 *
 * The `blue` scale is intentionally mapped to the emerald/teal brand accent so
 * every existing utility class keeps working while the whole product moves to
 * the navy + white + teal identity. Semantic scales stay untouched:
 * emerald = money in, amber = money out, rose = danger.
 */
const brand = {
    50: '#effcf9',
    100: '#c9f7ee',
    200: '#96efdf',
    300: '#5ee2cd',
    400: '#2dcdb7',
    500: '#14b8a6',
    600: '#0d9488',
    700: '#0f766e',
    800: '#115e59',
    900: '#134e4a',
    950: '#042f2e',
};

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
                display: ['"Plus Jakarta Sans"', 'Inter', ...defaultTheme.fontFamily.sans],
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
                blue: brand,
                brand,
            },
            boxShadow: {
                soft: '0 1px 2px 0 rgb(15 23 42 / 0.04), 0 10px 30px -16px rgb(15 23 42 / 0.16)',
                card: '0 1px 3px 0 rgb(15 23 42 / 0.06), 0 18px 40px -20px rgb(15 23 42 / 0.22)',
                lift: '0 2px 4px 0 rgb(15 23 42 / 0.04), 0 28px 60px -28px rgb(15 23 42 / 0.28)',
                glow: '0 0 0 1px rgb(20 184 166 / 0.14), 0 18px 42px -20px rgb(13 148 136 / 0.55)',
                'glow-emerald': '0 0 0 1px rgb(16 185 129 / 0.16), 0 18px 42px -20px rgb(16 185 129 / 0.5)',
                inset: 'inset 0 1px 0 0 rgb(255 255 255 / 0.08)',
            },
            borderRadius: {
                '4xl': '2rem',
                '5xl': '2.5rem',
            },
            keyframes: {
                'fade-up': {
                    '0%': { opacity: '0', transform: 'translateY(8px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                'fade-in': {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                'float-slow': {
                    '0%, 100%': { transform: 'translateY(0)' },
                    '50%': { transform: 'translateY(-10px)' },
                },
                aurora: {
                    '0%, 100%': { transform: 'translate3d(0, 0, 0) scale(1)', opacity: '0.55' },
                    '50%': { transform: 'translate3d(3%, -4%, 0) scale(1.08)', opacity: '0.85' },
                },
                shine: {
                    '0%': { transform: 'translateX(-140%)' },
                    '100%': { transform: 'translateX(140%)' },
                },
            },
            animation: {
                'fade-up': 'fade-up 0.35s ease-out both',
                'fade-in': 'fade-in 0.5s ease-out both',
                'float-slow': 'float-slow 7s ease-in-out infinite',
                aurora: 'aurora 14s ease-in-out infinite',
                shine: 'shine 2.8s ease-in-out infinite',
            },
        },
    },

    plugins: [forms],
};
