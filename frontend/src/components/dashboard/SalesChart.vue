<template>
    <div class="chart-container">
        <div class="flex space-x-4 mb-4">
            <button v-for="period in periods" :key="period" @click="selectedPeriod = period" :class="[
                'px-3 py-1 rounded text-sm',
                selectedPeriod === period
                    ? 'bg-blue-600 text-white'
                    : 'bg-gray-100 text-gray-700'
            ]">
                {{ period }}
            </button>
        </div>
        <div class="h-64 flex items-end space-x-2">
            <div v-for="(item, index) in chartData" :key="index" class="flex-1 flex flex-col items-center">
                <div class="w-10 bg-blue-500 rounded-t hover:bg-blue-600 transition-colors"
                    :style="{ height: getBarHeight(item.sales) + 'px' }" :title="formatCurrency(item.sales)"></div>
                <p class="mt-2 text-sm text-gray-600">{{ item.day }}</p>
                <p class="text-xs text-gray-500">{{ formatShortCurrency(item.sales) }}</p>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { formatCurrency } from '@/utils/formatters'

const props = defineProps({
    data: Array
})

const periods = ['7 ມື້', '30 ມື້', '3 ເດືອນ', '1 ປີ']
const selectedPeriod = ref('7 ມື້')

const chartData = computed(() => props.data)

const maxSales = computed(() => {
    return Math.max(...chartData.value.map(item => item.sales))
})

function getBarHeight(sales) {
    return (sales / maxSales.value) * 200
}

function formatShortCurrency(amount) {
    if (amount >= 1000000) {
        return (amount / 1000000).toFixed(1) + 'M'
    }
    if (amount >= 1000) {
        return (amount / 1000).toFixed(1) + 'K'
    }
    return amount
}
</script>

<style scoped>
.chart-container {
    position: relative;
}
</style>