import axios from '@/api/axios';
import urls from '@/api/urls';

/**
 * API модуль новостей
 */
const getNews = (params = {}) => {
    return axios.get(urls.news, { params });
};

const getNewsById = (id) => {
    return axios.get(`${urls.news}/${id}`);
};

export default {
    getNews,
    getNewsById,
};
