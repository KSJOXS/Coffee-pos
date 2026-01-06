<template>
    <div class="dashboard lao-char">
        <div class="mobile-topbar">
            <button class="menu-btn" @click="toggleMenu">☰</button>
            <div class="page-title">ໜ້າຫຼັກ</div>
            <button class="user-btn" @click="toggleUserMenu">
                <span class="user-avatar">{{ userInitials }}</span>
            </button>

            <transition name="fade">
                <div v-if="showUserMenu" class="user-dropdown">
                    <div class="dropdown-header">
                        <p class="font-black">{{ authStore.user?.name }}</p>
                        <p class="text-xs text-slate-500">{{ authStore.user?.role }}</p>
                    </div>
                    <button @click="handleLogout" class="logout-item">🚪 ອອກຈາກລະບົບ</button>
                </div>
            </transition>
        </div>

        <transition name="slide">
            <div v-if="showMenu" class="mobile-menu-overlay" @click="showMenu = false">
                <div class="mobile-sidebar" @click.stop>
                    <div class="menu-header">
                        <h3 class="font-black text-indigo-600">COFFEE POS</h3>
                        <button class="close-menu" @click="showMenu = false">×</button>
                    </div>
                    <div class="menu-items">
                        <router-link to="/user" class="menu-item" @click="showMenu = false">
                            <span>📊</span> ໜ້າຫຼັກ
                        </router-link>
                        <router-link to="/user/pos" class="menu-item" @click="showMenu = false">
                            <span>💰</span> ຂາຍສິນຄ້າ
                        </router-link>
                        <router-link to="/user/orders" class="menu-item" @click="showMenu = false">
                            <span>📝</span> ຄຳສັ່ງຂອງຂ້ອຍ
                        </router-link>
                    </div>
                </div>
            </div>
        </transition>

        <div class="content">
            <div class="welcome-card">
                <div class="welcome-content">
                    <div>
                        <h1 class="font-black">ສະບາຍດີ, {{ authStore.user?.name || 'ພະນັກງານ' }}</h1>
                        <p class="date">{{ currentDate }}</p>
                    </div>
                    <div class="welcome-emoji">☕</div>
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-icon revenue">💰</div>
                    <div>
                        <p class="stat-title">ຍອດຂາຍມື້ນີ້</p>
                        <p class="stat-value">{{ formatCurrency(350000) }}</p>
                    </div>
                </div>
                <div class="stat-item">
                    <div class="stat-icon orders">📦</div>
                    <div>
                        <p class="stat-title">ຄຳສັ່ງ</p>
                        <p class="stat-value">12</p>
                    </div>
                </div>
            </div>

            <div v-if="newIncomingOrder" class="incoming-alert animate-bounce">
                <div class="alert-content">
                    <span class="ping"></span>
                    <p class="font-black">🔔 ມີອໍເດີ້ໃໝ່ຈາກ ໂຕະ 05!</p>
                    <router-link to="/user/orders" class="view-btn">ກວດສອບ</router-link>
                </div>
            </div>

            <div class="quick-actions">
                <h3 class="section-title">ເຂົ້າເຖິງດ່ວນ</h3>
                <div class="actions-grid">
                    <router-link to="/user/pos" class="action-card">
                        <div class="action-icon">🛒</div>
                        <span class="action-text">ເປີດການຂາຍ</span>
                    </router-link>
                    <router-link to="/user/orders" class="action-card">
                        <div class="action-icon">📋</div>
                        <span class="action-text">ລາຍການສັ່ງ</span>
                    </router-link>
                </div>
            </div>

            <div class="recent-orders">
                <div class="section-header">
                    <h3 class="section-title">ຄຳສັ່ງລ່າສຸດ</h3>
                    <router-link to="/user/orders" class="view-all">ເບິ່ງທັງໝົດ</router-link>
                </div>

                <div class="orders-list">
                    <div v-for="order in recentOrders" :key="order.id" class="order-item">
                        <div class="order-icon">{{ order.icon }}</div>
                        <div class="order-details">
                            <p class="order-title font-bold">{{ order.title }}</p>
                            <p class="order-time">{{ order.time }}</p>
                        </div>
                        <div class="order-amount font-black text-indigo-600">{{ order.amount }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bottom-nav">
            <router-link to="/user" class="nav-item">
                <span class="nav-icon">📊</span>
                <span class="nav-text">ໜ້າຫຼັກ</span>
            </router-link>
            <router-link to="/user/pos" class="nav-item">
                <span class="nav-icon">💰</span>
                <span class="nav-text">ຂາຍ</span>
            </router-link>
            <router-link to="/user/orders" class="nav-item">
                <span class="nav-icon">📝</span>
                <span class="nav-text">ຄຳສັ່ງ</span>
            </router-link>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const router = useRouter()
const authStore = useAuthStore()

const showMenu = ref(false)
const showUserMenu = ref(false)
const newIncomingOrder = ref(false) // ຕົວແປສົມມຸດສຳລັບ Real-time

const userInitials = computed(() => authStore.user?.name?.charAt(0).toUpperCase() || 'U')

const currentDate = computed(() => {
    return new Date().toLocaleDateString('lo-LA', {
        year: 'numeric', month: 'long', day: 'numeric', weekday: 'long'
    })
})

const recentOrders = ref([
    { id: 1, title: 'Iced Latte', icon: '🧊', time: '10:30 ນ.', amount: '25,000 ກີບ' },
    { id: 2, title: 'Hot Americano', icon: '☕', time: '11:15 ນ.', amount: '20,000 ກີບ' },
    { id: 3, title: 'Croissant', icon: '🥐', time: '11:20 ນ.', amount: '18,000 ກີບ' }
])

const formatCurrency = (val) => new Intl.NumberFormat('lo-LA').format(val) + ' ກີບ'

const toggleMenu = () => showMenu.value = !showMenu.value
const toggleUserMenu = () => showUserMenu.value = !showUserMenu.value

const handleLogout = () => {
    if (confirm('ຕ້ອງການອອກຈາກລະບົບແທ້ບໍ່?')) {
        authStore.logout()
    }
}

// ຈຳລອງ Real-time Order ທີ່ຈະມາຈາກ Socket/Firebase
onMounted(() => {
    setTimeout(() => {
        newIncomingOrder.value = true;
        // ສຽງແຈ້ງເຕືອນ (ຖ້າມີໄຟລ໌)
        // new Audio('/notification.mp3').play();
    }, 5000);
})
</script>

<style scoped>
.lao-char {
    font-family: 'Noto Sans Lao', sans-serif;
}

/* Mobile UI Fixes */
.mobile-topbar {
    position: sticky;
    top: 0;
    z-index: 100;
    background: white;
    padding: 15px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
}

.user-dropdown {
    position: absolute;
    top: 65px;
    right: 20px;
    background: white;
    border-radius: 15px;
    width: 180px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    border: 1px solid #f1f5f9;
    overflow: hidden;
}

.dropdown-header {
    padding: 15px;
    border-bottom: 1px solid #f1f5f9;
}

.logout-item {
    width: 100%;
    padding: 12px;
    text-align: left;
    color: #ef4444;
    background: none;
    border: none;
    font-weight: bold;
    cursor: pointer;
}

/* Welcome Card */
.welcome-card {
    background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
    border-radius: 24px;
    padding: 25px;
    color: white;
    margin-bottom: 20px;
}

/* Real-time Alert */
.incoming-alert {
    background: #fef2f2;
    border: 2px solid #ef4444;
    padding: 15px;
    border-radius: 20px;
    margin-bottom: 20px;
}

.alert-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.ping {
    width: 10px;
    height: 10px;
    background: #ef4444;
    border-radius: 50%;
    position: relative;
}

.view-btn {
    background: #ef4444;
    color: white;
    padding: 5px 15px;
    border-radius: 10px;
    font-size: 12px;
    font-weight: bold;
    text-decoration: none;
}

/* Stats */
.stats-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
    margin-bottom: 20px;
}

.stat-item {
    background: white;
    padding: 20px;
    border-radius: 20px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.02);
}

/* Quick Actions */
.actions-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
    margin-bottom: 20px;
}

.action-card {
    background: white;
    padding: 20px;
    border-radius: 20px;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-decoration: none;
    color: #1e293b;
    border: 1px solid #f1f5f9;
}

/* Bottom Nav Active State */
.router-link-active {
    color: #6366f1 !important;
    font-weight: 800;
}

/* Transitions */
.slide-enter-active,
.slide-leave-active {
    transition: transform 0.3s;
}

.slide-enter-from,
.slide-leave-to {
    transform: translateX(-100%);
}
</style>