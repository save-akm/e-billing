/** @type {import('tailwindcss').Config} */
module.exports = {
    content: ["./src/**/*.{html,js,php}", "./index.php", "./pages/**/*.php", "./includes/**/*.php"],
    theme: {
        screens:{
        'sm': '640px',
        'md': '960px',
        'lg': '1440px',
        'xl': '1600px',
        '2xl': '1920px',
        '4xl': '2560px', 
        '5xl': '3840px',
        'xxl': {'min': '1930px'},
        },
        container: {
        center: true,
        padding: "2rem",
        screens: {
            "2xl": "1400px",
        },
        },
        extend: {
            colors: {
                'color-main': 'var(--color-main)',
                'blue-secondary': 'var(--color-1)',
                'blue-primary': 'var(--color-2)',
                'color-button-clear': 'var(--color-button-clear)',
                'color-button-clear-hover': 'var(--color-button-clear-hover)',
                'color-button': 'var(--color-button)',
                'color-button-hover': 'var(--color-button-hover)',
                'color-success': 'var(--color-success)',
                'color-success-hover': 'var(--color-success-hover)',
                'color-warning': 'var(--color-warning)',
                'color-error': 'var(--color-error)',
                'color-blue-gray': 'var(--color-blue-gray)',
                'color-blue-gray-2': 'var(--color-blue-gray-2)',
                'color-WHT-Header': 'var(--color-WHT-Header)',
                'color-WHT-even': 'var(--color-WHT-even)',
                'button-confirm': 'var(--button-confirm)',
                'button-confirm-hover': 'var(--button-confirm-hover)',
                'button-cancel': 'var(--button-cancel)',
                'button-cancel-hover': 'var(--button-cancel-hover)',
            },
        },
    },
    plugins: [require("daisyui")],
    daisyui: {
        themes: ["light", "dark"],
    },
}
