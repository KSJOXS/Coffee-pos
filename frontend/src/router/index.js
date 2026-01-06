import { createRouter, createWebHistory } from 'vue-router'

const routes = [
    // 🚀 ພາກສ່ວນຂອງລູກຄ້າ (Customer) - ໃຊ້ CustomerLayout ທີ່ມີ Sidebar ສະເພາະ
    {
        path: '/order',
        // ເອົາ Layout ອອກຈາກບ່ອນນີ້ ເພາະ App.vue ຈັດການໃຫ້ແລ້ວ
        children: [
            {
                path: '',
                name: 'CustomerOrder',
                component: () => import('@/views/customer/OrderMenu.vue'),
                meta: { layout: 'CustomerLayout' } // 👈 ໃສ່ meta ບອກ App.vue
            },
            {
                path: 'history',
                name: 'OrderHistory',
                component: () => import('@/views/customer/OrderHistory.vue'),
                meta: { layout: 'CustomerLayout' } // 👈 ໃສ່ meta ບອກ App.vue
            }
        ]
    },

    // ໜ້າ Login
    {
        path: '/login',
        name: 'Login',
        component: () => import('@/views/auth/Login.vue'),
        meta: { layout: 'AuthLayout', requiresGuest: true }
    },

    // ພາກສ່ວນຂອງ Admin
    {
        path: '/admin',
        meta: { layout: 'AdminLayout', requiresAuth: true, role: 'admin' },
        children: [
            { path: '', name: 'AdminDashboard', component: () => import('@/views/admin/Dashboard.vue') },
            { path: 'pos', name: 'AdminPOS', component: () => import('@/views/admin/pos.vue') },
            { path: 'products', name: 'AdminProducts', component: () => import('@/views/admin/Products.vue') },
            { path: 'users', name: 'AdminUsers', component: () => import('@/views/admin/Users.vue') },
        ]
    },

    // ພາກສ່ວນຂອງ User / Cashier / Staff
    {
        path: '/user',
        meta: {
            layout: 'UserLayout',
            requiresAuth: true,
            roles: ['cashier', 'staff', 'admin']
        },
        children: [
            { path: '', name: 'UserDashboard', component: () => import('@/views/user/Dashboard.vue') },
            { path: 'pos', name: 'UserPOS', component: () => import('@/views/admin/pos.vue') },
            { path: 'orders', name: 'UserOrders', component: () => import('@/views/user/Orders.vue') }
        ]
    },

    // Redirect
    { path: '/', redirect: '/login' },
    { path: '/:pathMatch(.*)*', redirect: '/login' }
]

const router = createRouter({
    history: createWebHistory(),
    routes
})

/**
 * 🛡️ Navigation Guard
 */
router.beforeEach((to, from, next) => {
    const token = localStorage.getItem('token');
    const savedUser = localStorage.getItem('user');
    let user = null;

    if (savedUser) {
        try { user = JSON.parse(savedUser); } catch (e) { user = null; }
    }

    // 1. ປ່ອຍໃຫ້ເຂົ້າໜ້າ Public (ໜ້າລູກຄ້າ) ໂດຍບໍ່ຕ້ອງກວດສອບ
    // ກວດສອບຈາກ path ທີ່ຂຶ້ນຕົ້ນດ້ວຍ /order
    if (to.path.startsWith('/order')) {
        return next();
    }

    // 2. ກວດສອບໜ້າທີ່ຕ້ອງ Login
    if (to.meta.requiresAuth) {
        if (!token || !user) {
            return next('/login');
        }

        const userRole = user.role;

        // ຖ້າເປັນໜ້າ Admin ແຕ່ Role ບໍ່ແມ່ນ admin
        if (to.meta.role === 'admin' && userRole !== 'admin') {
            return next('/user');
        }

        // ກວດສອບ Roles ທີ່ກຳນົດໄວ້ໃນ Array
        if (to.meta.roles && !to.meta.roles.includes(userRole)) {
            return next(userRole === 'admin' ? '/admin' : '/login');
        }
    }

    // 3. ກວດສອບໜ້າ Guest (Login ແລ້ວ ຫ້າມເຂົ້າໜ້າ Login ຄືນ)
    if (to.meta.requiresGuest && token && user) {
        return next(user.role === 'admin' ? '/admin' : '/user');
    }

    next();
});

export default router;