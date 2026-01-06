<template>
    <div class="product-management">
        <div class="page-header card-shadow">
            <div class="header-content">
                <h1 class="lao-char">📦 ຈັດການສິນຄ້າ</h1>
                <button @click="openAddModal" class="add-btn lao-char">+ ເພີ່ມສິນຄ້າໃໝ່</button>
            </div>
        </div>

        <div class="table-card card-shadow">
            <div class="table-responsive">
                <table class="modern-table">
                    <thead>
                        <tr class="lao-char">
                            <th>ຮູບພາບ</th>
                            <th>ຊື່ສິນຄ້າ</th>
                            <th>ໝວດໝູ່</th>
                            <th>ລາຄາ</th>
                            <th>ສະຕັອກ</th>
                            <th>ຈັດການ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="product in products" :key="product.id">
                            <td>
                                <img :src="product.image_url || 'https://via.placeholder.com/50'"
                                    class="product-img-mini"
                                    @error="(e) => e.target.src = 'https://via.placeholder.com/50'" />
                            </td>
                            <td class="lao-char font-bold">{{ product.name }}</td>
                            <td class="lao-char">{{ product.category?.name || 'ທົ່ວໄປ' }}</td>
                            <td class="price-text">{{ formatPrice(product.price) }} ກີບ</td>
                            <td>
                                <span :class="['stock-badge', product.stock <= 5 ? 'low' : 'ok']">
                                    {{ product.stock }}
                                </span>
                            </td>
                            <td class="actions">
                                <button @click="editProduct(product)" class="btn-edit">✏️</button>
                                <button @click="deleteProduct(product.id)" class="btn-delete">🗑️</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div v-if="showModal" class="modal-overlay">
            <div class="modal-content card-shadow">
                <h2 class="lao-char">{{ isEdit ? 'ແກ້ໄຂສິນຄ້າ' : 'ເພີ່ມສິນຄ້າໃໝ່' }}</h2>
                <form @submit.prevent="saveProduct">
                    <div class="form-group">
                        <label class="lao-char">ຮູບພາບສິນຄ້າ</label>
                        <div class="image-upload-area">
                            <img v-if="imagePreview" :src="imagePreview" class="preview-img" />
                            <div v-else class="upload-placeholder lao-char">ກະລຸນາເລືອກຮູບ</div>
                            <input type="file" @change="handleFileUpload" accept="image/*" class="file-input" />
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="lao-char">ຊື່ສິນຄ້າ</label>
                        <input v-model="form.name" type="text" required class="lao-char" />
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="lao-char">ລາຄາ</label>
                            <input v-model.number="form.price" type="number" required />
                        </div>
                        <div class="form-group">
                            <label class="lao-char">ຈຳນວນສະຕັອກ</label>
                            <input v-model.number="form.stock" type="number" required />
                        </div>
                    </div>

                    <div class="modal-actions">
                        <button type="button" @click="closeModal" class="btn-cancel lao-char">ຍົກເລີກ</button>
                        <button type="submit" class="btn-save lao-char">ບັນທຶກຂໍ້ມູນ</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import api from '@/services/api'

const products = ref([])
const showModal = ref(false)
const isEdit = ref(false)
const imageFile = ref(null)
const imagePreview = ref(null)

const form = ref({ id: null, name: '', price: 0, stock: 0 })

const formatPrice = (value) => new Intl.NumberFormat().format(value || 0)

const fetchProducts = async () => {
    try {
        const response = await api.get('/products')
        products.value = response.data
    } catch (error) {
        console.error("Error fetching products:", error)
    }
}

// ຈັດການການເລືອກໄຟລ໌
const handleFileUpload = (event) => {
    const file = event.target.files[0]
    if (file) {
        imageFile.value = file
        imagePreview.value = URL.createObjectURL(file) // ສ້າງ URL ຊົ່ວຄາວມາ Preview
    }
}

const openAddModal = () => {
    isEdit.value = false
    form.value = { id: null, name: '', price: 0, stock: 0 }
    imageFile.value = null
    imagePreview.value = null
    showModal.value = true
}

const editProduct = (product) => {
    isEdit.value = true
    form.value = { ...product }
    imagePreview.value = product.image_url // ເອົາຮູບເກົ່າມາໂຊ
    imageFile.value = null
    showModal.value = true
}

const closeModal = () => {
    showModal.value = false
    imagePreview.value = null
    imageFile.value = null
}

const saveProduct = async () => {
    try {
        // ສ້າງ FormData ເພື່ອສົ່ງໄຟລ໌
        const formData = new FormData()
        formData.append('name', form.value.name)
        formData.append('price', form.value.price)
        formData.append('stock', form.value.stock)

        if (imageFile.value) {
            formData.append('image', imageFile.value)
        }

        if (isEdit.value) {
            // Laravel ບາງເວີຊັນມີບັນຫາກັບ PUT + FormData, ໃຫ້ໃຊ້ POST ແລ້ວຕື່ມ _method: 'PUT'
            formData.append('_method', 'PUT')
            await api.post(`/products/${form.value.id}`, formData, {
                headers: { 'Content-Type': 'multipart/form-data' }
            })
        } else {
            await api.post('/products', formData, {
                headers: { 'Content-Type': 'multipart/form-data' }
            })
        }

        closeModal()
        fetchProducts()
        alert('ບັນທຶກສຳເລັດ!')
    } catch (error) {
        console.error(error)
        alert('ເກີດຂໍ້ຜິດພາດໃນການບັນທຶກ: ' + (error.response?.data?.error || 'Unknown error'))
    }
}

const deleteProduct = async (id) => {
    if (confirm('ທ່ານແນ່ໃຈຫຼືບໍ່ທີ່ຈະລຶບສິນຄ້ານີ້?')) {
        try {
            await api.delete(`/products/${id}`)
            fetchProducts()
        } catch (error) {
            alert('ບໍ່ສາມາດລຶບໄດ້')
        }
    }
}

onMounted(fetchProducts)
</script>

<style scoped>
/* CSS ທີ່ເພີ່ມເຕີມສຳລັບການ Upload ຮູບ */
.image-upload-area {
    border: 2px dashed #cbd5e1;
    border-radius: 12px;
    padding: 10px;
    text-align: center;
    position: relative;
    cursor: pointer;
    background: #f8fafc;
    transition: 0.3s;
}

.image-upload-area:hover {
    border-color: #4f46e5;
}

.preview-img {
    width: 100%;
    max-height: 150px;
    object-fit: contain;
    border-radius: 8px;
}

.upload-placeholder {
    padding: 20px;
    color: #94a3b8;
}

.file-input {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    opacity: 0;
    cursor: pointer;
}

/* ສ່ວນ CSS ເກົ່າຂອງທ່ານ... (ຄັດລອກມາໃສ່ຄືເກົ່າ) */
.product-management {
    padding: 24px;
    background-color: #f8fafc;
    min-height: 100vh;
}

.page-header {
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

.add-btn {
    background: #4f46e5;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 8px;
    cursor: pointer;
}

.card-shadow {
    background: white;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}

.product-img-mini {
    width: 50px;
    height: 50px;
    border-radius: 8px;
    object-fit: cover;
    border: 1px solid #eee;
}

.modern-table {
    width: 100%;
    border-collapse: collapse;
}

.modern-table th {
    text-align: left;
    padding: 15px;
    border-bottom: 2px solid #f1f5f9;
    color: #64748b;
}

.modern-table td {
    padding: 15px;
    border-bottom: 1px solid #f1f5f9;
}

.stock-badge {
    padding: 4px 8px;
    border-radius: 6px;
    font-size: 12px;
}

.stock-badge.low {
    background: #fee2e2;
    color: #991b1b;
}

.stock-badge.ok {
    background: #dcfce7;
    color: #166534;
}

.actions {
    display: flex;
    gap: 10px;
}

.btn-edit,
.btn-delete {
    border: none;
    background: none;
    cursor: pointer;
    font-size: 18px;
}

.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 1000;
}

.modal-content {
    width: 450px;
    background: white;
    padding: 30px;
    border-radius: 16px;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    color: #475569;
    font-weight: bold;
}

.form-group input {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 8px;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

.modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 20px;
}

.btn-cancel {
    background: #e2e8f0;
    border: none;
    padding: 10px 20px;
    border-radius: 8px;
    cursor: pointer;
}

.btn-save {
    background: #4f46e5;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 8px;
    cursor: pointer;
}

.lao-char {
    font-family: 'Noto Sans Lao', sans-serif;
}
</style>