<template>
  <div class="app-container">
    <component :is="layout">
      <router-view />
    </component>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { useRoute } from 'vue-router'

// Import ທຸກ Layout ທີ່ໃຊ້ໃນລະບົບ
import AuthLayout from '@/layouts/AuthLayout.vue'
import AdminLayout from '@/layouts/AdminLayout.vue'
import UserLayout from '@/layouts/UserLayout.vue'
import CustomerLayout from '@/layouts/CustomerLayout.vue'

const route = useRoute()

/**
 * 🛠️ Logic ການຕັດສິນໃຈເລືອກ Layout
 * ເພື່ອແຍກ Sidebar ຂອງ Staff ແລະ Customer ອອກຈາກກັນຢ່າງເດັດຂາດ
 */
const layout = computed(() => {
  // 1. ກວດສອບໜ້າ Login ຫຼື ໜ້າທີ່ຕ້ອງການ Layout ແບບ Auth (ບໍ່ມີ Sidebar)
  if (route.meta.layout === 'AuthLayout') return AuthLayout

  // 2. ກວດສອບໜ້າ Admin (ມີ Sidebar ສີຟ້າເຂັ້ມ)
  if (route.meta.layout === 'AdminLayout') return AdminLayout

  // 3. 🚀 ກວດສອບໜ້າ Customer (ສຳລັບລູກຄ້າສະແກນສັ່ງ)
  // ຖ້າ path ຂຶ້ນຕົ້ນດ້ວຍ /order ໃຫ້ໃຊ້ CustomerLayout ທັນທີ 
  // ເພື່ອບໍ່ໃຫ້ມັນຫຼຸດໄປຫາ UserLayout ທີ່ມີ Sidebar ຂອງ Staff
  if (route.path.startsWith('/order')) {
    return CustomerLayout
  }

  // 4. Default Layout: ໃຊ້ສຳລັບ Staff / Cashier / Dashboard ທົ່ວໄປ
  return UserLayout
})
</script>

<style>
/* --------------------------------------------------
   🎨 ຮັກສາ Style ເດີມຂອງທ່ານ (Modern & Clean)
   -------------------------------------------------- */
:root {
  --bg-color: #f8fafc;
  /* ສີພື້ນຫຼັງສີຟ້າອ່ອນໆແບບ Modern */
  font-family: 'Noto Sans Lao', sans-serif;
}

html,
body {
  margin: 0 !important;
  padding: 0 !important;
  width: 100vw !important;
  min-height: 100vh !important;
  background-color: var(--bg-color) !important;
  color: #1e293b !important;
  /* ສີຕົວໜັງສືເຂັ້ມເພື່ອໃຫ້ອ່ານງ່າຍ */
  overflow-x: hidden;
  /* ປ້ອງກັນການເລື່ອນອອກທາງຂ້າງ */
}

#app {
  width: 100% !important;
  max-width: none !important;
  margin: 0 !important;
  padding: 0 !important;
  display: block !important;
  text-align: left !important;
}

.app-container {
  width: 100%;
  min-height: 100vh;
}

/* ລ້າງຄ່າ Box-Sizing ເພື່ອໃຫ້ການຄິດໄລ່ Width/Height ບໍ່ຜິດພ້ຽນ */
* {
  box-sizing: border-box;
}

/* ປັບແຕ່ງ Scrollbar ໃຫ້ເບິ່ງງາມຂຶ້ນ (Optional) */
::-webkit-scrollbar {
  width: 6px;
}

::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 10px;
}
</style>