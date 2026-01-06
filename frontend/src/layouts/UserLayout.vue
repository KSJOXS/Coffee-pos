<script setup>
import { ref, computed } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const router = useRouter()
const authStore = useAuthStore()

const showUserMenu = ref(false)
const isSidebarOpen = ref(true)

/**
 * 1. ລາຍການເມນູທີ່ Cashier/Staff ສາມາດເຫັນໄດ້
 * ສັງເກດວ່າ path ຈະລິ້ງໄປຫາໜ້າທີ່ Staff ມີສິດເຂົ້າເຖິງ
 */
const menuItems = [
    { name: 'Dashboard', path: '/user', icon: '📊' },
    { name: 'ຂາຍສິນຄ້າ (POS)', path: '/user/pos', icon: '💰' }, // ໃຊ້ POS ໂຕດຽວກັບ Admin
    { name: 'ປະຫວັດການຂາຍ', path: '/user/Orders', icon: '📝' },
]

const userInitials = computed(() => {
    const user = authStore.user
    return user?.name ? user.name.charAt(0).toUpperCase() : 'U'
})

const toggleUserMenu = () => {
    showUserMenu.value = !showUserMenu.value
}

const handleLogout = () => {
    if (confirm('ທ່ານຕ້ອງການອອກຈາກລະບົບແທ້ບໍ່?')) {
        authStore.logout()
        router.push('/login')
    }
}
</script>

<template>
    <div class="admin-wrapper lao-char">
        <aside :class="['sidebar', { 'collapsed': !isSidebarOpen }]">
            <div class="sidebar-header">
                <span v-if="isSidebarOpen" class="logo-text">COFFEE STAFF</span>
                <span v-else class="logo-text">☕</span>
            </div>

            <nav class="sidebar-nav">
                <router-link v-for="item in menuItems" :key="item.path" :to="item.path" class="nav-item">
                    <span class="icon">{{ item.icon }}</span>
                    <span v-if="isSidebarOpen" class="label">{{ item.name }}</span>
                </router-link>
            </nav>

            <div class="sidebar-footer">
                <div class="profile-section" @click="toggleUserMenu">
                    <div class="avatar-sm">{{ userInitials }}</div>
                    <div v-if="isSidebarOpen" class="user-info-text">
                        <div class="username">{{ authStore.user?.name || 'Cashier' }}</div>
                        <div class="user-role-label">{{ authStore.user?.role }}</div>
                    </div>
                </div>

                <transition name="fade">
                    <div v-if="showUserMenu" class="user-dropdown-up">
                        <button @click="handleLogout" class="logout-link">
                            🚪 ອອກຈາກລະບົບ
                        </button>
                    </div>
                </transition>
            </div>
        </aside>

        <div class="main-content">
            <button @click="isSidebarOpen = !isSidebarOpen" class="floating-toggle">
                {{ isSidebarOpen ? '◀' : '▶' }}
            </button>

            <main class="page-body">
                <router-view />
            </main>
        </div>
    </div>
</template>

<style scoped>
/* 🚀 Copy Style ມາຈາກ Admin ເພື່ອໃຫ້ເປັນ Theme ດຽວກັນ */
.lao-char {
    font-family: 'Noto Sans Lao', sans-serif;
}

.admin-wrapper {
    display: flex;
    width: 100vw;
    height: 100vh;
    overflow: hidden;
    background-color: #f1f5f9;
}

.sidebar {
    width: 260px;
    background-color: #0f172a;
    /* ສີເຂັ້ມແບບ Admin */
    color: white;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    display: flex;
    flex-direction: column;
    z-index: 50;
}

.sidebar.collapsed {
    width: 80px;
}

.sidebar-header {
    height: 70px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 900;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
}

.logo-text {
    color: #38bdf8;
    font-size: 1.2rem;
}

.sidebar-nav {
    flex: 1;
    padding: 1.2rem 0.75rem;
}

.nav-item {
    display: flex;
    align-items: center;
    padding: 12px 16px;
    color: #94a3b8;
    text-decoration: none;
    border-radius: 12px;
    margin-bottom: 6px;
    transition: 0.2s;
}

.nav-item:hover,
.router-link-active {
    background-color: #1e293b;
    color: #38bdf8;
}

.icon {
    margin-right: 12px;
    font-size: 1.2rem;
}

.sidebar.collapsed .icon {
    margin-right: 0;
}

.sidebar-footer {
    padding: 1rem;
    border-top: 1px solid rgba(255, 255, 255, 0.05);
    position: relative;
}

.profile-section {
    display: flex;
    align-items: center;
    gap: 12px;
    cursor: pointer;
    padding: 10px;
    border-radius: 12px;
}

.profile-section:hover {
    background: rgba(255, 255, 255, 0.05);
}

.avatar-sm {
    width: 38px;
    height: 38px;
    background: #38bdf8;
    color: #0f172a;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
}

.user-info-text {
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

.username {
    font-size: 0.9rem;
    font-weight: 600;
    white-space: nowrap;
}

.user-role-label {
    font-size: 0.7rem;
    color: #64748b;
    text-transform: uppercase;
}

.user-dropdown-up {
    position: absolute;
    bottom: 80px;
    left: 10px;
    right: 10px;
    background: #1e293b;
    border-radius: 10px;
    padding: 8px;
    box-shadow: 0 -10px 25px rgba(0, 0, 0, 0.3);
    border: 1px solid rgba(255, 255, 255, 0.05);
}

.logout-link {
    width: 100%;
    border: none;
    background: #ef444415;
    color: #ef4444;
    text-align: left;
    padding: 10px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
    display: flex;
    align-items: center;
    gap: 8px;
}

.logout-link:hover {
    background: #ef444425;
}

.main-content {
    flex: 1;
    position: relative;
    display: flex;
    flex-direction: column;
}

.floating-toggle {
    position: absolute;
    top: 15px;
    left: 15px;
    width: 35px;
    height: 35px;
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    cursor: pointer;
    z-index: 100;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}

.page-body {
    flex: 1;
    overflow-y: auto;
    padding: 25px;
    padding-top: 65px;
    /* ເພື່ອບໍ່ໃຫ້ປຸ່ມ toggle ທັບ Content */
}

/* Animation */
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.2s;
}

.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}
</style>