import { createStore } from 'vuex';
import auth from '@/store/modules/auth';

/**
 * Главный Vuex store
 * 
 * Подключает модули для управления состоянием приложения
 */
export default createStore({
    state: {},
    getters: {},
    mutations: {},
    actions: {},
    modules: {
        auth
    }
});
