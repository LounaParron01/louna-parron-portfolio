/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./**/*.php",
    "./**/*.{js,jsx,ts,tsx}",
    "./src/**/*.{js,jsx,ts,tsx}",
  ],
  theme: {
    screens: {
      xs: "37.5rem",
      sm: "640px",
      md: "768px",
      lg: "1024px",
      xl: "1280px",
      desktop: "1512px",
      "2xl": "1536px",
    },
    extend: {
      colors: {
        dark: "#0F0D0F",
        cream: "#EEEDE7",
        grey: "#9D9B98",
      },
    },
  },
  plugins: [],
};