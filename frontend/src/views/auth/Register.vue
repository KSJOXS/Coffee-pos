<template>
    <div class="register-page">
        <div class="register-container">
            <div class="register-card">
                <div class="form-header">
                    <div class="logo">
                        <span class="logo-icon">☕</span>
                        <h1 class="logo-text lao-text">CoffeePOS</h1>
                    </div>
                    <h2 class="form-title lao-text">ລົງທະບຽນ</h2>
                    <p class="form-subtitle lao-text">ສ້າງບັນຊີເພື່ອເລີ່ມໃຊ້ງານ</p>
                </div>

                <div v-if="errorMessage" class="error-alert lao-text">
                    ⚠️ {{ errorMessage }}
                </div>

                <form @submit.prevent="handleRegister" class="register-form">
                    <div class="input-group">
                        <label class="input-label lao-text">
                            <span class="input-icon">🧑</span> ຊື່
                        </label>
                        <input v-model="form.name" type="text" placeholder="John Doe" required class="form-input">
                        <div v-if="fieldErrors.name" class="field-error lao-text">{{ fieldErrors.name }}</div>
                    </div>

                    <div class="input-group">
                        <label class="input-label lao-text">
                            <span class="input-icon">📧</span> ອີເມວ
                        </label>
                        <input v-model="form.email" type="email" placeholder="you@example.com" required
                            class="form-input">
                        <div v-if="fieldErrors.email" class="field-error lao-text">{{ fieldErrors.email }}</div>
                    </div>

                    <div class="input-group">
                        <label class="input-label lao-text">
                            <span class="input-icon">🔒</span> ລະຫັດຜ່ານ
                        </label>
                        <input v-model="form.password" type="password" placeholder="••••••••" required
                            class="form-input">
                        <div v-if="fieldErrors.password" class="field-error lao-text">{{ fieldErrors.password }}</div>
                    </div>

                    <div class="input-group">
                        <label class="input-label lao-text">
                            <span class="input-icon">🔒</span> ຢືນຢັນລະຫັດ
                        </label>
                        <input v-model="form.password_confirmation" type="password" placeholder="••••••••" required
                            class="form-input">
                    </div>

                    <button type="submit" :disabled="loading" class="register-btn lao-text">
                        <span v-if="loading" class="spinner"></span>
                        <span v-else>📝 ລົງທະບຽນ</span>
                    </button>
                </form>

                <div class="login-section lao-text">
                    <p>ມີບັນຊີແລ້ວ? <router-link to="/login">ເຂົ້າສູ່ລະບົບ</router-link></p>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive } from 'vue'
import { useRouter } from 'vue-router'
import api from '@/services/api'

const router = useRouter()
const loading = ref(false)
const errorMessage = ref('')
const fieldErrors = reactive({ name: '', email: '', password: '' })

const form = reactive({
    name: '',
    email: '',
    password: '',
    password_confirmation: ''
})

const handleRegister = async () => {
    loading.value = true
    errorMessage.value = ''
    fieldErrors.name = fieldErrors.email = fieldErrors.password = ''

    try {
        const response = await api.post('/register', {
            name: form.name,
            email: form.email,
            password: form.password,
            password_confirmation: form.password_confirmation
        })

        // Save token
        localStorage.setItem('token', response.data.token)

        // Fetch user info and save
        try {
            const me = await api.get('/user')
            localStorage.setItem('user', JSON.stringify(me.data))
        } catch (meErr) {
            console.warn('Could not fetch user after register:', meErr)
        }

        // Redirect to orders/dashboard
        router.push('/admin/orders')

    } catch (error) {
        console.error('Register Error:', error)
        if (error.response?.status === 422) {
            // Validation errors
            const errors = error.response.data.errors || {}
            fieldErrors.name = errors.name ? errors.name.join(' ') : ''
            fieldErrors.email = errors.email ? errors.email.join(' ') : ''
            fieldErrors.password = errors.password ? errors.password.join(' ') : ''
            errorMessage.value = error.response.data.message || 'ການລົງທະບຽນບໍ່ສຳເລັດ'
        } else {
            errorMessage.value = error.response?.data?.message || 'ມີບາງຢ່າງຜິດພາດ'
        }
    } finally {
        loading.value = false
    }
}
</script>

<style scoped>
.lao-text {
    font-family: 'Noto Sans Lao', sans-serif;
}

.register-page {
    min-height: 100vh;
    width: 100vw;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0;
    padding: 0
}

.register-container {
    width: 100%;
    display: flex;
    justify-content: center;
    padding: 20px
}

.register-card {
    background: white;
    border-radius: 20px;
    padding: 40px;
    width: 100%;
    max-width: 480px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3)
}

.form-header {
    text-align: center;
    margin-bottom: 20px
}

.logo {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    margin-bottom: 10px
}

.logo-icon {
    font-size: 40px
}

.logo-text {
    color: #4f46e5;
    font-size: 28px;
    font-weight: 900;
    margin: 0
}

.form-title {
    font-size: 22px;
    color: #1f2937;
    margin-bottom: 5px;
    font-weight: 700
}

.form-subtitle {
    font-size: 14px;
    color: #6b7280
}

.error-alert {
    background: #fef2f2;
    color: #b91c1c;
    padding: 12px;
    border-radius: 12px;
    margin-bottom: 20px;
    font-size: 14px;
    text-align: center;
    border: 1px solid #fecaca;
    font-weight: 600
}

.input-group {
    margin-bottom: 16px;
    text-align: left
}

.input-label {
    display: block;
    font-size: 14px;
    font-weight: 700;
    color: #374151;
    margin-bottom: 8px
}

.form-input {
    width: 100%;
    padding: 14px 15px;
    border: 2px solid #f3f4f6;
    border-radius: 12px;
    font-size: 16px;
    box-sizing: border-box;
    transition: all 0.3s;
    background: #f9fafb
}

.form-input:focus {
    border-color: #4f46e5;
    background: white;
    outline: none;
    box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1)
}

.field-error {
    color: #b91c1c;
    font-size: 13px;
    margin-top: 6px
}

.register-btn {
    width: 100%;
    padding: 15px;
    background: #4f46e5;
    color: white;
    border: none;
    border-radius: 12px;
    font-weight: 800;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px
}

.register-btn:hover:not(:disabled) {
    background: #4338ca;
    transform: translateY(-2px);
    box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.4)
}

.register-btn:disabled {
    opacity: 0.7;
    cursor: not-allowed
}

.login-section {
    text-align: center;
    margin-top: 18px;
    font-size: 14px;
    color: #6b7280
}

.login-section a {
    color: #4f46e5;
    text-decoration: none;
    font-weight: 700
}

.spinner {
    width: 22px;
    height: 22px;
    border: 3px solid rgba(255, 255, 255, 0.3);
    border-radius: 50%;
    border-top-color: white;
    animation: spin 0.8s linear infinite
}

@keyframes spin {
    to {
        transform: rotate(360deg)
    }
}
</style>