/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./index.html",
    "./src/**/*.{vue,js,ts,jsx,tsx}",
  ],
  theme: {
    extend: {
      colors: {
        primary: {
          DEFAULT: '#7c2d36',
          light: '#9a3a45',
          dark: '#5a1f27',
        },
        accent: '#d4a574',
      },
    },
  },
  plugins: [],
}
