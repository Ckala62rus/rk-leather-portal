import axios from 'axios';

/**
 * Axios для web-маршрутов (session, CSRF).
 * Используется для админ-загрузок и других запросов к /admin/* и т.п.
 */
const webAxios = axios.create({
    baseURL: '',
    headers: {
        'X-Requested-With': 'XMLHttpRequest',
        'Accept': 'application/json',
    },
});

export default webAxios;
