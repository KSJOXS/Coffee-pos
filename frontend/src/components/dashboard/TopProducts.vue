<template>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b">
                    <th class="text-left py-3 text-gray-600">ລຳດັບ</th>
                    <th class="text-left py-3 text-gray-600">ຊື່ສິນຄ້າ</th>
                    <th class="text-left py-3 text-gray-600">ຈຳນວນທີ່ຂາຍ</th>
                    <th class="text-left py-3 text-gray-600">ຍອດຂາຍ</th>
                    <th class="text-left py-3 text-gray-600">ສ່ວນແບ່ງຕະຫຼາດ</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="(product, index) in products" :key="product.name" class="border-b hover:bg-gray-50">
                    <td class="py-3">
                        <div :class="[
                            'w-8 h-8 rounded-full flex items-center justify-center font-bold',
                            index < 3 ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800'
                        ]">
                            {{ index + 1 }}
                        </div>
                    </td>
                    <td class="py-3 font-medium">
                        <div class="flex items-center">
                            <div class="w-10 h-10 bg-gray-200 rounded mr-3"></div>
                            {{ product.name }}
                        </div>
                    </td>
                    <td class="py-3">
                        <div class="flex items-center">
                            <span class="font-medium mr-2">{{ product.sales }}</span>
                            <span class="text-sm text-gray-500">ອັນ</span>
                        </div>
                    </td>
                    <td class="py-3 font-bold text-green-600">
                        {{ formatCurrency(product.revenue) }}
                    </td>
                    <td class="py-3">
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-blue-600 h-2 rounded-full" :style="{ width: product.marketShare + '%' }">
                            </div>
                        </div>
                        <div class="text-right text-sm text-gray-600 mt-1">
                            {{ product.marketShare.toFixed(1) }}%
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</template>

<script setup>
import { formatCurrency } from '@/utils/formatters'

const props = defineProps({
    products: {
        type: Array,
        default: () => []
    }
})

// ຄິດໄລ່ market share
const productsWithShare = computed(() => {
    const totalRevenue = props.products.reduce((sum, p) => sum + p.revenue, 0)
    return props.products.map(product => ({
        ...product,
        marketShare: (product.revenue / totalRevenue) * 100
    }))
})
</script>