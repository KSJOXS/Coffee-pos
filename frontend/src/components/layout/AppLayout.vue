<template>
    <div class="flex min-h-screen bg-gray-50 lao-font text-render-fix">

        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
            <main class="flex-1 relative overflow-y-auto focus:outline-none py-6 px-4 sm:px-6 lg:px-8 lao-text">
                <slot />
            </main>
        </div>

    </div>
</template>

<script setup>
// ບໍ່ຈຳເປັນຕ້ອງມີ navLinks ແລ້ວ ເພາະເຮົາຈະໃຊ້ Sidebar ແທນ
</script>

<style scoped>
.lao-font {
    font-family: 'Noto Sans Lao', sans-serif;
}

/* ປັບແຕ່ງເພື່ອໃຫ້ຕົວໜັງສືລາວສະແດງຜົນງາມຂຶ້ນ */
.text-render-fix {
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}
</style>