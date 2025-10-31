const defaultTheme = require('tailwindcss/defaultTheme');

/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
    "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
  ],
  theme: {
    extend: {
        fontFamily: {
            sans: ['Nunito', ...defaultTheme.fontFamily.sans],
            poppins: ['Poppins', 'sans-serif']
        },
        colors: {
            'primary': '#4E65C6',
            'secondary': '#EAB642',
            'light': '#fffdfe',
            'success': '#4DAB5B',
            'subtle-light': '#FFFBFB',
            'dark': '#3F3E47',
        },
        keyframes: {
            'fade-in-down': {
                '0%': {
                    opacity: '0',
                    transform: 'translateY(-20px)'
                },
                '100%': {
                    opacity: '1',
                    transform: 'translateY(0)'
                },
            }
        },
        animation: {
            'fade-in-down': 'fade-in-down 0.5s ease-out'
        }
    },
  },
  plugins: [],
}
