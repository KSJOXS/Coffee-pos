<template>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <button v-for="action in actions" :key="action.name" @click="handleAction(action.name)"
            class="bg-white border border-gray-200 p-4 rounded-xl hover:border-blue-500 hover:shadow-md transition-all group">
            <div class="flex flex-col items-center text-center">
                <div class="text-3xl mb-2 group-hover:scale-110 transition-transform">
                    {{ action.icon }}
                </div>
                <span class="font-medium">{{ action.name }}</span>
                <span class="text-sm text-gray-500 mt-1">{{ action.description }}</span>
            </div>
        </button>
    </div>
</template>

<script setup>
import { useRouter } from 'vue-router'

const router = useRouter()

const actions = [
    {
        name: 'ຂາຍສິນຄ້າ',
        icon: '💰',
        description: 'ເຂົ້າສູ່ລະບົບ POS',
        route: '/pos'
    },
    {
        name: 'ເພີ່ມສິນຄ້າ',
        icon: '➕',
        description: 'ເພີ່ມສິນຄ້າໃໝ່',
        route: '/products'
    },
    {
        name: 'ລາຍງານ',
        icon: '📊',
        description: 'ດາວໂຫຼດລາຍງານ',
        route: '/reports'
    },
    {
        name: 'ຕັ້ງຄ່າ',
        icon: '⚙️',
        description: 'ຕັ້ງຄ່າລະບົບ',
        route: '/settings'
    }
]

function handleAction(actionName) {
    const action = actions.find(a => a.name === actionName)
    if (action && action.route) {
        router.push(action.route)
    } else {
        alert(`ກະລຸນາເຮັດ: ${actionName}`)
    }
}
</script>