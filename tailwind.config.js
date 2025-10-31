/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ["./**/*.{html,htm,php,js,ts}"],
  theme: {
    extend: {
      colors: {
        primary: "#F65A11",
        secondary: "#6A6D69",
        body: "#1C1C1C",
      },
      fontFamily: {
        sans: ["Open Sans", "ui-sans-serif", "system-ui", "sans-serif"],
      },
      spacing: {
        50: "50px",
      },
      fontSize: {
        sm: "10px",
      },
    },
  },
  plugins: [],
  darkMode: 'class',
};
