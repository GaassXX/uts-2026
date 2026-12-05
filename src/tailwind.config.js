/** @type {import('tailwindcss').Config} */
const defaultTheme = require("tailwindcss/defaultTheme");

export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./app/Filament/**/*.php",
        "./resources/views/filament/**/*.blade.php",
        "./vendor/filament/**/*.blade.php",
    ],
    darkMode: "class",
    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                body: ['Inter', ...defaultTheme.fontFamily.sans],
                heading: ['Inter', ...defaultTheme.fontFamily.sans],
                handwriting: ['Caveat', 'cursive'],
            },
            colors: {
                // Obsidian Deep Dark Canvas & Surfaces (ala faliq-portfolio)
                canvas: '#07070a',
                surface: {
                    DEFAULT: '#0f0f15',
                    subtle: '#12121a',
                    card: '#14141c',
                    hover: '#1a1a24',
                    border: 'rgba(255, 255, 255, 0.08)',
                    'border-hover': 'rgba(255, 255, 255, 0.16)',
                },
                // Refined, Elegant Accent
                accent: {
                    DEFAULT: '#6366f1', // Indigo/Violet
                    hover: '#4f46e5',
                    muted: 'rgba(99, 102, 241, 0.12)',
                    light: '#a5b4fc',
                },
                handwritten: '#c4b5fd', // Soft lavender for Caveat notes
            },
            animation: {
                'marquee': 'marquee 25s linear infinite',
                'marquee-reverse': 'marquee-reverse 25s linear infinite',
                'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                'spin-slow': 'spin 12s linear infinite',
            },
            keyframes: {
                marquee: {
                    '0%': { transform: 'translateX(0%)' },
                    '100%': { transform: 'translateX(-50%)' },
                },
                'marquee-reverse': {
                    '0%': { transform: 'translateX(-50%)' },
                    '100%': { transform: 'translateX(0%)' },
                },
            },
        },
    },
    plugins: [
        require("@tailwindcss/forms"),
        require("@tailwindcss/typography"),
    ],
}
