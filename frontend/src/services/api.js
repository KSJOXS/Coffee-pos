import axios from 'axios';

const api = axios.create({
    baseURL: 'http://localhost:8000/api', // ກວດເບິ່ງວ່າ URL Backend ຖືກຕ້ອງບໍ່
});

// ຕັ້ງຄ່າໃຫ້ສົ່ງ Token ໄປທຸກຄັ້ງທີ່ເອີ້ນໃຊ້ API
api.interceptors.request.use((config) => {
    const token = localStorage.getItem('token');
    if (token) {
        config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
}, (error) => {
    return Promise.reject(error);
});

export default api;