import axios from 'axios';
import { getItem } from '@/helpers/persistenceStorage';

const env = import.meta.env;

axios.defaults.baseURL = env.VITE_BACKEND_API || 'http://localhost/api';

// Перехватчик запросов - добавляем токен авторизации
axios.interceptors.request.use(config => {
    const token = getItem('access_token');
    if (token) {
        config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
});

// Перехватчик ответов - обработка ошибок
axios.interceptors.response.use(
    undefined,
    (error) => {
        const location = window.location.pathname;
        
        if (error.response?.status === 401) {
            if (location === '/password-reset') {
                return Promise.reject(error);
            }

            if (location !== '/login') {
                localStorage.removeItem('access_token');
                delete axios.defaults.headers.common['Authorization'];
                window.location.href = '/login';
            }
        }

        return Promise.reject(error);
    }
);

export default axios;
