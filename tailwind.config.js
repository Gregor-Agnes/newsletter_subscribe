module.exports = {
	content: [
		"./Resources/Private/**/*.{html,js}"
	],
	theme: {
		extend: {
		},
		fontFamily: {
			'sans': ["Open Sans","Helvetica Neue","Arial","sans-serif"]
		}
	},
	plugins: [
		require('@tailwindcss/forms')({
      strategy: 'class', // only generate classes
    }),
	],
}
