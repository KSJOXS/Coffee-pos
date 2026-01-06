<template>
    <div class="grid grid-cols-3 gap-6">
        <!-- Product List -->
        <div class="col-span-2">
            <h2 class="text-xl font-bold mb-4">ເລືອກເຄື່ອງດື່ມ</h2>
            <div class="grid grid-cols-3 gap-4">
                <div v-for="product in products" :key="product.id"
                    class="bg-white p-4 rounded shadow cursor-pointer hover:shadow-md" @click="addToCart(product)">
                    <h3 class="font-bold">{{ product.name }}</h3>
                    <p class="text-gray-600">{{ product.price.toLocaleString() }} ກີບ</p>
                </div>
            </div>
        </div>

        <!-- Cart -->
        <div class="bg-white p-6 rounded shadow">
            <h2 class="text-xl font-bold mb-4">ກະຕ່າສັ່ງຊື້</h2>
            <div v-if="cart.length === 0" class="text-gray-500">
                ຍັງບໍ່ມີສິນຄ້າໃນກະຕ່າ
            </div>
            <div v-else>
                <div v-for="item in cart" :key="item.id" class="mb-2">
                    {{ item.name }} x{{ item.quantity }} = {{ (item.price * item.quantity).toLocaleString() }} ກີບ
                </div>
                <div class="border-t mt-4 pt-4">
                    <div class="flex justify-between font-bold">
                        <span>ລວມ:</span>
                        <span>{{ totalAmount.toLocaleString() }} ກີບ</span>
                    </div>
                    <button class="w-full bg-green-600 text-white py-2 rounded mt-4">
                        ຢືນຢັນການສັ່ງຊື້
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue'

const products = ref([])
const cart = ref([])

const totalAmount = computed(() => {
    return cart.value.reduce((sum, item) => sum + (item.price * item.quantity), 0)
})

function addToCart(product) {
    const existing = cart.value.find(item => item.id === product.id)
    if (existing) {
        existing.quantity++
    } else {
        cart.value.push({ ...product, quantity: 1 })
    }
}
</script>