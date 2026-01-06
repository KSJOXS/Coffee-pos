import { createApp } from 'vue'
import { createPinia } from 'pinia'
import App from './App.vue'
import router from './router'

// Import Styles (ກວດສອບ Path ໃຫ້ຖືກຕ້ອງ)
import './assets/main.css'
import './style.css'

// 1. ສ້າງ App Instance
const app = createApp(App)

// 2. ສ້າງ Pinia Instance
const pinia = createPinia()

// 3. ຕິດຕັ້ງ Pinia ກ່ອນ (⚠️ ສຳຄັນຫຼາຍ: ຕ້ອງຕິດຕັ້ງ Pinia ກ່ອນ Router 
// ເພື່ອໃຫ້ Navigation Guard ໃນ Router ສາມາດເອີ້ນໃຊ້ AuthStore ໄດ້ໂດຍບໍ່ເກີດ Error)
app.use(pinia)

// 4. ຕິດຕັ້ງ Router ຕາມຫຼັງ
app.use(router)

// 5. Mount ແອັບເຂົ້າກັບ DOM
app.mount('#app')