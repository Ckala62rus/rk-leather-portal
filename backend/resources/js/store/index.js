import { createStore } from 'vuex';
import auth from '@/store/modules/auth';

/**
 * Главный Vuex store
 * 
 * Подключаем модули по мере роста приложения
 */
export default createStore({
    state: {},
    getters: {},
    mutations: {},
    actions: {},
    modules: {
        auth,
    },
});
