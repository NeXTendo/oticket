import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

// Resolved by `php artisan dev:serve` at startup; falls back to localhost
// for plain `npm run dev` sessions where LAN access isn't needed.
const lanHost = process.env.VITE_APP_HOST || 'localhost';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        host: '0.0.0.0',
        port: 5175,
        strictPort: true,
        cors: true,
        origin: `http://${lanHost}:5175`,
        hmr: {
            host: lanHost,
            clientPort: 5175,
        },
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
}
)
