<template>
    <AppLayout>
        <div class="p-6 bg-[#f8fafc] min-h-screen lao-char text-slate-900">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="text-3xl font-[900] text-slate-800 tracking-tight flex items-center gap-3">
                        <div class="p-2.5 bg-indigo-600 text-white rounded-lg shadow-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                        </div>
                        ລະບົບຂາຍໜ້າຮ້ານ (POS)
                    </h1>
                </div>
                <div class="text-right">
                    <p class="text-slate-500 font-bold text-sm uppercase tracking-widest">ວັນທີ ແລະ ເວລາ</p>
                    <p class="text-lg font-black text-indigo-600">{{ currentDateTime }}</p>
                </div>
            </div>

            <div class="grid grid-cols-12 gap-8">
                <div class="col-span-12 lg:col-span-8 space-y-8">

                    <div class="flex gap-3 overflow-x-auto pb-2 scrollbar-hide">
                        <button v-for="category in categories" :key="category.id" @click="selectCategory(category.id)"
                            :class="[
                                'px-6 py-3 rounded-xl font-black transition-all whitespace-nowrap border-2 flex items-center gap-2',
                                selectedCategory === category.id
                                    ? 'bg-indigo-600 border-indigo-600 text-white shadow-md shadow-indigo-100'
                                    : 'bg-white border-slate-200 text-slate-600 hover:border-indigo-300'
                            ]">
                            <span class="text-xl">{{ category.icon }}</span>
                            {{ category.name }}
                        </button>
                    </div>

                    <div>
                        <div class="flex justify-between items-end mb-4 px-1">
                            <h2 class="text-xl font-[900] text-slate-800">ເລືອກລາຍການສິນຄ້າ</h2>
                            <span class="text-sm font-bold text-slate-400">{{ filteredProducts.length }} ລາຍການ</span>
                        </div>
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-5">
                            <div v-for="product in filteredProducts" :key="product.id" @click="addToCart(product)"
                                class="bg-white border-2 border-slate-200 p-5 rounded-2xl hover:border-indigo-500 hover:shadow-xl hover:shadow-indigo-50 transition-all cursor-pointer group relative overflow-hidden">

                                <div
                                    class="absolute top-3 right-3 bg-slate-100 px-2 py-1 rounded-md text-[10px] font-black text-slate-500">
                                    STK: {{ product.stock }}
                                </div>

                                <div class="text-center py-4">
                                    <div class="text-5xl mb-4 group-hover:scale-110 transition-transform duration-300">☕
                                    </div>
                                    <h3 class="font-black text-slate-800 text-lg leading-tight mb-1">{{ product.name }}
                                    </h3>
                                    <p class="text-slate-400 text-xs font-medium mb-4 line-clamp-1">{{
                                        product.description }}</p>
                                    <div class="text-indigo-600 font-[900] text-2xl">
                                        {{ formatCurrency(product.price) }}
                                    </div>
                                </div>

                                <div
                                    class="mt-2 py-2 border-t border-slate-50 text-center text-xs font-black text-indigo-400 opacity-0 group-hover:opacity-100 transition-opacity">
                                    + ກົດເພື່ອເພີ່ມ
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-span-12 lg:col-span-4">
                    <div
                        class="bg-white border-2 border-slate-200 rounded-[2rem] shadow-xl overflow-hidden sticky top-6">
                        <div class="p-6 border-b-2 border-slate-100 bg-slate-50/50">
                            <h2 class="text-xl font-[900] text-slate-800 flex items-center gap-2">
                                🛒 ກະຕ່າສັ່ງຊື້
                                <span v-if="cart.length"
                                    class="bg-indigo-600 text-white text-xs px-2 py-1 rounded-full">{{ cart.length
                                    }}</span>
                            </h2>
                        </div>

                        <div class="p-6 max-h-[400px] overflow-y-auto">
                            <div v-if="cart.length === 0" class="text-center py-16">
                                <div class="text-6xl mb-4 opacity-20">🛒</div>
                                <p class="text-slate-400 font-bold">ຍັງບໍ່ມີສິນຄ້າໃນກະຕ່າ</p>
                            </div>

                            <div v-else class="space-y-4">
                                <div v-for="(item, index) in cart" :key="item.id"
                                    class="flex items-center gap-4 p-3 bg-slate-50 rounded-xl border border-slate-100 group">
                                    <div class="flex-1">
                                        <h3 class="font-black text-slate-800 text-sm">{{ item.name }}</h3>
                                        <p class="text-indigo-600 font-bold text-xs">{{ formatCurrency(item.price) }}
                                        </p>
                                    </div>

                                    <div class="flex items-center gap-2">
                                        <button @click="updateQuantity(index, -1)"
                                            class="w-7 h-7 rounded-lg bg-white border border-slate-200 flex items-center justify-center hover:bg-rose-50 hover:text-rose-500 font-black">
                                            -
                                        </button>
                                        <span class="font-black text-slate-800 w-5 text-center">{{ item.quantity
                                            }}</span>
                                        <button @click="updateQuantity(index, 1)"
                                            class="w-7 h-7 rounded-lg bg-indigo-600 text-white flex items-center justify-center hover:bg-indigo-700 font-black">
                                            +
                                        </button>
                                    </div>

                                    <button @click="removeFromCart(index)"
                                        class="opacity-0 group-hover:opacity-100 text-slate-300 hover:text-rose-500 transition-all">
                                        ❌
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="p-6 bg-slate-50 border-t-2 border-slate-100 space-y-3">
                            <div class="flex justify-between text-slate-500 font-bold text-sm">
                                <span>ຍອດລວມ:</span>
                                <span>{{ formatCurrency(subtotal) }}</span>
                            </div>
                            <div class="flex justify-between text-slate-500 font-bold text-sm">
                                <span>ສ່ວນຫຼຸດ (10%):</span>
                                <span class="text-rose-500">- {{ formatCurrency(discount) }}</span>
                            </div>
                            <div class="flex justify-between text-slate-500 font-bold text-sm pb-2">
                                <span>ພາສີ (7%):</span>
                                <span>{{ formatCurrency(tax) }}</span>
                            </div>
                            <div
                                class="flex justify-between text-2xl font-[900] text-slate-900 border-t-2 border-slate-200 pt-4">
                                <span>ລວມທັງໝົດ:</span>
                                <span class="text-indigo-600">{{ formatCurrency(total) }}</span>
                            </div>

                            <div class="grid grid-cols-2 gap-3 mt-6">
                                <button @click="clearCart" :disabled="!cart.length"
                                    class="py-4 bg-white border-2 border-slate-200 text-slate-600 rounded-xl hover:bg-slate-100 font-black disabled:opacity-50 transition-all">
                                    ລ້າງກະຕ່າ
                                </button>
                                <button @click="checkout" :disabled="!cart.length"
                                    class="py-4 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 shadow-lg shadow-indigo-100 font-[900] text-lg disabled:opacity-50 transition-all">
                                    ຊຳລະເງິນ
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import AppLayout from '@/components/layout/AppLayout.vue'
import { formatCurrency } from '@/utils/formatters'

// Current Date Time Display
const currentDateTime = ref('')
const updateTime = () => {
    const now = new Date()
    currentDateTime.value = now.toLocaleString('lo-LA', {
        day: '2-digit', month: 'short', year: 'numeric',
        hour: '2-digit', minute: '2-digit', second: '2-digit'
    })
}

const categories = ref([
    { id: 1, name: 'ເຄື່ອງດື່ມຮ້ອນ', icon: '☕' },
    { id: 2, name: 'ເຄື່ອງດື່ມເຢັນ', icon: '🧊' },
    { id: 3, name: 'ຂະໜົມປັງ', icon: '🥐' },
    { id: 4, name: 'ຂະໜົມຫວານ', icon: '🍰' }
])

const products = ref([
    { id: 1, name: 'ກາເຟລາວ (Hot)', description: 'Classic Lao Coffee', price: 15000, category_id: 1, stock: 100 },
    { id: 2, name: 'ຄາປູຊິໂນ້ (Hot)', description: 'Smooth Cappuccino', price: 20000, category_id: 1, stock: 80 },
    { id: 3, name: 'ຊາຂຽວ (Hot)', description: 'Organic Green Tea', price: 10000, category_id: 1, stock: 120 },
    { id: 4, name: 'ນ້ຳສົ້ມປັ່ນ', description: 'Fresh Orange Juice', price: 12000, category_id: 2, stock: 50 },
    { id: 5, name: 'ນ້ຳໝາກນາວ', description: 'Fresh Lime Soda', price: 15000, category_id: 2, stock: 60 },
])

const selectedCategory = ref(1)
const cart = ref([])

const filteredProducts = computed(() => {
    return products.value.filter(p => p.category_id === selectedCategory.value)
})

const subtotal = computed(() => cart.value.reduce((sum, item) => sum + (item.price * item.quantity), 0))
const discount = computed(() => subtotal.value * 0.1)
const tax = computed(() => (subtotal.value - discount.value) * 0.07)
const total = computed(() => subtotal.value - discount.value + tax.value)

function selectCategory(categoryId) { selectedCategory.value = categoryId }

function addToCart(product) {
    const existing = cart.value.find(item => item.id === product.id)
    if (existing) {
        existing.quantity++
    } else {
        cart.value.push({ ...product, quantity: 1 })
    }
}

function updateQuantity(index, change) {
    const item = cart.value[index]
    item.quantity += change
    if (item.quantity <= 0) cart.value.splice(index, 1)
}

function removeFromCart(index) { cart.value.splice(index, 1) }
function clearCart() { cart.value = [] }

function checkout() {
    alert('💳 ຊຳລະເງິນສຳເລັດ!\nຍອດລວມທັງໝົດ: ' + formatCurrency(total.value))
    clearCart()
}

onMounted(() => {
    updateTime()
    setInterval(updateTime, 1000)
})
</script>

<style scoped>
.lao-char {
    font-family: 'Noto Sans Lao', sans-serif;
}

.scrollbar-hide::-webkit-scrollbar {
    display: none;
}

.scrollbar-hide {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
</style>