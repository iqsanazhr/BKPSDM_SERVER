import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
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
                indigo: {
                    50: '#f2f8fc',
                    100: '#e4f1fa',
                    200: '#bfe0f5',
                    300: '#90c9ef',
                    400: '#78bae9',
                    500: '#6cb4e7', // Lighter (Hover)
                    600: '#60ace5', // Primary (#60ace5)
                    700: '#4b97d1', // Darker
                    800: '#3c7cae',
                    900: '#32668e',
                    950: '#204561',
                }
            },
        },
    },

    plugins: [forms],
};
