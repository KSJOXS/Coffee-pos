<template>
    <div class="bg-white p-6 rounded-xl shadow hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-600 text-sm">{{ title }}</p>
                <p class="text-2xl font-bold mt-2">{{ value }}</p>
            </div>
            <div class="text-3xl" :class="iconColor">
                {{ icon }}
            </div>
        </div>
        <div class="mt-4 pt-4 border-t">
            <p class="text-sm text-gray-500">
                <span :class="trendColor">{{ trendText }}</span> {{ trendPeriod }}
            </p>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
    title: String,
    value: [String, Number],
    icon: String,
    color: {
        type: String,
        default: 'blue'
    },
    trend: {
        type: String,
        default: 'up'
    },
    trendText: {
        type: String,
        default: '+12%'
    },
    trendPeriod: {
        type: String,
        default: 'ຈາກມື້ວານ'
    }
})

const iconColor = computed(() => {
    const colors = {
        green: 'text-green-600',
        blue: 'text-blue-600',
        purple: 'text-purple-600',
        orange: 'text-orange-600',
        red: 'text-red-600'
    }
    return colors[props.color] || colors.blue
})

const trendColor = computed(() => {
    return props.trend === 'up' ? 'text-green-600' : 'text-red-600'
})
</script>