<template>
    <div class="admin-dashboard">
        <div class="dashboard-header card-shadow">
            <div class="header-content">
                <div class="title-area">
                    <h1 class="dashboard-title lao-char">📊 ພາບລວມຮ້ານກາເຟ</h1>
                    <p class="dashboard-subtitle lao-char">{{ currentDate }}</p>
                </div>
                <div class="header-actions">
                    <button @click="fetchDashboardData" class="action-btn refresh" :class="{ 'spinning': isLoading }"
                        :disabled="isLoading" title="ໂຫຼດຂໍ້ມູນຄືນ">
                        🔄
                    </button>
                    <div class="user-profile-mini">
                        <span class="lao-char admin-name">ຜູ້ດູແລລະບົບ</span>
                        <div class="avatar">AD</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="stats-grid">
            <div v-for="stat in stats" :key="stat.id" class="stat-card" :style="{ '--card-color': stat.color }">
                <div class="stat-header">
                    <div class="stat-icon">{{ stat.icon }}</div>
                    <div class="stat-trend" :class="stat.trend >= 0 ? 'positive' : 'negative'">
                        {{ stat.trend >= 0 ? '↑' : '↓' }} {{ Math.abs(stat.trend).toFixed(1) }}%
                    </div>
                </div>
                <div class="stat-content">
                    <h3 class="stat-title lao-char">{{ stat.title }}</h3>
                    <p class="stat-value">
                        <template v-if="!isLoading">{{ formatPrice(stat.value) }}{{ stat.unit }}</template>
                        <span v-else class="loading-placeholder">...</span>
                    </p>
                    <p class="stat-period lao-char">ທຽບກັບມື້ວານນີ້</p>
                </div>
            </div>
        </div>

        <div class="data-grid">
            <div class="chart-card card-shadow">
                <div class="card-header-flex">
                    <h3 class="lao-char">📈 ຍອດຂາຍ 7 ມື້ຜ່ານມາ</h3>
                </div>
                <div class="chart-container">
                    <div class="chart-bars" v-if="salesChart.length > 0">
                        <div v-for="(bar, index) in salesChart" :key="index" class="chart-bar-wrapper">
                            <div class="bar-tooltip lao-char">{{ formatK(bar.value) }}</div>
                            <div class="bar-fill" :style="{ height: (bar.value / maxSales * 100) + '%' }"></div>
                            <div class="bar-label lao-char">{{ bar.day }}</div>
                        </div>
                    </div>
                    <div v-else class="no-data-msg lao-char">
                        {{ isLoading ? 'ກຳລັງໂຫຼດ...' : 'ບໍ່ມີຂໍ້ມູນການຂາຍ' }}
                    </div>
                </div>
            </div>

            <div class="products-card card-shadow">
                <div class="card-header-flex">
                    <h3 class="lao-char">🏆 ເຄື່ອງດື່ມຂາຍດີ</h3>
                    <router-link to="/admin/products" class="view-all lao-char">ທັງໝົດ →</router-link>
                </div>
                <div class="products-list">
                    <div v-for="(product, index) in topProducts" :key="product.id" class="product-item">
                        <div class="product-rank" :class="'rank-' + (index + 1)">{{ index + 1 }}</div>
                        <div class="product-info">
                            <h4 class="lao-char">{{ product.name }}</h4>
                            <p class="product-sales lao-char">ຂາຍໄດ້ {{ product.total_qty || 0 }} ແກ້ວ</p>
                        </div>
                        <div class="product-revenue">{{ formatK(product.total_revenue || 0) }}</div>
                    </div>
                    <div v-if="topProducts.length === 0 && !isLoading" class="no-data-msg lao-char"
                        style="padding: 20px; text-align: center;">
                        ບໍ່ມີຂໍ້ມູນສິນຄ້າ
                    </div>
                </div>
            </div>
        </div>

        <div class="bottom-grid">
            <div class="orders-card card-shadow full-width">
                <div class="card-header-flex">
                    <h3 class="lao-char">📋 ຄຳສັ່ງລ່າສຸດ</h3>
                    <router-link to="/admin/orders" class="view-all lao-char">ເບິ່ງປະຫວັດການຂາຍ →</router-link>
                </div>
                <div class="table-responsive">
                    <table class="modern-table">
                        <thead>
                            <tr>
                                <th class="lao-char">ເລກທີບິນ</th>
                                <th class="lao-char">ເວລາ</th>
                                <th class="lao-char">ລາຍການ</th>
                                <th class="lao-char">ລວມທັງໝົດ</th>
                                <th class="lao-char">ສະຖານະ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="order in recentOrders" :key="order.id">
                                <td class="order-id">#{{ order.id }}</td>
                                <td>{{ formatTime(order.created_at) }}</td>
                                <td class="lao-char">{{ order.items_summary || 'ລາຍການສິນຄ້າ' }}</td>
                                <td class="amount-text">{{ formatPrice(order.total_amount) }} ກີບ</td>
                                <td>
                                    <span class="status-badge" :class="order.status">
                                        {{ getStatusText(order.status) }}
                                    </span>
                                </td>
                            </tr>
                            <tr v-if="recentOrders.length === 0 && !isLoading">
                                <td colspan="5" style="text-align: center; padding: 20px;" class="lao-char">
                                    ບໍ່ມີລາຍການສັ່ງຊື້
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import api from '@/services/api'

// --- State Management (Clean & Minimal) ---
const isLoading = ref(false)
const stats = ref([
    { id: 1, title: 'ຍອດຂາຍມື້ນີ້', value: 0, unit: ' ກີບ', icon: '💰', color: '#10B981', trend: 0 },
    { id: 2, title: 'ອໍເດີມື້ນີ້', value: 0, unit: ' ບິນ', icon: '☕', color: '#3B82F6', trend: 0 },
    { id: 3, title: 'ລູກຄ້າໃໝ່', value: 0, unit: ' ຄົນ', icon: '👥', color: '#8B5CF6', trend: 0 },
    { id: 4, title: 'ສິນຄ້າໃນສະຕັອກ', value: 0, unit: ' ຊິ້ນ', icon: '📦', color: '#F59E0B', trend: 0 }
])
const salesChart = ref([])
const topProducts = ref([])
const recentOrders = ref([])

// --- Computed ---
const currentDate = computed(() => {
    return new Date().toLocaleDateString('lo-LA', {
        year: 'numeric', month: 'long', day: 'numeric', weekday: 'long'
    })
})

const maxSales = computed(() => {
    const values = salesChart.value.map(s => s.value)
    return values.length > 0 ? Math.max(...values) : 1
})

// --- Helper Functions ---
const formatPrice = (value) => new Intl.NumberFormat().format(value || 0)
const formatK = (value) => {
    if (!value) return '0'
    return value >= 1000 ? (value / 1000).toFixed(1) + 'K' : value
}
const formatTime = (dateStr) => {
    if (!dateStr) return '--:--'
    const date = new Date(dateStr)
    return date.toLocaleTimeString('lo-LA', { hour: '2-digit', minute: '2-digit' })
}
const getStatusText = (status) => {
    const statuses = { 'completed': 'ສຳເລັດ', 'processing': 'ກຳລັງປຸງ', 'pending': 'ລໍຖ້າ' }
    return statuses[status] || status
}

// --- 🔥 API Logic (No Fake Data) ---
const fetchDashboardData = async () => {
    isLoading.value = true
    try {
        const response = await api.get('/dashboard-stats')
        const data = response.data

        // Update state directly from API response
        stats.value[0].value = data.today_sales || 0
        stats.value[0].trend = data.sales_trend || 0
        stats.value[1].value = data.today_orders || 0
        stats.value[1].trend = data.orders_trend || 0
        stats.value[2].value = data.new_customers || 0
        stats.value[3].value = data.stock_count || 0

        salesChart.value = data.weekly_sales || []
        topProducts.value = data.top_products || []
        recentOrders.value = data.recent_orders || []

    } catch (error) {
        console.error("Dashboard API Error:", error)
    } finally {
        isLoading.value = false
    }
}

onMounted(fetchDashboardData)
</script>

<style scoped>
/* (Style ຂອງທ່ານຄືເກົ່າ ບໍ່ມີການປ່ຽນແປງ) */
.admin-dashboard {
    padding: 24px;
    background-color: #f8fafc;
    min-height: 100vh;
    width: 100%;
    box-sizing: border-box;
}

.dashboard-header {
    background: white;
    padding: 20px;
    border-radius: 16px;
    margin-bottom: 24px;
}

.header-content {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.dashboard-title {
    font-size: 24px;
    font-weight: bold;
    margin: 0;
    color: #1e293b;
}

.header-actions {
    display: flex;
    gap: 15px;
    align-items: center;
}

.action-btn {
    background: none;
    border: none;
    font-size: 20px;
    cursor: pointer;
    transition: transform 0.3s;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 24px;
}

.data-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 24px;
    margin-bottom: 24px;
}

.card-shadow {
    background: white;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}

.stat-card {
    background: white;
    border-radius: 16px;
    padding: 20px;
    border-left: 5px solid var(--card-color);
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
}

.stat-header {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
}

.stat-value {
    font-size: 22px;
    font-weight: 800;
    margin: 10px 0;
}

.chart-container {
    height: 200px;
    display: flex;
    align-items: flex-end;
    padding-top: 20px;
    justify-content: center;
}

.chart-bars {
    display: flex;
    width: 100%;
    height: 100%;
    align-items: flex-end;
    gap: 10px;
}

.chart-bar-wrapper {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
}

.bar-fill {
    width: 80%;
    background: #4f46e5;
    border-radius: 4px 4px 0 0;
    transition: height 0.5s ease;
}

.table-responsive {
    overflow-x: auto;
    width: 100%;
}

.modern-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

.modern-table th {
    text-align: left;
    padding: 12px;
    border-bottom: 2px solid #f1f5f9;
    color: #64748b;
}

.modern-table td {
    padding: 12px;
    border-bottom: 1px solid #f1f5f9;
}

.lao-char {
    font-family: 'Noto Sans Lao', sans-serif;
}

.spinning {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    from {
        transform: rotate(0deg);
    }

    to {
        transform: rotate(360deg);
    }
}

.status-badge {
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
}

.status-badge.completed {
    background: #dcfce7;
    color: #166534;
}

.status-badge.processing {
    background: #dbeafe;
    color: #1e40af;
}

.status-badge.pending {
    background: #fef3c7;
    color: #92400e;
}

@media (max-width: 1024px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .data-grid {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 600px) {
    .stats-grid {
        grid-template-columns: 1fr;
    }
}
</style>