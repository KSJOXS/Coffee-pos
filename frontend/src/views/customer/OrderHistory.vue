<template>
    <div class="order-history lao-char">
        <div class="mb-8">
            <h1 class="text-2xl font-black text-slate-800">⏳ ປະຫວັດການສັ່ງຂອງຂ້ອຍ</h1>
            <p class="text-slate-500">ຕິດຕາມສະຖານະອາຫານ ແລະ ເຄື່ອງດື່ມຂອງທ່ານ</p>
        </div>

        <div class="space-y-4">
            <div v-for="order in orders" :key="order.id"
                class="bg-white p-6 rounded-[2rem] shadow-sm border border-slate-100">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <span class="text-xs font-black uppercase tracking-widest text-slate-400">Order ID</span>
                        <p class="font-bold text-slate-800">#{{ order.id }}</p>
                    </div>
                    <div :class="statusBadge(order.status)">
                        {{ order.statusText }}
                    </div>
                </div>

                <div class="space-y-2 border-t border-dashed border-slate-100 pt-4">
                    <div v-for="item in order.items" :key="item.name" class="flex justify-between text-sm">
                        <span class="text-slate-600 font-bold">{{ item.qty }}x {{ item.name }}</span>
                        <span class="font-black text-slate-800">{{ formatCurrency(item.price) }}</span>
                    </div>
                </div>

                <div class="flex justify-between items-center mt-6 pt-4 border-t border-slate-50">
                    <span class="font-black text-slate-400 text-sm">ລວມທັງໝົດ</span>
                    <span class="text-xl font-black text-indigo-600">{{ formatCurrency(order.total) }}</span>
                </div>
            </div>

            <div v-if="orders.length === 0"
                class="text-center py-20 bg-white rounded-[2rem] border-2 border-dashed border-slate-100">
                <p class="text-4xl mb-4">🏜️</p>
                <p class="text-slate-400 font-bold text-lg">ທ່ານຍັງບໍ່ມີລາຍການສັ່ງເທື່ອ</p>
                <router-link to="/order"
                    class="mt-4 inline-block text-indigo-600 font-black underline">ກັບໄປໜ້າເມນູ</router-link>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue'

const orders = ref([
    {
        id: 'CS-8892',
        status: 'cooking',
        statusText: 'ກຳລັງປຸງແຕ່ງ',
        total: 53000,
        items: [
            { name: 'Iced Latte', qty: 1, price: 25000 },
            { name: 'Matcha Latte', qty: 1, price: 28000 }
        ]
    }
])

const statusBadge = (status) => {
    const base = 'px-4 py-1 rounded-full text-[10px] font-black uppercase '
    if (status === 'cooking') return base + 'bg-amber-100 text-amber-600'
    if (status === 'served') return base + 'bg-green-100 text-green-600'
    return base + 'bg-slate-100 text-slate-600'
}

const formatCurrency = (n) => n.toLocaleString() + ' ₭'
</script>

<style scoped>
.lao-char {
    font-family: 'Noto Sans Lao', sans-serif;
}
</style>