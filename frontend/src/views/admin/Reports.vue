<!-- src/views/Report.vue -->
<template>
    <div class="report-container">
        <!-- Header -->
        <div class="report-header">
            <h1>📊 ລາຍງານການຂາຍ</h1>
            <div class="header-actions">
                <button class="btn btn-print" @click="printReport">
                    🖨️ ພິມລາຍງານ
                </button>
                <button class="btn btn-export" @click="exportExcel">
                    📥 ສົ່ງອອກ Excel
                </button>
            </div>
        </div>

        <!-- Date Filter -->
        <div class="date-filter">
            <div class="filter-group">
                <label>ແຕ່ວັນທີ:</label>
                <input type="date" v-model="startDate" class="date-input">
            </div>
            <div class="filter-group">
                <label>ຫາວັນທີ:</label>
                <input type="date" v-model="endDate" class="date-input">
            </div>
            <button class="btn btn-filter" @click="filterData">
                🔍 ຄົ້ນຫາ
            </button>
            <button class="btn btn-reset" @click="resetFilter">
                🔄 ລີເຊັດ
            </button>
        </div>

        <!-- Summary Cards -->
        <div class="summary-cards">
            <div class="card">
                <div class="card-icon">💰</div>
                <div class="card-content">
                    <h3>ລາຍຮັບທັງໝົດ</h3>
                    <p class="amount">{{ formatCurrency(totalRevenue) }}</p>
                </div>
            </div>
            <div class="card">
                <div class="card-icon">📦</div>
                <div class="card-content">
                    <h3>ຈຳນວນອໍເດີ</h3>
                    <p class="amount">{{ totalOrders }} ອໍເດີ</p>
                </div>
            </div>
            <div class="card">
                <div class="card-icon">☕</div>
                <div class="card-content">
                    <h3>ເຄື່ອງດື່ມຂາຍດີ</h3>
                    <p class="amount">{{ topProduct }}</p>
                </div>
            </div>
            <div class="card">
                <div class="card-icon">📈</div>
                <div class="card-content">
                    <h3>ເພີ່ມຂຶ້ນ</h3>
                    <p class="amount" :class="{ positive: growth > 0, negative: growth < 0 }">
                        {{ growth > 0 ? '+' : '' }}{{ growth }}%
                    </p>
                </div>
            </div>
        </div>

        <!-- Charts -->
        <div class="chart-section">
            <div class="chart-container">
                <h3>📈 ການຂາຍຕາມວັນ</h3>
                <div class="chart-placeholder">
                    <!-- ຈະໃສ່ Chart ທີ່ນີ້ (Chart.js, ApexCharts, ແລະ ອື່ນໆ) -->
                    <p>ກະທູ້ສະແດງການຂາຍຕາມວັນ</p>
                </div>
            </div>
            <div class="chart-container">
                <h3>🍵 ຍອດຂາຍແບ່ງຕາມປະເພດ</h3>
                <div class="chart-placeholder">
                    <!-- ຈະໃສ່ Pie Chart ທີ່ນີ້ -->
                    <p>ກະທູ້ Pie Chart ສະແດງຍອດຂາຍ</p>
                </div>
            </div>
        </div>

        <!-- Sales Table -->
        <div class="sales-table">
            <h3>📋 ລາຍການຂາຍ</h3>
            <table>
                <thead>
                    <tr>
                        <th>ວັນທີ</th>
                        <th>ເລກທີອໍເດີ</th>
                        <th>ລູກຄ້າ</th>
                        <th>ຈຳນວນ</th>
                        <th>ລວມ</th>
                        <th>ສະຖານະ</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="order in filteredOrders" :key="order.id">
                        <td>{{ order.date }}</td>
                        <td>#{{ order.orderId }}</td>
                        <td>{{ order.customer }}</td>
                        <td>{{ order.items }} ລາຍການ</td>
                        <td>{{ formatCurrency(order.total) }}</td>
                        <td>
                            <span class="status" :class="order.status">
                                {{ order.status }}
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'

// Data
const startDate = ref('2024-01-01')
const endDate = ref('2024-12-31')

// Sample data
const orders = ref([
    { id: 1, date: '2024-03-20', orderId: '1001', customer: 'ສົມພອນ', items: 3, total: 65000, status: 'success' },
    { id: 2, date: '2024-03-20', orderId: '1002', customer: 'ວິໄລ', items: 2, total: 45000, status: 'success' },
    { id: 3, date: '2024-03-19', orderId: '1003', customer: 'ພູນີ', items: 5, total: 120000, status: 'success' },
    { id: 4, date: '2024-03-19', orderId: '1004', customer: 'ທິບ', items: 1, total: 25000, status: 'success' },
    { id: 5, date: '2024-03-18', orderId: '1005', customer: 'ແສງດາ', items: 4, total: 85000, status: 'success' },
])

// Computed
const filteredOrders = computed(() => {
    return orders.value.filter(order => {
        const orderDate = new Date(order.date)
        const start = new Date(startDate.value)
        const end = new Date(endDate.value)
        return orderDate >= start && orderDate <= end
    })
})

const totalRevenue = computed(() => {
    return filteredOrders.value.reduce((sum, order) => sum + order.total, 0)
})

const totalOrders = computed(() => filteredOrders.value.length)

const topProduct = computed(() => {
    // Logic for top product
    return 'ກາເຟເຢັນ'
})

const growth = computed(() => {
    // Calculate growth percentage
    return 15.5 // Example
})

// Methods
const formatCurrency = (amount) => {
    return new Intl.NumberFormat('lo-LA', {
        style: 'currency',
        currency: 'LAK'
    }).format(amount)
}

const printReport = () => {
    window.print()
}

const exportExcel = () => {
    alert('ກຳລັງສົ່ງອອກໄຟລ໌ Excel...')
}

const filterData = () => {
    console.log('ກຳລັງຄົ້ນຫາຂໍ້ມູນ...', startDate.value, endDate.value)
}

const resetFilter = () => {
    startDate.value = '2024-01-01'
    endDate.value = '2024-12-31'
}

onMounted(() => {
    console.log('Report page loaded')
})
</script>

<style scoped>
.report-container {
    padding: 20px;
    background-color: #f5f5f5;
    min-height: 100vh;
}

.report-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.header-actions {
    display: flex;
    gap: 10px;
}

.btn {
    padding: 10px 20px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
    display: flex;
    align-items: center;
    gap: 8px;
}

.btn-print {
    background-color: #4CAF50;
    color: white;
}

.btn-export {
    background-color: #2196F3;
    color: white;
}

.btn-filter {
    background-color: #FF9800;
    color: white;
}

.btn-reset {
    background-color: #9E9E9E;
    color: white;
}

.date-filter {
    display: flex;
    gap: 20px;
    align-items: center;
    background: white;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 30px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.filter-group {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.date-input {
    padding: 8px 12px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 14px;
}

.summary-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.card {
    background: white;
    padding: 20px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    gap: 20px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.card-icon {
    font-size: 40px;
}

.card-content h3 {
    margin: 0 0 5px 0;
    color: #666;
    font-size: 14px;
}

.amount {
    font-size: 24px;
    font-weight: bold;
    margin: 0;
}

.positive {
    color: #4CAF50;
}

.negative {
    color: #F44336;
}

.chart-section {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 30px;
}

@media (max-width: 1024px) {
    .chart-section {
        grid-template-columns: 1fr;
    }
}

.chart-container {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.chart-placeholder {
    height: 300px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f9f9f9;
    border-radius: 5px;
    color: #999;
}

.sales-table {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

th,
td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #eee;
}

th {
    background-color: #f8f9fa;
    font-weight: bold;
    color: #333;
}

tr:hover {
    background-color: #f5f5f5;
}

.status {
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

.status.success {
    background-color: #d4edda;
    color: #155724;
}
</style>