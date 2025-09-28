/** @type {import('tailwindcss').Config} */
export default {
  darkMode: 'class', // Habilita modo noturno via classe 'dark'
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
    "./storage/framework/views/*.php",
  ],
  theme: {
    extend: {
      fontFamily: {
        'sans': ['Inter', 'ui-sans-serif', 'system-ui'],
        'display': ['Poppins', 'ui-sans-serif', 'system-ui'],
      },
      colors: {
        'fa-azul': '#0051a0',
        'fa-amarelo': '#ffe000',
        'fa-verde': '#006c31',
        'fa-cinza-fundo': '#f5f5f5',
        'fa-preto': '#222222',
        primary: {
          50: '#eff6ff',
          100: '#dbeafe',
          200: '#bfdbfe',
          300: '#93c5fd',
          400: '#60a5fa',
          500: '#0051a0',
          600: '#004080',
          700: '#003060',
          800: '#002040',
          900: '#001020',
        },
        success: {
          500: '#006c31',
        },
        warning: {
          500: '#ffe000',
        },
      },
    },
  },
  plugins: [],
}