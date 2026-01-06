<!-- src/views/Setting.vue -->
<template>
    <div class="setting-container">
        <!-- Header -->
        <div class="setting-header">
            <h1>⚙️ ຕັ້ງຄ່າລະບົບ</h1>
            <p>ຈັດການການຕັ້ງຄ່າຮ້ານກາເຟ ແລະ ລະບົບ POS</p>
        </div>

        <!-- Tabs -->
        <div class="setting-tabs">
            <button v-for="tab in tabs" :key="tab.id" :class="['tab-btn', { active: activeTab === tab.id }]"
                @click="activeTab = tab.id">
                {{ tab.icon }} {{ tab.name }}
            </button>
        </div>

        <!-- Tab Content -->
        <div class="tab-content">
            <!-- Shop Settings -->
            <div v-if="activeTab === 'shop'" class="tab-pane">
                <div class="setting-card">
                    <h3>🏪 ຂໍ້ມູນຮ້ານ</h3>
                    <form @submit.prevent="saveShopSettings">
                        <div class="form-group">
                            <label>ຊື່ຮ້ານ</label>
                            <input type="text" v-model="shopSettings.name" placeholder="ປ້ອນຊື່ຮ້ານ">
                        </div>
                        <div class="form-group">
                            <label>ທີ່ຢູ່</label>
                            <textarea v-model="shopSettings.address" rows="3" placeholder="ປ້ອນທີ່ຢູ່"></textarea>
                        </div>
                        <div class="form-group">
                            <label>ເບີໂທລະສັບ</label>
                            <input type="tel" v-model="shopSettings.phone" placeholder="020 XX XXX XXX">
                        </div>
                        <div class="form-group">
                            <label>ເວັບໄຊທ໌</label>
                            <input type="url" v-model="shopSettings.website" placeholder="https://example.com">
                        </div>
                        <div class="form-group">
                            <label>ເວລາເປີດຮ້ານ</label>
                            <div class="time-inputs">
                                <input type="time" v-model="shopSettings.openTime">
                                <span>ເຖິງ</span>
                                <input type="time" v-model="shopSettings.closeTime">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-save">💾 ບັນທຶກ</button>
                    </form>
                </div>

                <div class="setting-card">
                    <h3>🏷️ ຕັ້ງຄ່າການຂາຍ</h3>
                    <div class="form-group">
                        <label class="checkbox-label">
                            <input type="checkbox" v-model="shopSettings.taxEnabled">
                            ໃຊ້ພາສີ VAT
                        </label>
                    </div>
                    <div v-if="shopSettings.taxEnabled" class="form-group">
                        <label>ອັດຕາພາສີ (%)</label>
                        <input type="number" v-model="shopSettings.taxRate" step="0.1" min="0" max="100">
                    </div>
                    <div class="form-group">
                        <label class="checkbox-label">
                            <input type="checkbox" v-model="shopSettings.serviceChargeEnabled">
                            ໃຊ້ຄ່າບໍລິການ
                        </label>
                    </div>
                    <button class="btn btn-save" @click="saveSalesSettings">💾 ບັນທຶກ</button>
                </div>
            </div>

            <!-- Printer Settings -->
            <div v-if="activeTab === 'printer'" class="tab-pane">
                <div class="setting-card">
                    <h3>🖨️ ຕັ້ງຄ່າການພິມ</h3>
                    <div class="form-group">
                        <label>ປະເພດພິນເຕີ</label>
                        <select v-model="printerSettings.type">
                            <option value="thermal">ພິນເຕີ Thermal</option>
                            <option value="normal">ພິນເຕິທຳມະດາ</option>
                            <option value="network">ພິນເຕີເຄືອຂ່າຍ</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>ຊື່ພິນເຕີ</label>
                        <input type="text" v-model="printerSettings.name" placeholder="ປ້ອນຊື່ພິນເຕີ">
                    </div>
                    <div class="form-group">
                        <label>ຂະໜາດເຈ້ຍ</label>
                        <select v-model="printerSettings.paperSize">
                            <option value="58mm">58mm</option>
                            <option value="80mm">80mm</option>
                            <option value="A4">A4</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>ຈຳນວນສຳເນົາ</label>
                        <input type="number" v-model="printerSettings.copies" min="1" max="5">
                    </div>
                    <button class="btn btn-test" @click="testPrint">🖨️ ທົດສອບການພິມ</button>
                    <button class="btn btn-save" @click="savePrinterSettings">💾 ບັນທຶກ</button>
                </div>
            </div>

            <!-- User Management -->
            <div v-if="activeTab === 'user'" class="tab-pane">
                <div class="setting-card">
                    <h3>👥 ຈັດການຜູ້ໃຊ້</h3>
                    <div class="user-list">
                        <div v-for="user in users" :key="user.id" class="user-item">
                            <div class="user-avatar">
                                {{ user.name.charAt(0) }}
                            </div>
                            <div class="user-info">
                                <h4>{{ user.name }}</h4>
                                <p>{{ user.role }}</p>
                            </div>
                            <div class="user-actions">
                                <button class="btn-icon" title="ແກ້ໄຂ">
                                    ✏️
                                </button>
                                <button class="btn-icon" title="ລຶບ" @click="deleteUser(user.id)">
                                    🗑️
                                </button>
                            </div>
                        </div>
                    </div>
                    <button class="btn btn-add" @click="showAddUser = true">
                        👤 ເພີ່ມຜູ້ໃຊ້ໃໝ່
                    </button>
                </div>

                <!-- Add User Modal (Simplified) -->
                <div v-if="showAddUser" class="modal">
                    <div class="modal-content">
                        <h3>👤 ເພີ່ມຜູ້ໃຊ້ໃໝ່</h3>
                        <form @submit.prevent="addUser">
                            <div class="form-group">
                                <label>ຊື່ຜູ້ໃຊ້</label>
                                <input type="text" v-model="newUser.name" required>
                            </div>
                            <div class="form-group">
                                <label>ອີເມວ</label>
                                <input type="email" v-model="newUser.email" required>
                            </div>
                            <div class="form-group">
                                <label>ບົດບາດ</label>
                                <select v-model="newUser.role">
                                    <option value="admin">ຜູ້ເບິ່ງແຍງລະບົບ</option>
                                    <option value="manager">ຜູ້ຈັດການ</option>
                                    <option value="staff">ພະນັກງານ</option>
                                    <option value="cashier">ແຄສຊີເຢີ</option>
                                </select>
                            </div>
                            <div class="modal-actions">
                                <button type="button" class="btn btn-cancel" @click="showAddUser = false">
                                    ຍົກເລີກ
                                </button>
                                <button type="submit" class="btn btn-save">
                                    ເພີ່ມ
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Backup & Restore -->
            <div v-if="activeTab === 'backup'" class="tab-pane">
                <div class="setting-card">
                    <h3>💾 ສຳຮອງ ແລະ ກູ້ຄືນຂໍ້ມູນ</h3>
                    <div class="backup-actions">
                        <button class="btn btn-backup" @click="createBackup">
                            📂 ສ້າງສຳຮອງ
                        </button>
                        <button class="btn btn-restore" @click="restoreBackup">
                            🔄 ກູ້ຄືນຂໍ້ມູນ
                        </button>
                    </div>
                    <div class="backup-list">
                        <h4>ລາຍການສຳຮອງລ່າສຸດ</h4>
                        <div v-for="backup in backups" :key="backup.id" class="backup-item">
                            <div class="backup-info">
                                <span class="backup-name">{{ backup.name }}</span>
                                <span class="backup-date">{{ backup.date }}</span>
                                <span class="backup-size">{{ backup.size }}</span>
                            </div>
                            <button class="btn-icon" @click="downloadBackup(backup.id)">
                                ⬇️
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive } from 'vue'

// Tabs
const tabs = ref([
    { id: 'shop', name: 'ຮ້ານ', icon: '🏪' },
    { id: 'printer', name: 'ພິນເຕີ', icon: '🖨️' },
    { id: 'user', name: 'ຜູ້ໃຊ້', icon: '👥' },
    { id: 'backup', name: 'ສຳຮອງ', icon: '💾' },
])

const activeTab = ref('shop')

// Shop Settings
const shopSettings = reactive({
    name: 'Coffee Shop POS',
    address: 'ບ້ານສີສະຫວາດ, ເມືອງສີໂຄດຕະບອງ, ນະຄອນຫຼວງວຽງຈັນ',
    phone: '020 12345678',
    website: 'https://coffeeshop.com',
    openTime: '07:00',
    closeTime: '22:00',
    taxEnabled: true,
    taxRate: 10,
    serviceChargeEnabled: false
})

// Printer Settings
const printerSettings = reactive({
    type: 'thermal',
    name: 'EPSON TM-T88V',
    paperSize: '80mm',
    copies: 1
})

// Users
const users = ref([
    { id: 1, name: 'ສົມພອນ', email: 'somphone@example.com', role: 'admin' },
    { id: 2, name: 'ວິໄລ', email: 'vilay@example.com', role: 'manager' },
    { id: 3, name: 'ພູນີ', email: 'phounee@example.com', role: 'cashier' },
    { id: 4, name: 'ທິບ', email: 'thip@example.com', role: 'staff' },
])

const showAddUser = ref(false)
const newUser = reactive({
    name: '',
    email: '',
    role: 'staff'
})

// Backups
const backups = ref([
    { id: 1, name: 'backup_20240320.db', date: '2024-03-20 18:30', size: '15.2 MB' },
    { id: 2, name: 'backup_20240319.db', date: '2024-03-19 18:30', size: '14.8 MB' },
    { id: 3, name: 'backup_20240318.db', date: '2024-03-18 18:30', size: '14.5 MB' },
])

// Methods
const saveShopSettings = () => {
    alert('ບັນທຶກຂໍ້ມູນຮ້ານສຳເລັດ!')
    console.log('Shop settings:', shopSettings)
}

const saveSalesSettings = () => {
    alert('ບັນທຶກຕັ້ງຄ່າການຂາຍສຳເລັດ!')
}

const savePrinterSettings = () => {
    alert('ບັນທຶກຕັ້ງຄ່າພິນເຕີສຳເລັດ!')
    console.log('Printer settings:', printerSettings)
}

const testPrint = () => {
    alert('ກຳລັງທົດສອບການພິມ...')
}

const deleteUser = (userId) => {
    if (confirm('ທ່ານແນ່ໃຈທີ່ຈະລຶບຜູ້ໃຊ້ນີ້?')) {
        users.value = users.value.filter(user => user.id !== userId)
        alert('ລຶບຜູ້ໃຊ້ສຳເລັດ!')
    }
}

const addUser = () => {
    const newId = users.value.length + 1
    users.value.push({
        id: newId,
        ...newUser
    })
    showAddUser.value = false
    resetNewUser()
    alert('ເພີ່ມຜູ້ໃຊ້ໃໝ່ສຳເລັດ!')
}

const resetNewUser = () => {
    newUser.name = ''
    newUser.email = ''
    newUser.role = 'staff'
}

const createBackup = () => {
    alert('ກຳລັງສ້າງສຳຮອງຂໍ້ມູນ...')
}

const restoreBackup = () => {
    if (confirm('ທ່ານແນ່ໃຈທີ່ຈະກູ້ຄືນຂໍ້ມູນ? ຂໍ້ມູນປະຈຸບັນຈະຖືກທຳລາຍ!')) {
        alert('ກຳລັງກູ້ຄືນຂໍ້ມູນ...')
    }
}

const downloadBackup = (backupId) => {
    alert(`ກຳລັງດາວໂຫຼດສຳຮອງ ID: ${backupId}`)
}
</script>

<style scoped>
.setting-container {
    padding: 20px;
    background-color: #f5f5f5;
    min-height: 100vh;
}

.setting-header {
    margin-bottom: 30px;
}

.setting-header h1 {
    margin-bottom: 10px;
    color: #333;
}

.setting-header p {
    color: #666;
    margin: 0;
}

.setting-tabs {
    display: flex;
    gap: 10px;
    margin-bottom: 30px;
    flex-wrap: wrap;
}

.tab-btn {
    padding: 12px 24px;
    background: white;
    border: 2px solid #ddd;
    border-radius: 8px;
    cursor: pointer;
    font-size: 16px;
    font-weight: 500;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    gap: 8px;
}

.tab-btn:hover {
    border-color: #4CAF50;
    background-color: #f1f8e9;
}

.tab-btn.active {
    background-color: #4CAF50;
    color: white;
    border-color: #4CAF50;
}

.tab-content {
    background: white;
    border-radius: 10px;
    padding: 30px;
    box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
}

.tab-pane {
    animation: fadeIn 0.3s;
}

@keyframes fadeIn {
    from {
        opacity: 0;
    }

    to {
        opacity: 1;
    }
}

.setting-card {
    margin-bottom: 30px;
    padding-bottom: 30px;
    border-bottom: 1px solid #eee;
}

.setting-card:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.setting-card h3 {
    margin-bottom: 20px;
    color: #333;
    display: flex;
    align-items: center;
    gap: 10px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #555;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 10px 15px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 16px;
    transition: border 0.3s;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #4CAF50;
}

.time-inputs {
    display: flex;
    align-items: center;
    gap: 10px;
}

.time-inputs span {
    color: #666;
}

.checkbox-label {
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
}

.checkbox-label input {
    width: auto;
}

.btn {
    padding: 10px 20px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 16px;
    font-weight: 500;
    transition: background 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}

.btn-save {
    background-color: #4CAF50;
    color: white;
}

.btn-save:hover {
    background-color: #388E3C;
}

.btn-test {
    background-color: #2196F3;
    color: white;
    margin-right: 10px;
}

.btn-test:hover {
    background-color: #1976D2;
}

.btn-add {
    background-color: #9C27B0;
    color: white;
}

.btn-add:hover {
    background-color: #7B1FA2;
}

.btn-backup {
    background-color: #FF9800;
    color: white;
    margin-right: 10px;
}

.btn-restore {
    background-color: #795548;
    color: white;
}

.btn-cancel {
    background-color: #9E9E9E;
    color: white;
}

.btn-icon {
    background: none;
    border: none;
    cursor: pointer;
    font-size: 18px;
    padding: 5px;
    border-radius: 4px;
}

.btn-icon:hover {
    background-color: #f0f0f0;
}

.user-list {
    margin-bottom: 20px;
}

.user-item {
    display: flex;
    align-items: center;
    padding: 15px;
    border: 1px solid #eee;
    border-radius: 8px;
    margin-bottom: 10px;
}

.user-avatar {
    width: 40px;
    height: 40px;
    background-color: #4CAF50;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    margin-right: 15px;
}

.user-info {
    flex: 1;
}

.user-info h4 {
    margin: 0 0 5px 0;
    color: #333;
}

.user-info p {
    margin: 0;
    color: #666;
    font-size: 14px;
}

.user-actions {
    display: flex;
    gap: 10px;
}

.modal {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(0, 0, 0, 0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1000;
}

.modal-content {
    background: white;
    padding: 30px;
    border-radius: 10px;
    width: 100%;
    max-width: 500px;
}

.modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 20px;
}

.backup-actions {
    margin-bottom: 30px;
}

.backup-list {
    margin-top: 20px;
}

.backup-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 15px;
    border: 1px solid #eee;
    border-radius: 6px;
    margin-bottom: 10px;
}

.backup-info {
    display: flex;
    gap: 20px;
    align-items: center;
}

.backup-name {
    font-weight: 500;
}

.backup-date,
.backup-size {
    color: #666;
    font-size: 14px;
}

@media (max-width: 768px) {
    .setting-tabs {
        flex-direction: column;
    }

    .tab-btn {
        width: 100%;
        justify-content: center;
    }

    .time-inputs {
        flex-direction: column;
        align-items: flex-start;
    }

    .backup-info {
        flex-direction: column;
        align-items: flex-start;
        gap: 5px;
    }
}
</style>