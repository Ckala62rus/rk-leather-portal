import axios from './api/axios';
import { Inertia } from '@inertiajs/inertia';

// Настройка axios для работы с Laravel
axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
axios.defaults.headers.common['Accept'] = 'application/json';

// Перехватчик ответов для обработки ошибок
axios.interceptors.response.use(
    response => response,
    error => {
        if (error.response?.status === 401) {
            // Перенаправляем на страницу входа при 401
            Inertia.visit('/login');
        }
        return Promise.reject(error);
    }
);

export default axios;
