<template>
    <AppLayout>
        <div class="p-6 bg-[#f8fafc] min-h-screen lao-char">
            <button @click="$router.back()"
                class="mb-6 flex items-center gap-2 text-indigo-600 font-bold hover:underline">
                ⬅️ ກັບຄືນໄປໜ້າລາຍການ
            </button>

            <div class="bg-white shadow-sm border-2 border-slate-100 overflow-hidden">

                <div class="p-8 bg-indigo-600 text-white">
                    <h1 class="text-2xl font-black">ລາຍລະອຽດບິນເລກທີ #{{ $route.params.id }}</h1>
                    <p class="opacity-80 font-bold">ຂໍ້ມູນການສັ່ງຊື້ ແລະ ລາຍການສິນຄ້າ</p>
                </div>

                <div class="p-8">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="text-slate-400 text-xs uppercase font-black border-b-2 border-slate-50">
                                <th class="py-4">ລາຍການສິນຄ້າ</th>
                                <th class="py-4 text-center">ຈຳນວນ</th>
                                <th class="py-4 text-right">ລາຄາລວມ</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            <tr>
                                <td class="py-5 font-black text-slate-800 tracking-tight">Americano Hot</td>
                                <td class="py-5 text-center font-bold text-slate-600">x 2</td>
                                <td class="py-5 text-right font-black text-indigo-600">50,000 ກີບ</td>
                            </tr>
                            <tr>
                                <td class="py-5 font-black text-slate-800 tracking-tight">Croissant</td>
                                <td class="py-5 text-center font-bold text-slate-600">x 1</td>
                                <td class="py-5 text-right font-black text-indigo-600">35,000 ກີບ</td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="mt-8 pt-8 border-t-2 border-slate-50 flex justify-between items-center">
                        <div class="text-slate-400 font-black uppercase text-sm">ຍອດລວມສຸດທິ</div>
                        <div class="text-4xl font-[1000] text-slate-900">85,000 ກີບ</div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { useRoute } from 'vue-router'
const route = useRoute()

// ໃນອະນາຄົດທ່ານສາມາດເພີ່ມ logic ດຶງຂໍ້ມູນ API ຢູ່ບ່ອນນີ້
// const orderId = route.params.id
</script>

<style scoped>
/* ຟອນລາວ */
.lao-char {
    font-family: 'Noto Sans Lao', sans-serif;
}

/* ຖ້າຕ້ອງການໃຫ້ຕາຕະລາງມີເສັ້ນຂອບຕື່ມ ສາມາດເພີ່ມ style ນີ້ໄດ້ */
table th,
table td {
    border-radius: 0 !important;
    /* ປ້ອງກັນບໍ່ໃຫ້ມີຂອບກົມແຝງ */
}
</style>