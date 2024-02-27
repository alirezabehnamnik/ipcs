/** @type {import('tailwindcss').Config} */
module.exports = {
    darkMode: 'class',
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./node_modules/flowbite/**/*.js"
    ],
    theme: {
        extend: {
            scale: {
                '300': '3',
            }
        },
    },
    plugins: [
        require('flowbite/plugin')
    ],
}
