import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            // Charte graphique du ministère (fictif) — tokens du template
            colors: {
                'primary': '#6B1A2E',
                'on-primary': '#FFFFFF',
                'primary-deep': '#400013',
                'on-primary-deep': '#FFFFFF',
                'primary-hover': '#7D283B',
                'primary-container': '#FFECED',
                'on-primary-container': '#400013',
                'gold': '#C9A227',
                'on-gold': '#241A00',
                'gold-light': '#ECC246',
                'gold-soft': '#FFEFCE',
                'on-gold-soft': '#3D2E00',
                'gold-text': '#755B00',
                'surface': '#FAF6EF',
                'on-surface': '#1C1C18',
                'surface-card': '#FFFFFF',
                'on-surface-card': '#1C1C18',
                'surface-muted': '#F4F0E9',
                'on-surface-muted': '#484742',
                'outline': '#C9C6C0',
                'outline-subtle': '#E6E2DB',
                'success': '#165133',
                'on-success': '#FFFFFF',
                'error': '#BA1A1A',
                'on-error': '#FFFFFF',
            },
            borderRadius: {
                'sm': '6px',
                'DEFAULT': '10px',
                'md': '14px',
                'lg': '20px',
                'xl': '28px',
                'full': '9999px',
            },
            spacing: {
                'gutter-xs': '4px',
                'gutter-sm': '8px',
                'gutter-md': '16px',
                'gutter-lg': '24px',
                'gutter-xl': '32px',
                'section-sm': '48px',
                'section-lg': '80px',
                'page-margin': '24px',
            },
            fontFamily: {
                'display': ['"Playfair Display"', ...defaultTheme.fontFamily.serif],
                'headline': ['"Playfair Display"', ...defaultTheme.fontFamily.serif],
                'title': ['"Playfair Display"', ...defaultTheme.fontFamily.serif],
                'body': ['Inter', ...defaultTheme.fontFamily.sans],
                'label': ['Inter', ...defaultTheme.fontFamily.sans],
            },
            fontSize: {
                'display-xl': ['60px', { lineHeight: '68px', letterSpacing: '-1px', fontWeight: '700' }],
                'display-xl-mobile': ['32px', { lineHeight: '38px', letterSpacing: '-0.5px', fontWeight: '700' }],
                'display-lg': ['44px', { lineHeight: '52px', letterSpacing: '-0.5px', fontWeight: '700' }],
                'display-lg-mobile': ['28px', { lineHeight: '34px', letterSpacing: '-0.25px', fontWeight: '700' }],
                'headline-lg': ['32px', { lineHeight: '40px', letterSpacing: '-0.25px', fontWeight: '600' }],
                'headline-md': ['24px', { lineHeight: '32px', letterSpacing: '0px', fontWeight: '600' }],
                'title-md': ['20px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '600' }],
                'body-lg': ['18px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '400' }],
                'body-md': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '400' }],
                'body-sm': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
                'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0.25px', fontWeight: '600' }],
                'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.5px', fontWeight: '600' }],
            },
            transitionDuration: {
                'state-change': '200ms',
                'surface-enter': '500ms',
                'card-hover': '350ms',
            },
            transitionTimingFunction: {
                'state-change': 'cubic-bezier(0.22, 1, 0.36, 1)',
                'surface-enter': 'cubic-bezier(0.16, 1, 0.3, 1)',
                'card-hover': 'cubic-bezier(0.22, 1, 0.36, 1)',
            },
        },
    },

    plugins: [forms],
};
