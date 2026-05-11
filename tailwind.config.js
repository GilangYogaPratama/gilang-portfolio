/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {
            colors: {
                japanese: {
                    red: '#E10600',
                    black: '#1A1A1A',
                    gray: '#F5F5F5',
                    white: '#FFFFFF',
                },
            },
            fontFamily: {
                sans: ['Outfit', 'Inter', 'sans-serif'],
                mono: ['JetBrains Mono', 'monospace'],
                serif: ['Playfair Display', 'serif'],
                japanese: ['Noto Sans JP', 'sans-serif'],
            },
            letterSpacing: {
                tighter: '-0.05em',
                tight: '-0.025em',
                normal: '0',
                wide: '0.025em',
                wider: '0.05em',
                widest: '0.1em',
                editorial: '0.2em',
            },
        },
    },
    plugins: [],
};
