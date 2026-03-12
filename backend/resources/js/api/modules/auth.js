import axios from '@/api/axios';
import urls from '@/api/urls';

/**
 * API модуль авторизации
 */
const login = (credentials) => {
    return axios.post(urls.login, credentials);
};

const me = () => {
    return axios.get(urls.me);
};

const logout = () => {
    return axios.post(urls.logout);
};

export default {
    login,
    me,
    logout,
};
