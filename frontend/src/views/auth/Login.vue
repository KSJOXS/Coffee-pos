<template>
    <div class="login-card">
        <div class="card-header">
            <h2 class="lao-char">ເຂົ້າສູ່ລະບົບ</h2>
            <p class="lao-char">ປ້ອນບັນຊີຜູ້ໃຊ້ຂອງທ່ານເພື່ອເລີ່ມການຂາຍ</p>
        </div>

        <div v-if="errorMessage" class="error-msg lao-char">
            ⚠️ {{ errorMessage }}
        </div>

        <form @submit.prevent="handleLogin" class="login-form">
            <div class="input-group">
                <label class="lao-char">ອີເມວຜູ້ໃຊ້</label>
                <div class="input-wrapper">
                    <span class="icon">📧</span>
                    <input v-model="form.email" type="email" placeholder="admin@gmail.com" :disabled="loading" required>
                </div>
            </div>

            <div class="input-group">
                <label class="lao-char">ລະຫັດຜ່ານ</label>
                <div class="input-wrapper">
                    <span class="icon">🔒</span>
                    <input v-model="form.password" type="password" placeholder="••••••••" :disabled="loading" required>
                </div>
            </div>

            <button type="submit" :disabled="loading" class="login-btn lao-char">
                <span v-if="loading" class="spinner"></span>
                <span v-else>🚪 ເຂົ້າສູ່ລະບົບ</span>
            </button>

            <div class="demo-section">
                <button type="button" @click="demoLogin('admin')" :disabled="loading" class="demo-btn admin">👑
                    Admin</button>
                <button type="button" @click="demoLogin('cashier')" :disabled="loading" class="demo-btn cashier">👤
                    Cashier</button>
            </div>
        </form>
    </div>
</template>

<script setup>
import { ref, reactive } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import api from '@/services/api'

const router = useRouter()
const authStore = useAuthStore()
const loading = ref(false)
const errorMessage = ref('')

const form = reactive({
    email: '',
    password: ''
})

const handleLogin = async () => {
    if (!form.email || !form.password) return
    loading.value = true
    errorMessage.value = ''

    try {
        const res = await api.post('/login', form)

        // ກວດສອບຂໍ້ມູນຈາກ API (ຮອງຮັບທັງ res.data ແລະ res.data.data)
        const token = res.data.token || (res.data.data && res.data.data.token);
        const user = res.data.user || (res.data.data && res.data.data.user);

        if (token && user) {
            // 1. ບັນທຶກລົງ Store ແລະ LocalStorage
            authStore.setToken(token)
            authStore.setUser(user)

            // 2. Redirect ໄປຕາມ Role
            // ຖ້າ role ເປັນ admin ໄປ /admin, ຖ້າ role ເປັນ staff/cashier ໄປ /user
            const targetPath = user.role === 'admin' ? '/admin' : '/user';

            console.log('Redirecting to:', targetPath);
            router.push(targetPath);
        } else {
            throw new Error('ຂໍ້ມູນທີ່ໄດ້ຮັບຈາກ Server ບໍ່ສົມບູນ');
        }
    } catch (error) {
        errorMessage.value = error.response?.data?.message || 'ອີເມວ ຫຼື ລະຫັດຜ່ານບໍ່ຖືກຕ້ອງ';
    } finally {
        loading.value = false
    }
}

const demoLogin = (role) => {
    form.email = role === 'admin' ? 'admin@gmail.com' : 'cashier@gmail.com'
    form.password = '12345678'
}
</script>

<style scoped>
/* CSS ຂອງທ່ານແມ່ນດີແລ້ວ ຂ້າພະເຈົ້າຄົງໄວ້ຄືເກົ່າ */
.lao-char {
    font-family: 'Noto Sans Lao', sans-serif;
}

.login-card {
    background: #ffffff !important;
    border-radius: 24px;
    padding: 40px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
    width: 100%;
}

.card-header {
    text-align: center;
    margin-bottom: 30px;
}

.card-header h2 {
    color: #1e293b;
    font-size: 24px;
    font-weight: 800;
    margin-bottom: 8px;
}

.card-header p {
    color: #64748b;
    font-size: 14px;
}

.input-group {
    margin-bottom: 20px;
}

.input-group label {
    display: block;
    font-size: 14px;
    font-weight: 700;
    color: #334155;
    margin-bottom: 8px;
    text-align: left;
}

.input-wrapper {
    position: relative;
    display: flex;
    align-items: center;
}

.input-wrapper .icon {
    position: absolute;
    left: 15px;
    font-size: 18px;
}

.input-wrapper input {
    width: 100%;
    padding: 14px 15px 14px 45px;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    font-size: 16px;
    background: #f8fafc;
    color: #1e293b !important;
    transition: 0.3s;
}

.input-wrapper input:focus {
    border-color: #38bdf8;
    background: #ffffff;
    outline: none;
    box-shadow: 0 0 0 4px rgba(56, 189, 248, 0.1);
}

.input-wrapper input:disabled {
    background: #f1f5f9;
    cursor: not-allowed;
}

.login-btn {
    width: 100%;
    padding: 16px;
    background: #0f172a;
    color: white !important;
    border: none;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 700;
    cursor: pointer;
    margin-top: 10px;
    transition: 0.3s;
    display: flex;
    justify-content: center;
    align-items: center;
}

.login-btn:hover:not(:disabled) {
    background: #1e293b;
    transform: translateY(-2px);
}

.login-btn:disabled {
    opacity: 0.7;
    cursor: not-allowed;
}

.error-msg {
    background: #fee2e2;
    color: #dc2626;
    padding: 12px;
    border-radius: 10px;
    margin-bottom: 20px;
    font-size: 14px;
    font-weight: 600;
    text-align: center;
    border: 1px solid #fecaca;
    animation: shake 0.5s ease-in-out;
}

@keyframes shake {

    0%,
    100% {
        transform: translateX(0);
    }

    25% {
        transform: translateX(-5px);
    }

    75% {
        transform: translateX(5px);
    }
}

.demo-section {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    margin-top: 25px;
}

.demo-btn {
    padding: 10px;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    background: white;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s;
}

.demo-btn:hover:not(:disabled) {
    background: #f1f5f9;
}

.spinner {
    width: 20px;
    height: 20px;
    border: 3px solid rgba(255, 255, 255, 0.3);
    border-top-color: white;
    border-radius: 50%;
    animation: spin 0.8s linear infinite;
}

@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}
</style>