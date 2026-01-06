<template>
    <AppLayout>
        <div class="p-6 bg-[#f8fafc] min-h-screen lao-char text-slate-900">
            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center mb-8 gap-6">
                <div>
                    <h1 class="text-3xl font-[900] text-slate-800 tracking-tight flex items-center gap-3">
                        <div class="p-2.5 bg-indigo-600 text-white rounded-lg shadow-lg">👥</div>
                        ຈັດການຜູ້ໃຊ້
                    </h1>
                    <p class="text-slate-500 mt-1 text-base font-medium ml-1">ຈັດການບັນຊີ ແລະ ກຳນົດສິດ</p>
                </div>

                <div class="flex items-center gap-3 w-full lg:w-auto">
                    <button @click="fetchUsers" :disabled="loading"
                        class="flex-1 lg:flex-none flex items-center justify-center gap-2 px-5 py-3 bg-white border-2 border-slate-200 text-slate-700 rounded-xl hover:border-indigo-400 hover:bg-indigo-50 transition-all active:scale-95 disabled:opacity-50 font-bold">
                        <span :class="{ 'animate-spin': loading }">🔄</span> ໂຫຼດໃໝ່
                    </button>
                    <button @click="openAddModal"
                        class="flex-1 lg:flex-none flex items-center justify-center gap-2 px-6 py-3 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition-all shadow-md active:scale-95 font-[900] text-lg">
                        + ເພີ່ມຜູ້ໃຊ້
                    </button>
                </div>
            </div>

            <div
                class="bg-white p-5 rounded-2xl border-2 border-slate-100 shadow-sm mb-6 flex flex-col md:flex-row gap-4 items-center">
                <div class="relative flex-1 w-full">
                    <span class="absolute left-5 top-1/2 -translate-y-1/2 text-slate-400 text-lg">🔍</span>
                    <input v-model="searchQuery" type="text" placeholder="ຄົ້ນຫາຊື່ ຫຼື ອີເມວ"
                        class="w-full pl-12 pr-5 py-3.5 bg-slate-50 border-2 border-slate-100 rounded-xl focus:ring-0 focus:border-indigo-500 outline-none transition-all placeholder:text-slate-400 font-bold text-slate-700" />
                </div>

                <div class="w-full md:w-64">
                    <select v-model="roleFilter"
                        class="w-full px-5 py-3.5 bg-slate-50 border-2 border-slate-100 rounded-xl focus:border-indigo-500 outline-none cursor-pointer font-black text-slate-700 appearance-none shadow-sm">
                        <option value="">ທັງໝົດ</option>
                        <option value="admin">Admin</option>
                        <option value="staff">Staff</option>
                    </select>
                </div>
            </div>

            <div class="bg-white border-2 border-slate-200 shadow-sm overflow-hidden ">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse modern-table">
                        <thead>
                            <tr class="bg-slate-50 border-b-2 border-slate-200">
                                <th
                                    class="py-5 px-6 text-xs font-black text-slate-500 uppercase tracking-wider border-r border-slate-100">
                                    ຊື່</th>
                                <th
                                    class="py-5 px-6 text-xs font-black text-slate-500 uppercase tracking-wider border-r border-slate-100">
                                    ອີເມວ</th>
                                <th
                                    class="py-5 px-6 text-xs font-black text-slate-500 uppercase tracking-wider border-r border-slate-100 text-center">
                                    ສິດ</th>
                                <th
                                    class="py-5 px-6 text-xs font-black text-slate-500 uppercase tracking-wider text-center">
                                    ວັນທີສ້າງ</th>
                                <th
                                    class="py-5 px-6 text-xs font-black text-slate-500 uppercase tracking-wider text-center">
                                    ຈັດການ</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="user in filteredUsers" :key="user.id"
                                class="hover:bg-slate-50/80 transition-colors group">
                                <td class="py-5 px-6 border-r border-slate-50 flex items-center gap-3">
                                    <div
                                        class="w-10 h-10 bg-indigo-50 rounded-lg flex items-center justify-center text-indigo-600 font-bold">
                                        {{ user.name?.charAt(0) || 'U' }}</div>
                                    <div>
                                        <div class="font-black text-slate-800">{{ user.name }}</div>
                                        <div class="text-xs text-slate-400 mt-1.5 font-bold">{{ user.email }}</div>
                                    </div>
                                </td>
                                <td class="py-5 px-6 border-r border-slate-50 hidden">&nbsp;</td>
                                <td class="py-5 px-6 border-r border-slate-50 text-center">
                                    <span
                                        :class="['px-4 py-1.5 rounded-lg text-[11px] font-[900] border uppercase inline-block', user.role === 'admin' ? 'bg-rose-50 text-rose-600 border-rose-100' : 'bg-emerald-50 text-emerald-600 border-emerald-100']">{{
                                        user.role || 'staff' }}</span>
                                </td>
                                <td class="py-5 px-6 border-r border-slate-50 text-center">{{
                                    formatDate(user.created_at) }}</td>
                                <td class="py-5 px-6 text-center">
                                    <div class="flex justify-center gap-2">
                                        <button @click="editUser(user)"
                                            class="px-4 py-2 bg-indigo-50 text-indigo-600 rounded-xl hover:bg-indigo-600 hover:text-white transition-all font-black text-sm border border-indigo-100">ແກ້ໄຂ</button>
                                        <button @click="deleteUser(user.id)"
                                            class="px-4 py-2 bg-rose-50 text-rose-500 rounded-xl hover:bg-rose-600 hover:text-white transition-all font-black text-sm border border-rose-100">ລຶບ</button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div v-if="showModal"
                class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm">
                <div class="bg-white rounded-[1rem] shadow-2xl w-full max-w-lg overflow-hidden">
                    <div
                        class="p-6 border-b border-slate-100 flex justify-between items-center bg-indigo-600 text-white">
                        <div>
                            <h2 class="text-xl font-black">{{ isEdit ? 'ແກ້ໄຂຜູ້ໃຊ້' : 'ເພີ່ມຜູ້ໃຊ້ໃໝ່' }}</h2>
                            <p class="text-indigo-100 text-sm font-bold">ປ້ອນຂໍ້ມູນຂອງບັນຊີ</p>
                        </div>
                        <button @click="closeModal"
                            class="w-10 h-10 flex items-center justify-center rounded-full hover:bg-white/20 text-2xl font-bold">✕</button>
                    </div>

                    <div class="p-6 bg-slate-50">
                        <form @submit.prevent="saveUser">
                            <div class="form-group">
                                <label class="form-label lao-char">ຊື່</label>
                                <input v-model="form.name" type="text" required class="form-input" />
                                <div v-if="fieldErrors.name" class="field-error">{{ fieldErrors.name }}</div>
                            </div>

                            <div class="form-group">
                                <label class="form-label lao-char">ອີເມວ</label>
                                <input v-model="form.email" type="email" required class="form-input" />
                                <div v-if="fieldErrors.email" class="field-error">{{ fieldErrors.email }}</div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label lao-char">ລະຫັດ</label>
                                    <input v-model="form.password" :required="!isEdit" type="password"
                                        class="form-input" />
                                    <div v-if="fieldErrors.password" class="field-error">{{ fieldErrors.password }}
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="form-label lao-char">ສິດ</label>
                                    <select v-model="form.role" class="form-input">
                                        <option value="staff">Staff</option>
                                        <option value="admin">Admin</option>
                                    </select>
                                </div>
                            </div>

                            <div class="modal-actions">
                                <button type="button" @click="closeModal" class="btn-cancel lao-char">ຍົກເລີກ</button>
                                <button type="submit" class="btn-save lao-char">ບັນທຶກ</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { ref, reactive, onMounted, computed } from 'vue'
import AppLayout from '@/components/layout/AppLayout.vue'
import api from '@/services/api'

const users = ref([])
const loading = ref(false)
const searchQuery = ref('')
const roleFilter = ref('')
const showModal = ref(false)
const isEdit = ref(false)
const fieldErrors = reactive({ name: '', email: '', password: '' })

const form = reactive({ id: null, name: '', email: '', password: '', role: 'staff' })

const fetchUsers = async () => {
    loading.value = true
    try {
        const res = await api.get('/users')
        users.value = res.data
    } catch (error) {
        console.error('Error fetching users:', error)
        // fallback: empty
        users.value = []
    } finally {
        loading.value = false
    }
}

const openAddModal = () => {
    isEdit.value = false
    form.id = null
    form.name = ''
    form.email = ''
    form.password = ''
    form.role = 'staff'
    fieldErrors.name = fieldErrors.email = fieldErrors.password = ''
    showModal.value = true
}

const editUser = (u) => {
    isEdit.value = true
    form.id = u.id
    form.name = u.name
    form.email = u.email
    form.password = ''
    form.role = u.role || 'staff'
    fieldErrors.name = fieldErrors.email = fieldErrors.password = ''
    showModal.value = true
}

const closeModal = () => {
    showModal.value = false
}

const saveUser = async () => {
    fieldErrors.name = fieldErrors.email = fieldErrors.password = ''
    try {
        if (isEdit.value) {
            const data = { name: form.name, email: form.email, role: form.role }
            if (form.password) data.password = form.password
            const fd = new FormData()
            for (const k in data) fd.append(k, data[k])
            fd.append('_method', 'PUT')
            await api.post(`/users/${form.id}`, fd)
        } else {
            await api.post('/users', { name: form.name, email: form.email, password: form.password, role: form.role })
        }

        await fetchUsers()
        closeModal()
        alert('ບັນທຶກສຳເລັດ!')
    } catch (error) {
        console.error('Save user error:', error)
        if (error.response?.status === 422) {
            const errs = error.response.data.errors || {}
            fieldErrors.name = errs.name ? errs.name.join(' ') : ''
            fieldErrors.email = errs.email ? errs.email.join(' ') : ''
            fieldErrors.password = errs.password ? errs.password.join(' ') : ''
        } else {
            alert(error.response?.data?.message || 'ບໍ່ສາມາດບັນທຶກໄດ້')
        }
    }
}

const deleteUser = async (id) => {
    if (!confirm('ທ່ານແນ່ໃຈຫຼືບໍ່ທີ່ຈະລຶບບັນຊີນີ້?')) return
    try {
        await api.delete(`/users/${id}`)
        users.value = users.value.filter(u => u.id !== id)
        alert('ລຶບສຳເລັດ')
    } catch (error) {
        console.error('Delete user error:', error)
        alert('ບໍ່ສາມາດລຶບໄດ້')
    }
}

const filteredUsers = computed(() => {
    return users.value.filter(u => {
        const matchSearch = !searchQuery.value || u.name?.toLowerCase().includes(searchQuery.value.toLowerCase()) || u.email?.toLowerCase().includes(searchQuery.value.toLowerCase())
        const matchRole = !roleFilter.value || u.role === roleFilter.value
        return matchSearch && matchRole
    })
})

const formatDate = (d) => d ? new Date(d).toLocaleString('lo-LA') : '-'

onMounted(fetchUsers)
</script>

<style scoped>
.lao-char {
    font-family: 'Noto Sans Lao', sans-serif
}

.modern-table th {
    text-align: left;
    padding: 15px;
    border-bottom: 2px solid #f1f5f9;
    color: #64748b
}

.modern-table td {
    padding: 15px;
    border-bottom: 1px solid #f1f5f9
}

.form-input {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 8px
}

.field-error {
    color: #b91c1c;
    font-size: 13px;
    margin-top: 6px
}

.modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 20px
}

.btn-cancel {
    background: #e2e8f0;
    border: none;
    padding: 10px 20px;
    border-radius: 8px;
    cursor: pointer
}

.btn-save {
    background: #4f46e5;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 8px;
    cursor: pointer
}
</style>