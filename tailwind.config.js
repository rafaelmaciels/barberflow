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
        'electric-blue': '#0057ff',
        'dark-bg': '#121212',
        'dark-card': '#1e1e1e',
      },
    },
  },
  plugins: [],
}
