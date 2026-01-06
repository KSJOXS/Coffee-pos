<template>
    <div class="orders-history lao-char p-4 md:p-6 bg-slate-50 min-h-screen">
        <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-2xl font-[1000] text-slate-800">📋 ປະຫວັດການຂາຍຂອງຂ້ອຍ</h1>
                <p class="text-slate-500 font-bold text-sm">ລາຍການທີ່ທ່ານຂາຍໃນມື້ນີ້</p>
            </div>

            <div class="bg-indigo-600 text-white px-6 py-3 rounded-2xl shadow-lg shadow-indigo-200">
                <p class="text-xs opacity-80 font-bold uppercase">ຍອດຂາຍລວມມື້ນີ້</p>
                <p class="text-xl font-black">{{ formatCurrency(todayTotal) }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
            <div class="relative col-span-2">
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">🔍</span>
                <input v-model="searchQuery" type="text" placeholder="ຄົ້ນຫາເລກບິນ ຫຼື ຊື່ລູກຄ້າ..."
                    class="w-full pl-12 pr-4 py-4 rounded-2xl border-none shadow-sm focus:ring-4 focus:ring-indigo-500/10 outline-none font-bold" />
            </div>
            <select v-model="filterStatus"
                class="py-4 px-4 rounded-2xl border-none shadow-sm font-bold outline-none text-slate-600">
                <option value="ທັງໝົດ">ທັງໝົດ</option>
                <option value="ສຳເລັດ">ສຳເລັດ</option>
                <option value="ຍົກເລີກ">ຍົກເລີກ</option>
            </select>
        </div>

        <div class="space-y-4">
            <div v-for="order in filteredOrders" :key="order.id"
                class="bg-white p-5 rounded-[2rem] shadow-sm border border-slate-100 hover:shadow-md transition-all">
                <div class="flex flex-wrap justify-between items-center gap-4">
                    <div class="flex items-center gap-4">
                        <div
                            class="w-14 h-14 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center text-xl font-black">
                            #{{ order.bill_no.slice(-2) }}
                        </div>
                        <div>
                            <h3 class="font-black text-slate-800 text-lg">ບິນເລກທີ #{{ order.bill_no }}</h3>
                            <p class="text-slate-400 text-xs font-bold">{{ order.date }} • {{ order.time }}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-8">
                        <div class="text-right">
                            <p class="text-xs text-slate-400 font-bold uppercase">ຍອດລວມ</p>
                            <p class="text-xl font-[1000] text-slate-800">{{ formatCurrency(order.total_amount) }}</p>
                        </div>
                        <div class="flex gap-2">
                            <button @click="viewDetail(order)"
                                class="p-3 bg-slate-100 hover:bg-slate-200 rounded-xl transition-colors">
                                👁️
                            </button>
                            <button @click="rePrint(order)"
                                class="p-3 bg-indigo-50 text-indigo-600 hover:bg-indigo-100 rounded-xl transition-colors">
                                🖨️
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div v-if="selectedOrder"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm">
            <div
                class="bg-white rounded-[2.5rem] shadow-2xl w-full max-w-sm overflow-hidden animate-in fade-in zoom-in duration-200">
                <div class="p-8">
                    <div class="text-center border-b-2 border-dashed border-slate-100 pb-4 mb-4">
                        <h2 class="text-xl font-black">ໃບບິນຮັບເງິນ</h2>
                        <p class="text-sm text-slate-400 font-bold">#{{ selectedOrder.bill_no }}</p>
                    </div>

                    <div class="space-y-3 mb-6">
                        <div v-for="item in selectedOrder.items" :key="item.id" class="flex justify-between text-sm">
                            <span class="font-bold text-slate-600">{{ item.qty }}x {{ item.name }}</span>
                            <span class="font-black text-slate-800">{{ formatCurrency(item.price * item.qty) }}</span>
                        </div>
                    </div>

                    <div class="bg-slate-50 p-4 rounded-2xl mb-6">
                        <div class="flex justify-between items-center">
                            <span class="font-black text-slate-500">ລວມທັງໝົດ</span>
                            <span class="text-2xl font-[1000] text-indigo-600">{{
                                formatCurrency(selectedOrder.total_amount) }}</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <button @click="selectedOrder = null"
                            class="py-4 bg-slate-100 text-slate-500 rounded-2xl font-black">ປິດ</button>
                        <button @click="rePrint(selectedOrder)"
                            class="py-4 bg-indigo-600 text-white rounded-2xl font-black shadow-lg shadow-indigo-100">ພິມບິນຄືນ</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue'

const searchQuery = ref('')
const filterStatus = ref('ທັງໝົດ')
const selectedOrder = ref(null)

// Mock Data ສຳລັບ Cashier
const orders = ref([
    {
        id: 1, bill_no: '20241001', date: '05/01/2026', time: '14:20',
        total_amount: 55000, status: 'ສຳເລັດ',
        items: [
            { id: 1, name: 'Iced Latte', qty: 2, price: 20000 },
            { id: 2, name: 'Brownie', qty: 1, price: 15000 }
        ]
    },
    {
        id: 2, bill_no: '20241002', date: '05/01/2026', time: '15:10',
        total_amount: 25000, status: 'ສຳເລັດ',
        items: [
            { id: 3, name: 'Matcha Green Tea', qty: 1, price: 25000 }
        ]
    }
])

const todayTotal = computed(() => orders.value.reduce((sum, o) => sum + o.total_amount, 0))

const filteredOrders = computed(() => {
    return orders.value.filter(o => {
        const matchSearch = o.bill_no.includes(searchQuery.value)
        const matchStatus = filterStatus.value === 'ທັງໝົດ' || o.status === filterStatus.value
        return matchSearch && matchStatus
    })
})

const formatCurrency = (num) => num.toLocaleString('lo-LA') + ' ກີບ'
const viewDetail = (order) => selectedOrder.value = order
const rePrint = (order) => alert('ກຳລັງພິມບິນຄືນ: ' + order.bill_no)

const fetchProducts = async () => {
    try {
        loading.value = true
        // ດຶງຂໍ້ມູນຈາກ Public Route ທີ່ເຮົາຕັ້ງໄວ້ (ບໍ່ຕ້ອງສົ່ງ Token)
        const response = await axios.get('http://127.0.0.1:8000/api/products')

        console.log("Data Received:", response.data) // ກວດເບິ່ງຂໍ້ມູນໃນ Console
        products.value = response.data

        // ສ້າງລາຍຊື່ Category ຈາກຂໍ້ມູນສິນຄ້າ
        const uniqueCats = [...new Set(response.data.map(p => p.category?.name).filter(Boolean))]
        categories.value = ['ທັງໝົດ', ...uniqueCats]

    } catch (error) {
        console.error("API Error:", error)
    } finally {
        loading.value = false
    }
}
</script>

<style scoped>
.lao-char {
    font-family: 'Noto Sans Lao', sans-serif;
}
</style>