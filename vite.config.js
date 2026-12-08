import { resolve } from 'node:path'
import { defineConfig } from 'vite'
import tailwindcss from '@tailwindcss/vite'
import { viteStaticCopy } from 'vite-plugin-static-copy'

export default defineConfig({
	plugins: [
		tailwindcss(),
		viteStaticCopy({
			targets: [
				{ src: 'Resources/Private/Gfx/*.{png,jpg,jpeg,svg}', dest: 'images', rename: { stripBase: true } },
			],
		}),
	],
	publicDir: false,
	build: {
		outDir: 'Resources/Public',
		emptyOutDir: false,
		rollupOptions: {
			input: {
				NewsletterSubscribe: resolve(__dirname, 'Resources/Private/JavaScript/NewsletterSubscribe.js'),
			},
			output: {
				entryFileNames: '[name].js',
				assetFileNames: '[name][extname]',
			},
		},
	},
})
