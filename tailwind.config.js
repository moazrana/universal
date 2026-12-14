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
                // Letterhead red — primary brand accent, matched to the
                // Universal Scientific Supply Company logo (#D92B25 = 600).
                brand: {
                    50: '#FEF3F2',
                    100: '#FEE4E2',
                    200: '#FECDCA',
                    300: '#FCA5A0',
                    400: '#F6706A',
                    500: '#EC4239',
                    600: '#D92B25',
                    700: '#B6211C',
                    800: '#961F1B',
                    900: '#7C201D',
                    950: '#440C0A',
                },
                // Sage green — secondary accent for stock/success/eco cues,
                // kept apart from the amber restricted-item warning color.
                sage: {
                    50: '#F4F7F1',
                    100: '#E5EDDD',
                    200: '#CCDDBC',
                    300: '#A9C692',
                    400: '#82A868',
                    500: '#628C4B',
                    600: '#4C6F3A',
                    700: '#3D5830',
                    800: '#33482A',
                    900: '#2C3D25',
                },
                // Warm neutrals (stone-based) used in place of default gray
                // across the storefront so surfaces read warm, not clinical.
                ink: {
                    50: '#FAF9F7',
                    100: '#F3F1ED',
                    200: '#E7E2DA',
                    300: '#D3CBBE',
                    400: '#A99E8C',
                    500: '#82786A',
                    600: '#635A4E',
                    700: '#4C453C',
                    800: '#37322B',
                    900: '#24211C',
                    950: '#161410',
                },
            },
            boxShadow: {
                warm: '0 1px 2px 0 rgb(36 33 28 / 0.04), 0 2px 8px -2px rgb(36 33 28 / 0.08)',
                'warm-lg': '0 8px 24px -4px rgb(36 33 28 / 0.12), 0 2px 8px -2px rgb(36 33 28 / 0.06)',
            },
        },
    },

    plugins: [forms],
};
