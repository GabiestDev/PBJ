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
        primary: {
          DEFAULT: '#01204c',
          light: '#0d3b7a',
          dark: '#001533',
        },
        text: {
          DEFAULT: '#1f2937',
          light: '#4b5563',
        },
        background: {
          DEFAULT: '#ffffff',
          container: '#ffffff',
        }
      },
      fontFamily: {
        sans: ['Inter', 'system-ui', 'sans-serif'],
      },
    },
  },
  plugins: [],
}