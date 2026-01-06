<template>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b">
                    <th class="text-left py-3 text-gray-600">ລູກຄ້າ</th>
                    <th class="text-left py-3 text-gray-600">ຍອດເງິນ</th>
                    <th class="text-left py-3 text-gray-600">ສະຖານະ</th>
                    <th class="text-left py-3 text-gray-600">ເວລາ</th>
                    <th class="text-left py-3 text-gray-600">ຈັດການ</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="order in orders" :key="order.id" class="border-b hover:bg-gray-50">
                    <td class="py-3">{{ order.customer }}</td>
                    <td class="py-3 font-medium">{{ formatCurrency(order.amount) }}</td>
                    <td class="py-3">
                        <span :class="getStatusClass(order.status)" class="px-2 py-1 rounded-full text-xs">
                            {{ getStatusText(order.status) }}
                        </span>
                    </td>
                    <td class="py-3 text-gray-500">{{ order.time }}</td>
                    <td class="py-3">
                        <button class="text-blue-600 hover:text-blue-800 text-sm">
                            ເບິ່ງລາຍລະອຽດ
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>
        <div class="mt-4 text-center">
            <button class="text-blue-600 hover:text-blue-800 font-medium">
                ເບິ່ງທັງໝົດ →
            </button>
        </div>
    </div>
</template>

<script setup>
import { formatCurrency } from '@/utils/formatters'

const props = defineProps({
    orders: Array
})

function getStatusClass(status) {
    const classes = {
        completed: 'bg-green-100 text-green-800',
        processing: 'bg-yellow-100 text-yellow-800',
        pending: 'bg-gray-100 text-gray-800',
        cancelled: 'bg-red-100 text-red-800'
    }
    return classes[status] || classes.pending
}

function getStatusText(status) {
    const texts = {
        completed: 'ສຳເລັດ',
        processing: 'ກຳລັງດຳເນີນການ',
        pending: 'ລໍຖ້າ',
        cancelled: 'ຍົກເລີກ'
    }
    return texts[status] || status
}
</script>