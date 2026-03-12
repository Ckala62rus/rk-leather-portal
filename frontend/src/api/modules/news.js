import axios from '@/api/axios';
import urls from '@/api/urls';

/**
 * API модуль для работы с новостями
 */
const newsApi = {
    /**
     * Получить список новостей
     * 
     * @param params Параметры запроса {page, limit, category_id}
     * @returns {Promise}
     */
    getNews: (params = {}) => {
        return axios.get(urls.news, { params });
    },

    /**
     * Получить новость по ID
     * 
     * @param id ID новости
     * @returns {Promise}
     */
    getNewsById: (id) => {
        return axios.get(urls.newsById(id));
    },

    /**
     * Создать новость
     * 
     * @param data Данные новости
     * @returns {Promise}
     */
    createNews: (data) => {
        return axios.post(urls.news, data);
    },

    /**
     * Обновить новость
     * 
     * @param id ID новости
     * @param data Данные для обновления
     * @returns {Promise}
     */
    updateNews: (id, data) => {
        return axios.put(urls.newsById(id), data);
    },

    /**
     * Удалить новость
     * 
     * @param id ID новости
     * @returns {Promise}
     */
    deleteNews: (id) => {
        return axios.delete(urls.newsById(id));
    },
};

export default newsApi;
