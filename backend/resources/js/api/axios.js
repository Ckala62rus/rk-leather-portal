import axios from 'axios';
import { getItem, removeItem } from '@/helpers/persistenceStorage';

/**
 * Базовая настройка axios
 * 
 * Базовый URL берется из переменной окружения или по умолчанию /api
 */
axios.defaults.baseURL = import.meta.env.VITE_BACKEND_API || '/api';

axios.interceptors.request.use((config) => {
    const token = getItem('access_token');
    if (token) {
        config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
});

axios.interceptors.response.use(undefined, (error) => {
    const status = error?.response?.status;
    const location = window.location.pathname;

    if (status === 401) {
        // Если не на странице логина - отправляем на вход
        if (location !== '/login') {
            removeItem('access_token');
            delete axios.defaults.headers.common.Authorization;
            window.location.href = '/login';
        }
    }

    return Promise.reject(error);
});

export default axios;
