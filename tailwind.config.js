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
              'corporate-blue': '#00AFF0',
              'tosca-green': '#035B71',
              'accent-yellow': '#FFFF00',
              'dark-gray': '#333333',
              'primary-blue': '#0078AA',
                'accent-blue': '#3AB4F2',
                'light-gray': '#F6F6F6',
            },
            keyframes: {
                'fade-in-down': {
                    '0%': { opacity: '0', transform: 'translateY(-20px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                'fade-in-up': {
                    '0%': { opacity: '0', transform: 'translateY(20px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
            },
            animation: {
                'fade-in-down': 'fade-in-down 0.6s ease-out both',
                'fade-in-up': 'fade-in-up 0.6s ease-out both',
            }
        },
    },

    plugins: [forms],
};
