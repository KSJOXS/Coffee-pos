import { defineStore } from 'pinia'
import { ref, computed } from 'vue'

export const useAuthStore = defineStore('auth', () => {
    const token = ref(localStorage.getItem('token') || null)
    const user = ref(null)

    // Load User ຈາກ LocalStorage ເມື່ອ App ເລີ່ມທຳງານ
    const loadUser = () => {
        const savedUser = localStorage.getItem('user')
        if (savedUser && savedUser !== "undefined" && savedUser !== "null") {
            try {
                user.value = JSON.parse(savedUser)
            } catch (e) {
                user.value = null
            }
        }
    }
    loadUser()

    const isAuthenticated = computed(() => !!token.value)
    const userRole = computed(() => user.value?.role || null)

    // Function ບັນທຶກ Token (ສຳຄັນ: ຕ້ອງຊື່ setToken ຕາມທີ່ Login.vue ເອີ້ນ)
    function setToken(newToken) {
        token.value = newToken
        localStorage.setItem('token', newToken)
    }

    // Function ບັນທຶກ User
    function setUser(userData) {
        user.value = userData
        localStorage.setItem('user', JSON.stringify(userData))
    }

    function logout() {
        token.value = null
        user.value = null
        localStorage.removeItem('token')
        localStorage.removeItem('user')
        window.location.href = '/login'
    }

    return { token, user, isAuthenticated, userRole, setToken, setUser, logout }
})