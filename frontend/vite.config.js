import { fileURLToPath, URL } from 'node:url'
import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'

export default defineConfig({
    plugins: [vue()],
    resolve: {
        alias: {
            '@': fileURLToPath(new URL('./src', import.meta.url))
        }
    },
    // 🚀 ເພີ່ມສ່ວນນີ້ເຂົ້າໄປ
    server: {
        host: '0.0.0.0', // ອະນຸຍາດໃຫ້ເຂົ້າເຖິງຜ່ານ Network (IP ແທ້)
        port: 5173,      // ກວດເບິ່ງວ່າ port ຕົງກັບທີ່ທ່ານໃຊ້ບໍ່
        strictPort: true // ຖ້າ port 5173 ບໍ່ວ່າງ ໃຫ້ແຈ້ງ Error ເລີຍ (ບໍ່ໃຫ້ປ່ຽນໄປ port ອື່ນເອງ)
    }
})