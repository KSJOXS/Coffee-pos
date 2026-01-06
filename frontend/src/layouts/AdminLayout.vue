<script setup>
import { ref, computed } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const router = useRouter()
const route = useRoute()
const authStore = useAuthStore()

const showUserMenu = ref(false)
const isSidebarOpen = ref(true)

// 1. ລວມລາຍການເມນູທັງໝົດ ແລະ ກຳນົດ roles ທີ່ສາມາດເຂົ້າເຖິງໄດ້
const allMenuItems = [
    { name: 'ໜ້າຫຼັກ', path: '/admin', icon: '📊', roles: ['admin'] },
    { name: 'ຂາຍສິນຄ້າ', path: '/admin/pos', icon: '💰', roles: ['admin', 'cashier'] },
    { name: 'ສິນຄ້າ', path: '/admin/products', icon: '📦', roles: ['admin'] },
    { name: 'ຄຳສັ່ງ', path: '/admin/orders', icon: '📝', roles: ['admin', 'cashier'] },
    { name: 'ລາຍງານ', path: '/admin/reports', icon: '📈', roles: ['admin'] },
    { name: 'ຜູ້ໃຊ້', path: '/admin/users', icon: '👥', roles: ['admin'] },
    { name: 'ຕັ້ງຄ່າ', path: '/admin/settings', icon: '⚙️', roles: ['admin'] }
]

// 2. Logic ກັ່ນຕອງເມນູ: ຖ້າ user role ຕົງກັບທີ່ກຳນົດໄວ້ໃນ item.roles ຈຶ່ງຈະສະແດງ
const adminMenu = computed(() => {
    const userRole = authStore.user?.role || 'cashier' // default ເປັນ cashier ຖ້າຍັງບໍ່ໂຫຼດຂໍ້ມູນ
    return allMenuItems.filter(item => item.roles.includes(userRole))
})

const userInitials = computed(() => {
    const user = authStore.user
    return user?.name ? user.name.charAt(0).toUpperCase() : 'U'
})

const toggleUserMenu = () => {
    showUserMenu.value = !showUserMenu.value
}

const logout = () => {
    authStore.logout()
    router.push('/login')
}
</script>

<template>
    <div class="admin-wrapper">
        <aside :class="['sidebar', { 'collapsed': !isSidebarOpen }]">
            <div class="sidebar-header">
                <span v-if="isSidebarOpen" class="logo-text">COFFEE CENTER</span>
                <span v-else class="logo-text">☕</span>
            </div>

            <nav class="sidebar-nav">
                <router-link v-for="item in adminMenu" :key="item.path" :to="item.path" class="nav-item">
                    <span class="icon">{{ item.icon }}</span>
                    <span v-if="isSidebarOpen" class="label">{{ item.name }}</span>
                </router-link>
            </nav>

            <div class="sidebar-footer">
                <div class="profile-section" @click="toggleUserMenu">
                    <div class="avatar-sm">{{ userInitials }}</div>
                    <div v-if="isSidebarOpen" class="user-info-text">
                        <div class="username">{{ authStore.user?.name || 'User' }}</div>
                        <div class="user-role-label">{{ authStore.user?.role }}</div>
                    </div>
                </div>

                <div v-if="showUserMenu" class="user-dropdown-up">
                    <button @click="logout" class="logout-link">🚪 ອອກຈາກລະບົບ</button>
                </div>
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
/* ເພີ່ມ Style ເລັກນ້ອຍໃຫ້ກັບສ່ວນສະແດງ Role */
.user-info-text {
    display: flex;
    flex-direction: column;
}

.user-role-label {
    font-size: 10px;
    color: #64748b;
    text-transform: uppercase;
    font-weight: bold;
}

/* --- Style ເດີມຂອງທ່ານທັງໝົດ --- */
.admin-wrapper {
    display: flex;
    width: 100vw;
    height: 100vh;
    overflow: hidden;
    background-color: #f8fafc;
}

.sidebar {
    width: 260px;
    background-color: #0f172a;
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
    letter-spacing: 1px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.sidebar-nav {
    flex: 1;
    padding: 1.5rem 0.75rem;
}

.nav-item {
    display: flex;
    align-items: center;
    padding: 12px 16px;
    color: #94a3b8;
    text-decoration: none;
    border-radius: 12px;
    margin-bottom: 4px;
    transition: 0.2s;
}

.nav-item:hover,
.router-link-active {
    background-color: #1e293b;
    color: #38bdf8;
}

.sidebar-footer {
    padding: 1rem;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    position: relative;
}

.profile-section {
    display: flex;
    align-items: center;
    gap: 12px;
    cursor: pointer;
    padding: 8px;
    border-radius: 10px;
}

.profile-section:hover {
    background: rgba(255, 255, 255, 0.05);
}

.avatar-sm {
    width: 35px;
    height: 35px;
    background: #38bdf8;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 0.9rem;
}

.user-dropdown-up {
    position: absolute;
    bottom: 70px;
    left: 10px;
    right: 10px;
    background: #1e293b;
    border-radius: 8px;
    padding: 8px;
    box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.2);
}

.logout-link {
    width: 100%;
    border: none;
    background: none;
    color: #ef4444;
    text-align: left;
    padding: 8px;
    cursor: pointer;
    font-weight: bold;
}

.main-content {
    flex: 1;
    position: relative;
    display: flex;
    flex-direction: column;
}

.floating-toggle {
    position: absolute;
    top: 20px;
    left: 20px;
    width: 32px;
    height: 32px;
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    cursor: pointer;
    z-index: 40;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
}

.page-body {
    flex: 1;
    overflow-y: auto;
    padding: 20px;
}
</style>