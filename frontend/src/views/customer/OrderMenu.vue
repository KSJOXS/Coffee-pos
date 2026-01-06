<template>
    <div class="bg-slate-50 min-h-screen pb-32 font-sans overflow-x-hidden text-left">
        <header
            class="sticky top-0 z-50 bg-white border-b border-slate-100 px-5 py-4 flex justify-between items-center shadow-sm">
            <div class="flex flex-col">
                <h1 class="text-xl font-black text-slate-900 leading-none">COFFEE SHOP</h1>
                <span class="text-[10px] font-bold text-orange-500 uppercase mt-1">Table {{ tableNo }}</span>
            </div>
            <button @click="showCart = true" class="p-2.5 bg-slate-900 text-white rounded-2xl relative shadow-lg">
                <span class="text-lg">🛍️</span>
                <span v-if="cartCount > 0"
                    class="absolute -top-1 -right-1 bg-orange-500 text-[10px] w-5 h-5 rounded-full flex items-center justify-center font-bold border-2 border-white">
                    {{ cartCount }}
                </span>
            </button>
        </header>

        <main class="p-4">
            <div v-if="!loading" class="grid grid-cols-2 gap-4">
                <div v-for="item in products" :key="item.id"
                    class="bg-white rounded-[2rem] overflow-hidden border border-slate-100 shadow-sm flex flex-col"
                    @click="openOptionModal(item)">
                    <div class="w-full aspect-square bg-slate-100">
                        <img :src="fixImageUrl(item.image_url)" class="w-full h-full object-cover" />
                    </div>
                    <div class="p-3">
                        <h3 class="text-[13px] font-bold text-slate-800 line-clamp-1 uppercase">{{ item.name }}</h3>
                        <p class="text-[14px] font-black text-slate-900 mt-1">{{ formatCurrency(item.price) }}</p>
                    </div>
                </div>
            </div>
            <div v-else class="text-center py-20 text-slate-400">ກຳລັງໂຫຼດຂໍ້ມູນ...</div>
        </main>

        <div v-if="selectedProduct"
            class="fixed inset-0 z-[60] flex items-end justify-center bg-black/40 backdrop-blur-sm">
            <div class="bg-white w-full max-w-md rounded-t-[2.5rem] p-8 animate-slide-up">
                <h2 class="text-xl font-black text-slate-900 mb-2 uppercase">{{ selectedProduct.name }}</h2>
                <p class="text-orange-500 font-black mb-6">{{ formatCurrency(selectedProduct.price) }}</p>

                <div class="mb-6">
                    <p class="text-[10px] font-bold text-slate-400 uppercase mb-3 tracking-widest">ລະດັບຄວາມຫວານ</p>
                    <div class="flex gap-2">
                        <button v-for="s in ['0%', '50%', '100%']" @click="tempOptions.sweet = s"
                            :class="tempOptions.sweet === s ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-500'"
                            class="flex-1 py-3 rounded-2xl text-xs font-bold transition-all">{{ s }}</button>
                    </div>
                </div>

                <div class="mb-8">
                    <p class="text-[10px] font-bold text-slate-400 uppercase mb-3 tracking-widest">ປະເພດ</p>
                    <div class="flex gap-2">
                        <button v-for="t in ['ຮ້ອນ', 'ເຢັນ', 'ປັ່ນ']" @click="tempOptions.type = t"
                            :class="tempOptions.type === t ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-500'"
                            class="flex-1 py-3 rounded-2xl text-xs font-bold transition-all">{{ t }}</button>
                    </div>
                </div>

                <button @click="addToCart"
                    class="w-full bg-orange-500 text-white py-4 rounded-2xl font-black shadow-lg">ເພີ່ມລົງກະຕ່າ</button>
                <button @click="selectedProduct = null" class="w-full mt-2 text-slate-300 text-sm">ຍົກເລີກ</button>
            </div>
        </div>

        <div v-if="showCart" class="fixed inset-0 z-[70] flex justify-end">
            <div class="absolute inset-0 bg-black/20" @click="showCart = false"></div>
            <div class="relative w-full max-w-xs bg-white h-full shadow-2xl p-6 flex flex-col">
                <h2 class="text-2xl font-black mb-8 uppercase">My Order</h2>
                <div class="flex-1 overflow-y-auto space-y-4">
                    <div v-for="(item, index) in cart" :key="index"
                        class="flex gap-3 items-center bg-slate-50 p-3 rounded-2xl">
                        <img :src="fixImageUrl(item.image_url)" class="w-10 h-10 rounded-lg object-cover" />
                        <div class="flex-1">
                            <p class="text-[11px] font-bold line-clamp-1 uppercase">{{ item.name }}</p>
                            <p class="text-[9px] text-slate-400">{{ item.type }} | {{ item.sweet }}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <button @click="item.qty > 1 ? item.qty-- : cart.splice(index, 1)"
                                class="w-5 h-5 bg-white border rounded text-[10px] shadow-sm">-</button>
                            <span class="text-[10px] font-bold">{{ item.qty }}</span>
                            <button @click="item.qty++"
                                class="w-5 h-5 bg-white border rounded text-[10px] shadow-sm">+</button>
                        </div>
                    </div>
                </div>
                <div class="border-t pt-4 mt-4">
                    <div class="flex justify-between items-center mb-4 px-1">
                        <span class="text-[10px] font-bold text-slate-400">TOTAL</span>
                        <span class="text-xl font-black">{{ formatCurrency(cartTotal) }}</span>
                    </div>
                    <button @click="confirmOrder"
                        class="w-full bg-slate-900 text-white py-4 rounded-2xl font-black">CONFIRM</button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import axios from 'axios'

// 📍 ປ່ຽນເລກ IP ນີ້ໃຫ້ຕົງກັບ IP ຄອມພິວເຕີຂອງທ່ານ
const SERVER_IP = '192.168.1.9';
const API_URL = `http://${SERVER_IP}:8000/api`;

const tableNo = ref('01');
const products = ref([]);
const cart = ref([]);
const loading = ref(true);
const showCart = ref(false);
const selectedProduct = ref(null);
const tempOptions = ref({ sweet: '100%', type: 'ເຢັນ' });

const fixImageUrl = (url) => url ? url.replace('localhost', SERVER_IP) : '';
const formatCurrency = (n) => Number(n).toLocaleString() + ' ₭';

const fetchProducts = async () => {
    try {
        loading.value = true;
        const res = await axios.get(`${API_URL}/products`);
        products.value = res.data;
    } catch (e) {
        alert("ບໍ່ສາມາດເຊື່ອມຕໍ່ກັບ Server ໄດ້. ກະລຸນາກວດເຊັກ IP Address ແລະ Wi-Fi");
    } finally {
        loading.value = false;
    }
};

const openOptionModal = (p) => {
    selectedProduct.value = p;
    tempOptions.value = { sweet: '100%', type: 'ເຢັນ' };
};

const addToCart = () => {
    const existing = cart.value.find(i => i.id === selectedProduct.value.id && i.sweet === tempOptions.value.sweet && i.type === tempOptions.value.type);
    if (existing) existing.qty++;
    else cart.value.push({ ...selectedProduct.value, ...tempOptions.value, qty: 1 });
    selectedProduct.value = null;
};

const cartCount = computed(() => cart.value.reduce((s, i) => s + i.qty, 0));
const cartTotal = computed(() => cart.value.reduce((s, i) => s + (i.price * i.qty), 0));
const confirmOrder = () => { alert("ສັ່ງສຳເລັດ!"); cart.value = []; showCart.value = false; };

onMounted(fetchProducts);
</script>

<style scoped>
.animate-slide-up {
    animation: slideUp 0.3s ease-out;
}

@keyframes slideUp {
    from {
        transform: translateY(100%);
    }

    to {
        transform: translateY(0);
    }
}
</style>