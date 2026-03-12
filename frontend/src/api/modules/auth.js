import axios from '@/api/axios';
import urls from '@/api/urls';
import { getItem } from '@/helpers/persistenceStorage';

/**
 * API модуль для авторизации
 * 
 * @param credential Данные для авторизации {username, password}
 * @returns {Promise}
 */
const registration = (credential) => {
    return axios.post(urls.registration, credential);
};

/**
 * Авторизация через Active Directory
 * 
 * @param credential Данные для авторизации {username, password}
 * @returns {Promise}
 */
const login = (credential) => {
    return axios.post(urls.login, credential);
};

/**
 * Получить информацию о текущем пользователе
 * 
 * @returns {Promise}
 */
const me = () => {
    return axios.get(urls.me, {
        headers: {
            'Authorization': `Bearer ${getItem('access_token')}`
        }
    });
};

/**
 * Выход из системы
 * 
 * @returns {Promise}
 */
const logout = () => {
    return axios.post(urls.logout);
};

export default {
    registration,
    login,
    me,
    logout
};
