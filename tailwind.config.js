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
                brand: {
                    50:  '#f0fdf4',
                    100: '#dcfce7',
                    200: '#bbf7d0',
                    300: '#86efac',
                    400: '#4ade80',
                    500: '#22c55e',
                    600: '#16a34a',
                    700: '#15803d',
                    800: '#166534',
                    900: '#14532d',
                    950: '#052e16',
                },
                dark: {
                    50:  '#0d120d',
                    100: '#0a0f0a',
                    200: '#111911',
                    300: '#0d160d',
                },
            },
            boxShadow: {
                'glow-sm': '0 0 16px rgba(34,197,94,0.3)',
                'glow':    '0 0 24px rgba(34,197,94,0.35)',
                'glow-lg': '0 0 40px rgba(34,197,94,0.45)',
            },
            backgroundImage: {
                'brand-gradient': 'linear-gradient(135deg, #22c55e, #16a34a)',
                'grid-pattern':   "linear-gradient(rgba(34,197,94,0.04) 1px, transparent 1px), linear-gradient(90deg, rgba(34,197,94,0.04) 1px, transparent 1px)",
            },
            backgroundSize: {
                'grid': '50px 50px',
            },
            animation: {
                'fade-in':     'fadeIn 0.6s ease both',
                'fade-in-up':  'fadeInUp 0.7s ease both',
                'pulse-dot':   'pulseDot 2s infinite',
                'float':       'float 6s ease-in-out infinite',
            },
            keyframes: {
                fadeIn:    { from: { opacity: '0' },                       to: { opacity: '1' } },
                fadeInUp:  { from: { opacity: '0', transform: 'translateY(16px)' }, to: { opacity: '1', transform: 'translateY(0)' } },
                pulseDot:  { '0%,100%': { opacity: '1', transform: 'scale(1)' }, '50%': { opacity: '0.4', transform: 'scale(1.4)' } },
                float:     { '0%,100%': { transform: 'translateY(0)' },    '50%': { transform: 'translateY(-10px)' } },
            },
        },
    },

    plugins: [forms],
};
