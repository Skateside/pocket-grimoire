import { defineConfig } from "vite";
import Symfony from "@symfony/reprise/vite";

export default defineConfig(({ command }) => ({
    input: {
        main: "./assets/js/main.js",
        main_css: "./assets/scss/main.scss",
        sheet: "./assets/js/sheet.js",
        sheet_css: "./assets/scss/sheet.scss",
        dialog: "./assets/js/dialog.js",
        dialog_css: "./assets/scss/dialog.scss",
    },
    plugins: [
        Symfony({
            outputPath: "public/build", 
            copy: [
                {
                    from: "assets/fonts",
                    to: "fonts",
                    hash: false,
                },
                {
                    from: "assets/img",
                    to: "img",
                    hash: false,
                },
                {
                    from: "assets/data/compiled",
                    to: "data",
                },
            ],
            integrity: {
                enabled: command === "build",
                algorithms: ["sha384"],
            },
        }),
    ],
}));
