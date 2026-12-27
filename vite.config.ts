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
    build: {
        sourcemap: "hidden",
        rollupOptions: {
            output: {
                assetFileNames({ names }) {
                    const name = names[0] ?? "";
                    const filename = "[name]-[hash][extname]";

                    if ((/\.(woff2?|ttf|otf|eot)$/i).test(name)) {
                        return `fonts/${filename}`;
                    }

                    return `assets/${filename}`;
                },
            },
        },
    },
}));
