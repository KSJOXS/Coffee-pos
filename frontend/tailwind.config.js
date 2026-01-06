/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./index.html",
        "./src/**/*.{vue,js,ts,jsx,tsx}", // <--- ຕ້ອງມີແຖວນີ້ເພື່ອໃຫ້ມັນອ່ານຟາຍ .vue ຂອງທ່ານ
    ],
    theme: {
        extend: {
            fontFamily: {
                lao: ['Noto Sans Lao', 'sans-serif'],
            },
        },
    },
    plugins: [],
}