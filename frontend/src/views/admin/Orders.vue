<template>
    <AppLayout>
        <div class="p-6 bg-[#f8fafc] min-h-screen lao-char text-slate-900">
            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-8 gap-6">
                <div>
                    <h1 class="text-3xl font-[900] text-slate-800 tracking-tight flex items-center gap-3">
                        <div class="p-2.5 bg-indigo-600 text-white rounded-lg shadow-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        ລາຍການບິນທັງໝົດ
                    </h1>
                    <p class="text-slate-500 mt-1 text-base font-medium ml-1">ລະບົບຈັດການ ແລະ ກວດສອບລາຍຮັບຈາກການຂາຍ</p>
                </div>

                <div class="flex items-center gap-3 w-full lg:w-auto">
                    <button @click="fetchOrders" :disabled="loading"
                        class="flex-1 lg:flex-none flex items-center justify-center gap-2 px-5 py-3 bg-white border-2 border-slate-200 text-slate-700 rounded-xl hover:border-indigo-400 hover:bg-indigo-50 transition-all active:scale-95 disabled:opacity-50 font-bold">
                        <span :class="{ 'animate-spin': loading }">🔄</span> ໂຫຼດໃໝ່
                    </button>
                    <router-link to="/admin/pos"
                        class="flex-1 lg:flex-none flex items-center justify-center gap-2 px-6 py-3 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition-all shadow-md active:scale-95 font-[900] text-lg">
                        + ສ້າງບິນໃໝ່
                    </router-link>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div v-for="(stat, i) in statsItems" :key="i"
                    class="bg-white p-6 rounded-2xl shadow-sm border-2 border-slate-100 flex items-center gap-5 transition-all hover:shadow-md hover:border-indigo-200">
                    <div :class="`w-14 h-14 ${stat.iconBg} ${stat.iconColor} rounded-xl flex items-center justify-center text-2xl shadow-inner`"
                        v-html="stat.icon"></div>
                    <div>
                        <p class="text-xs font-black text-slate-400 uppercase tracking-widest">{{ stat.label }}</p>
                        <h3 class="text-2xl font-[900] text-slate-800 mt-0.5">{{ stat.value }}</h3>
                    </div>
                </div>
            </div>

            <div
                class="bg-white p-5 rounded-2xl border-2 border-slate-100 shadow-sm mb-6 flex flex-col md:flex-row gap-4 items-center">
                <div class="relative flex-1 w-full">
                    <span class="absolute left-5 top-1/2 -translate-y-1/2 text-slate-400 text-lg">🔍</span>
                    <input v-model="searchQuery" type="text" placeholder="ຄົ້ນຫາເລກບິນ ຫຼື ຊື່ລູກຄ້າ..."
                        class="w-full pl-12 pr-5 py-3.5 bg-slate-50 border-2 border-slate-100 rounded-xl focus:ring-0 focus:border-indigo-500 outline-none transition-all placeholder:text-slate-400 font-bold text-slate-700" />
                </div>
                <div class="w-full md:w-64">
                    <select v-model="statusFilter"
                        class="w-full px-5 py-3.5 bg-slate-50 border-2 border-slate-100 rounded-xl focus:border-indigo-500 outline-none cursor-pointer font-black text-slate-700 appearance-none shadow-sm">
                        <option value="">ສະຖານະທັງໝົດ</option>
                        <option value="completed">ສຳເລັດແລ້ວ ✅</option>
                        <option value="pending">ລໍຖ້າຊຳລະ ⏳</option>
                        <option value="cancelled">ຍົກເລີກ ❌</option>
                    </select>
                </div>
            </div>

            <div class="bg-white border-2 border-slate-200 shadow-sm overflow-hidden ">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b-2 border-slate-200">
                                <th
                                    class="py-5 px-6 text-xs font-black text-slate-500 uppercase tracking-wider border-r border-slate-100">
                                    ເລກບິນ</th>
                                <th
                                    class="py-5 px-6 text-xs font-black text-slate-500 uppercase tracking-wider border-r border-slate-100">
                                    ລູກຄ້າ & ເວລາ</th>
                                <th
                                    class="py-5 px-6 text-xs font-black text-slate-500 uppercase tracking-wider border-r border-slate-100 text-right">
                                    ຍອດລວມ</th>
                                <th
                                    class="py-5 px-6 text-xs font-black text-slate-500 uppercase tracking-wider border-r border-slate-100 text-center">
                                    ສະຖານະ</th>
                                <th
                                    class="py-5 px-6 text-xs font-black text-slate-500 uppercase tracking-wider text-center">
                                    ຈັດການ</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="order in filteredOrders" :key="order.id"
                                class="hover:bg-slate-50/80 transition-colors group">
                                <td class="py-5 px-6 border-r border-slate-50">
                                    <span
                                        class="font-mono font-black text-indigo-700 bg-indigo-50 px-3 py-1.5 rounded-lg border border-indigo-100">
                                        #{{ order.id }}
                                    </span>
                                </td>
                                <td class="py-5 px-6 border-r border-slate-50">
                                    <div class="font-black text-slate-800 text-[16px] leading-tight">{{
                                        order.customer_name || 'ລູກຄ້າທົ່ວໄປ' }}</div>
                                    <div class="text-[12px] text-slate-400 mt-1.5 font-bold">📅 {{
                                        formatDate(order.created_at) }}</div>
                                </td>
                                <td class="py-5 px-6 border-r border-slate-50 text-right">
                                    <div class="font-[900] text-slate-900 text-xl tracking-tight">{{
                                        formatCurrency(order.total_amount) }}</div>
                                </td>
                                <td class="py-5 px-6 border-r border-slate-50 text-center">
                                    <span
                                        :class="[getStatusStyles(order.status), 'px-4 py-1.5 rounded-lg text-[11px] font-[900] border uppercase inline-block min-w-[110px] text-center shadow-sm']">
                                        {{ getStatusText(order.status) }}
                                    </span>
                                </td>
                                <td class="py-5 px-6 text-center">
                                    <div class="flex justify-center gap-2">
                                        <button @click="openOrderDetails(order)"
                                            class="px-4 py-2 bg-indigo-50 text-indigo-600 rounded-xl hover:bg-indigo-600 hover:text-white transition-all font-black text-sm border border-indigo-100">
                                            ເບິ່ງລາຍການ
                                        </button>
                                        <button @click="deleteOrder(order.id)"
                                            class="px-4 py-2 bg-rose-50 text-rose-500 rounded-xl hover:bg-rose-600 hover:text-white transition-all font-black text-sm border border-rose-100">
                                            ລຶບ
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div v-if="selectedOrder"
                class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm">
                <div
                    class="bg-white rounded-[2rem] shadow-2xl w-full max-w-lg overflow-hidden animate-in fade-in zoom-in duration-200">
                    <div
                        class="p-6 border-b border-slate-100 flex justify-between items-center bg-indigo-600 text-white">
                        <div>
                            <h2 class="text-xl font-black">ບິນເລກທີ #{{ selectedOrder.id }}</h2>
                            <p class="text-indigo-100 text-sm font-bold">ລາຍລະອຽດສິນຄ້າທີ່ສັ່ງຊື້</p>
                        </div>
                        <button @click="selectedOrder = null"
                            class="w-10 h-10 flex items-center justify-center rounded-full hover:bg-white/20 text-2xl font-bold">✕</button>
                    </div>

                    <div class="p-6 max-h-[50vh] overflow-y-auto bg-slate-50">
                        <div class="space-y-3">
                            <div v-for="(item, idx) in selectedOrder.items" :key="idx"
                                class="flex justify-between items-center p-4 bg-white rounded-2xl border border-slate-100 shadow-sm">
                                <div class="flex items-center gap-4">
                                    <div
                                        class="w-12 h-12 bg-indigo-50 rounded-xl flex items-center justify-center text-xl">
                                        📦</div>
                                    <div>
                                        <div class="font-black text-slate-800">{{ item.name }}</div>
                                        <div class="text-xs text-slate-500 font-bold">
                                            {{ formatCurrency(item.price) }} x {{ item.qty }}
                                        </div>
                                    </div>
                                </div>
                                <div class="font-black text-indigo-600 text-lg">
                                    {{ formatCurrency(item.price * item.qty) }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="p-8 bg-white border-t border-slate-100">
                        <div class="flex justify-between items-center mb-6">
                            <span class="text-slate-500 font-black uppercase tracking-widest text-sm">ຍອດລວມສຸດທິ</span>
                            <span class="text-3xl font-[1000] text-slate-900">{{
                                formatCurrency(selectedOrder.total_amount) }}</span>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <button @click="selectedOrder = null"
                                class="py-4 bg-slate-100 text-slate-600 rounded-2xl font-black hover:bg-slate-200 transition-all">ປິດ</button>
                            <button @click="printOrder"
                                class="py-4 bg-indigo-600 text-white rounded-2xl font-black hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition-all">ພິມໃບບິນ</button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </AppLayout>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { formatCurrency } from '@/utils/formatters'
import { useRouter } from 'vue-router'
const router = useRouter()
const orders = ref([])
const loading = ref(false)
const searchQuery = ref('')
const statusFilter = ref('')
const selectedOrder = ref(null) // ເກັບຂໍ້ມູນບິນທີ່ຖືກເລືອກເພື່ອສະແດງໃນ Modal

// ຂໍ້ມູນ Mock Data ທີ່ມີລາຍການສິນຄ້າ (Items)
const mockOrders = [
    {
        id: "2025001",
        customer_name: "ທ່ານ ສົມໃຈ ໄຊຍະບູລີ",
        total_amount: 155000,
        status: "completed",
        created_at: "2025-05-10T09:30:00",
        items: [
            { name: "ເບຍລາວ (ໃຫຍ່)", qty: 5, price: 25000 },
            { name: "ນ້ຳດື່ມ (ນ້ອຍ)", qty: 3, price: 10000 }
        ]
    },
    {
        id: "2025002",
        customer_name: "Somsack Developer",
        total_amount: 45000,
        status: "pending",
        created_at: "2025-05-10T10:15:00",
        items: [
            { name: "ເຂົ້າຜັດໝູ", qty: 1, price: 35000 },
            { name: "ໄຂ່ດາວ", qty: 1, price: 10000 }
        ]
    },
    {
        id: "2025005",
        customer_name: "ລູກຄ້າ VIP (KEO)",
        total_amount: 1250000,
        status: "completed",
        created_at: "2025-05-09T12:00:00",
        items: [
            { name: "Set ອາຫານທະເລ XL", qty: 2, price: 500000 },
            { name: "Wine Red Bottle", qty: 1, price: 250000 }
        ]
    }
]

const statsItems = computed(() => [
    { label: 'ລາຍໄດ້ທັງໝົດ', value: formatCurrency(orders.value.filter(o => o.status === 'completed').reduce((sum, o) => sum + o.total_amount, 0)), icon: '💰', iconBg: 'bg-indigo-50', iconColor: 'text-indigo-600' },
    { label: 'ບິນສຳເລັດ', value: `${orders.value.filter(o => o.status === 'completed').length} ບິນ`, icon: '✅', iconBg: 'bg-emerald-50', iconColor: 'text-emerald-600' },
    { label: 'ລໍຖ້າຊຳລະ', value: `${orders.value.filter(o => o.status === 'pending').length} ບິນ`, icon: '⏳', iconBg: 'bg-amber-50', iconColor: 'text-amber-600' }
])

const filteredOrders = computed(() => {
    return orders.value.filter(o => {
        const matchSearch = o.id.includes(searchQuery.value) || o.customer_name?.toLowerCase().includes(searchQuery.value.toLowerCase())
        const matchStatus = !statusFilter.value || o.status === statusFilter.value
        return matchSearch && matchStatus
    })
})


const fetchOrders = () => {
    loading.value = true
    setTimeout(() => {
        orders.value = mockOrders
        loading.value = false
    }, 500)
}

const openOrderDetails = (order) => {
    router.push(`/admin/orders/${order.id}`)
}

const deleteOrder = (id) => {
    if (confirm('ລຶບບິນນີ້?')) orders.value = orders.value.filter(o => o.id !== id)
}

const printOrder = () => {
    alert('ກຳລັງສົ່ງຂໍ້ມູນໄປທີ່ເຄື່ອງພິມ... 🖨️')
}

const formatDate = (d) => new Date(d).toLocaleString('lo-LA')
const getStatusStyles = (s) => s === 'completed' ? 'bg-emerald-50 text-emerald-600 border-emerald-100' : (s === 'pending' ? 'bg-amber-50 text-amber-600 border-amber-100' : 'bg-rose-50 text-rose-500 border-rose-100')
const getStatusText = (s) => ({ completed: 'ສຳເລັດແລ້ວ', pending: 'ລໍຖ້າຊຳລະ', cancelled: 'ຍົກເລີກ' }[s] || s)

onMounted(fetchOrders)
</script>

<style scoped>
.lao-char {
    font-family: 'Noto Sans Lao', sans-serif;
}
</style>