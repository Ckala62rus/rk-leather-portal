import authApi from '@/api/modules/auth';
import { setItem, removeItem } from '@/helpers/persistenceStorage';

/**
 * Состояние модуля авторизации
 */
const state = {
    user: null,
    isSubmitting: false,
    isLoginSubmit: false,
    isAuth: false,
    authError: [],
};

/**
 * Константы для мутаций
 */
export const mutationTypes = {
    loginStart: '[auth] loginStart',
    loginStartSuccess: '[auth] loginStartSuccess',
    loginFail: '[auth] loginFail',

    me: '[auth] me',
    isAuth: '[auth] isAuth',
    logout: '[auth] logout',
};

/**
 * Константы для действий
 */
export const actionTypes = {
    login: '[auth] login',
    me: '[auth] me',
    logout: '[auth] logout',
};

/**
 * Константы для getters
 */
export const getterTypes = {
    isAuth: '[auth] isAuth',
    user: '[auth] user',
};

const getters = {
    [getterTypes.isAuth]: (state) => state.isAuth,
    [getterTypes.user]: (state) => state.user,
};

const mutations = {
    [mutationTypes.loginStart](state) {
        state.isLoginSubmit = true;
        state.authError = [];
    },
    [mutationTypes.loginStartSuccess](state) {
        state.isLoginSubmit = false;
    },
    [mutationTypes.loginFail](state, errors) {
        state.isLoginSubmit = false;
        state.authError = errors || [];
    },
    [mutationTypes.me](state, user) {
        state.user = user;
    },
    [mutationTypes.isAuth](state) {
        state.isAuth = true;
    },
    [mutationTypes.logout](state) {
        state.isAuth = false;
        state.user = null;
    },
};

const actions = {
    [actionTypes.login]({ commit }, payload) {
        commit(mutationTypes.loginStart);
        return authApi
            .login(payload)
            .then((response) => {
                const data = response?.data;
                if (data?.status) {
                    commit(mutationTypes.loginStartSuccess);
                    setItem('access_token', data.data.access_token);
                    commit(mutationTypes.me, data.data.user);
                    commit(mutationTypes.isAuth);
                } else {
                    commit(mutationTypes.loginFail, [data?.message || 'Ошибка авторизации']);
                }
            })
            .catch((error) => {
                commit(mutationTypes.loginFail, [error?.response?.data?.message || 'Ошибка авторизации']);
            });
    },

    [actionTypes.me]({ commit }) {
        return authApi
            .me()
            .then((response) => {
                const data = response?.data;
                if (data?.status) {
                    commit(mutationTypes.me, data.data.user);
                    commit(mutationTypes.isAuth);
                }
            })
            .catch(() => {
                // Ничего не делаем, если токен невалиден
            });
    },

    [actionTypes.logout]({ commit }) {
        return authApi
            .logout()
            .finally(() => {
                removeItem('access_token');
                commit(mutationTypes.logout);
            });
    },
};

export default {
    state,
    mutations,
    actions,
    getters,
};
