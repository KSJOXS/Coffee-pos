<template>
    <div class="pos-container lao-char bg-slate-100 h-screen flex flex-col overflow-hidden">
        <header class="bg-indigo-700 text-white p-4 flex justify-between items-center shadow-lg">
            <div class="flex items-center gap-4">
                <h1 class="text-2xl font-[1000] tracking-tighter">COFFEE POS v1.0</h1>
                <div class="h-6 w-[2px] bg-indigo-500"></div>
                <div class="text-sm font-bold">
                    <p class="opacity-80">ພະນັກງານຂາຍ:</p>
                    <p>{{ authStore.user?.name || 'Cashier 01' }}</p>
                </div>
            </div>
            <div class="text-right">
                <p class="text-xs opacity-80 font-bold uppercase">{{ currentDate }}</p>
                <p class="text-xl font-black tabular-nums">{{ currentTime }}</p>
            </div>
        </header>

        <div class="flex-1 flex overflow-hidden">
            <section class="flex-1 flex flex-col p-4 overflow-hidden">
                <div class="flex gap-2 mb-4 overflow-x-auto pb-2 scrollbar-hide">
                    <button v-for="cat in categories" :key="cat" @click="activeCategory = cat"
                        :class="['px-6 py-2.5 rounded-xl font-black transition-all whitespace-nowrap border-2',
                            activeCategory === cat ? 'bg-indigo-600 text-white border-indigo-600 shadow-md' : 'bg-white text-slate-600 border-white hover:border-indigo-200']">
                        {{ cat }}
                    </button>
                </div>

                <div class="flex-1 overflow-y-auto pr-2 custom-scroll">
                    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4">
                        <div v-for="prod in filteredProducts" :key="prod.id" @click="addToCart(prod)"
                            class="bg-white rounded-3xl p-4 shadow-sm border-2 border-transparent hover:border-indigo-500 hover:shadow-xl transition-all cursor-pointer active:scale-95 group">
                            <div
                                class="aspect-square bg-slate-50 rounded-2xl mb-3 flex items-center justify-center text-5xl group-hover:scale-110 transition-transform">
                                {{ prod.icon }}
                            </div>
                            <h3 class="font-black text-slate-800 leading-tight h-10 overflow-hidden">{{ prod.name }}
                            </h3>
                            <p class="text-indigo-600 font-[1000] text-xl mt-2">{{ formatCurrency(prod.price) }}</p>
                        </div>
                    </div>
                </div>
            </section>

            <aside class="w-[400px] bg-white shadow-2xl flex flex-col border-l border-slate-200">
                <div class="p-6 border-b border-slate-100 flex justify-between items-center">
                    <h2 class="text-xl font-black text-slate-800">🛒 ລາຍການຂາຍ</h2>
                    <button @click="clearCart"
                        class="text-rose-500 font-bold text-sm hover:bg-rose-50 px-3 py-1 rounded-lg">ລ້າງກະຕ່າ</button>
                </div>

                <div class="flex-1 overflow-y-auto p-4 space-y-3 custom-scroll">
                    <div v-for="item in cart" :key="item.id"
                        class="flex items-center gap-3 p-3 bg-slate-50 rounded-2xl border border-slate-100">
                        <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center text-2xl shadow-sm">
                            {{ item.icon }}</div>
                        <div class="flex-1">
                            <p class="font-black text-slate-800 text-sm leading-tight">{{ item.name }}</p>
                            <p class="text-indigo-600 font-bold text-xs">{{ formatCurrency(item.price) }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <button @click="updateQty(item.id, -1)"
                                class="w-8 h-8 flex items-center justify-center bg-white rounded-lg border border-slate-200 font-black hover:bg-indigo-50">-</button>
                            <span class="w-6 text-center font-black">{{ item.qty }}</span>
                            <button @click="updateQty(item.id, 1)"
                                class="w-8 h-8 flex items-center justify-center bg-white rounded-lg border border-slate-200 font-black hover:bg-indigo-50">+</button>
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-slate-50 border-t-2 border-slate-200">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-slate-500 font-black uppercase text-sm tracking-widest">ຍອດລວມທັງໝົດ</span>
                        <span class="text-3xl font-[1000] text-slate-900">{{ formatCurrency(cartTotal) }}</span>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <button @click="openPaymentModal" :disabled="cart.length === 0"
                            class="col-span-2 py-5 bg-indigo-600 text-white rounded-[2rem] font-[1000] text-2xl shadow-lg shadow-indigo-200 hover:bg-indigo-700 active:scale-[0.98] transition-all disabled:opacity-50">
                            ຊຳລະເງິນ (F10)
                        </button>
                    </div>
                </div>
            </aside>
        </div>

        <div v-if="showPayment"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/80 backdrop-blur-md">
            <div
                class="bg-white rounded-[3rem] shadow-2xl w-full max-w-2xl overflow-hidden animate-in zoom-in duration-200">
                <div class="p-8 grid grid-cols-2 gap-8">
                    <div>
                        <h2 class="text-2xl font-black text-slate-800 mb-6">ຮັບເງິນສົດ</h2>
                        <div class="space-y-4">
                            <div>
                                <label
                                    class="text-xs font-black text-slate-400 uppercase tracking-widest">ເງິນທີ່ຮັບມາ</label>
                                <input v-model="receivedAmount" type="number"
                                    class="w-full text-4xl font-black p-4 bg-slate-100 border-none rounded-2xl focus:ring-4 focus:ring-indigo-500/20 outline-none"
                                    placeholder="0.00">
                            </div>
                            <div class="bg-indigo-50 p-6 rounded-3xl border-2 border-indigo-100">
                                <label
                                    class="text-xs font-black text-indigo-400 uppercase tracking-widest">ເງິນທອນ</label>
                                <p class="text-4xl font-[1000] text-indigo-700">{{ formatCurrency(changeAmount) }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-col justify-between">
                        <div class="space-y-4">
                            <div class="flex justify-between font-bold text-slate-500">
                                <span>ຍອດຂາຍ:</span>
                                <span>{{ formatCurrency(cartTotal) }}</span>
                            </div>
                            <div class="h-[1px] bg-slate-100"></div>
                            <div class="flex flex-wrap gap-2">
                                <button v-for="amt in quickCash" :key="amt" @click="receivedAmount = amt"
                                    class="px-4 py-2 bg-slate-100 hover:bg-indigo-600 hover:text-white rounded-xl font-black transition-all">
                                    + {{ formatCurrency(amt) }}
                                </button>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3 mt-8">
                            <button @click="showPayment = false"
                                class="py-4 bg-slate-100 text-slate-600 rounded-2xl font-black">ຍົກເລີກ</button>
                            <button @click="completeOrder"
                                class="py-4 bg-indigo-600 text-white rounded-2xl font-black shadow-lg">ຢືນຢັນຂາຍ</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useAuthStore } from '@/stores/auth'
import { formatCurrency } from '@/utils/formatters'

const authStore = useAuthStore()
const activeCategory = ref('ທັງໝົດ')
const cart = ref([])
const showPayment = ref(false)
const receivedAmount = ref(0)
const quickCash = [50000, 100000, 500000]

// ຂໍ້ມູນ Mock Data
const categories = ['ທັງໝົດ', 'ກາເຟ', 'ຊາ', 'ຂອງຫວານ', 'ເຄື່ອງດື່ມ']
const products = ref([
    { id: 1, name: 'Espresso Hot', price: 18000, cat: 'ກາເຟ', icon: '☕' },
    { id: 2, name: 'Iced Latte', price: 25000, cat: 'ກາເຟ', icon: '🥤' },
    { id: 3, name: 'Green Tea Ice', price: 22000, cat: 'ຊາ', icon: '🍵' },
    { id: 4, name: 'Croissant Nutella', price: 35000, cat: 'ຂອງຫວານ', icon: '🥐' },
    { id: 5, name: 'Drinking Water', price: 7000, cat: 'ເຄື່ອງດື່ມ', icon: '💧' },
])

const currentTime = ref('')
const currentDate = ref('')

const filteredProducts = computed(() => {
    if (activeCategory.value === 'ທັງໝົດ') return products.value
    return products.value.filter(p => p.cat === activeCategory.value)
})

const cartTotal = computed(() => cart.value.reduce((s, i) => s + (i.price * i.qty), 0))
const changeAmount = computed(() => Math.max(0, receivedAmount.value - cartTotal.value))

const addToCart = (prod) => {
    const item = cart.value.find(i => i.id === prod.id)
    if (item) item.qty++
    else cart.value.push({ ...prod, qty: 1 })
}

const updateQty = (id, n) => {
    const item = cart.value.find(i => i.id === id)
    if (item) {
        item.qty += n
        if (item.qty <= 0) cart.value = cart.value.filter(i => i.id !== id)
    }
}

const clearCart = () => cart.value = []

const openPaymentModal = () => {
    receivedAmount.value = 0
    showPayment.value = true
}

const completeOrder = () => {
    alert('ການຂາຍສຳເລັດ! ກຳລັງພິມໃບບິນ...')
    clearCart()
    showPayment.value = false
}

// Update ເວລາ
onMounted(() => {
    setInterval(() => {
        const now = new Date()
        currentTime.value = now.toLocaleTimeString('lo-LA')
        currentDate.value = now.toLocaleDateString('lo-LA', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })
    }, 1000)
})
</script>

<style scoped>
.lao-char {
    font-family: 'Noto Sans Lao', sans-serif;
}

.scrollbar-hide::-webkit-scrollbar {
    display: none;
}

.custom-scroll::-webkit-scrollbar {
    width: 5px;
}

.custom-scroll::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
}
</style>