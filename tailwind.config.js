import defaultTheme from "tailwindcss/defaultTheme";
import forms from "@tailwindcss/forms";

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/views/**/*.blade.php",
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ["Inter", ...defaultTheme.fontFamily.sans],
                serif: ["Playfair Display", ...defaultTheme.fontFamily.serif],
            },
            colors: {
                // Couleurs principales de la maquette
                primary: {
                    50: "#fdf8ee",
                    100: "#f9edcc",
                    200: "#f3d896",
                    300: "#ecbe5a",
                    400: "#e6a830",
                    500: "#d4891a", // Orange doré principal
                    600: "#b86e14",
                    700: "#975410",
                    800: "#7a4110",
                    900: "#643612",
                },
                brun: {
                    50: "#f7f3ee",
                    100: "#ede3d4",
                    200: "#dcc6a8",
                    300: "#c8a478",
                    400: "#b6854f",
                    500: "#a06c38", // Brun chaud
                    600: "#885730",
                    700: "#6e4428",
                    800: "#5a3720",
                    900: "#3d2512", // Brun foncé (fond footer)
                },
                creme: {
                    50: "#fefefc",
                    100: "#fdfaf4", // Fond principal crème
                    200: "#faf3e4",
                    300: "#f5e8cc",
                    400: "#edd9aa",
                    500: "#e4c882",
                },
                beige: {
                    100: "#f8f3eb", // Fond sections alternées
                    200: "#f0e6d3",
                    300: "#e5d4b8",
                    400: "#d4bc94",
                },
            },
            animation: {
                "fade-in": "fadeIn 0.6s ease-out",
                "slide-up": "slideUp 0.5s ease-out",
            },
            keyframes: {
                fadeIn: {
                    "0%": { opacity: "0" },
                    "100%": { opacity: "1" },
                },
                slideUp: {
                    "0%": { opacity: "0", transform: "translateY(20px)" },
                    "100%": { opacity: "1", transform: "translateY(0)" },
                },
            },
        },
    },

    plugins: [forms],
};
