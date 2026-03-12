import authApi from '@/api/modules/auth';
import { setItem, removeItem } from '@/helpers/persistenceStorage';

/**
 * Vuex модуль для управления авторизацией
 * 
 * Соответствует структуре из ТЗ
 */
const state = {
    user: null,
    isSubmitting: false,
    isLoginSubmit: false,
    counter: 0,
    isAuth: false,
    authError: [],
};

export const mutationTypes = {
    registrationStart: '[auth] registrationStart',
    registrationStartSuccess: '[auth] registrationStartSuccess',
    registrationFail: '[auth] registrationFail',
    loginStart: '[auth] loginStart',
    loginStartSuccess: '[auth] loginStartSuccess',
    loginFail: '[auth] loginFail',
    me: '[auth] me',
    isAuth: '[auth] isAuth',
    logout: '[auth] logout',
};

export const actionTypes = {
    register: '[auth] register',
    login: '[auth] login',
    me: '[auth] me',
    logout: '[auth] logout',
};

export const gettersTypes = {
    isAuth: '[auth] auth',
    user: '[auth] user',
};

const getters = {
    [gettersTypes.isAuth]: (state) => state.isAuth,
    [gettersTypes.user]: (state) => state.user
};

const mutations = {
    [mutationTypes.registrationStart]: (state) => {
        state.isSubmitting = true;
    },
    [mutationTypes.registrationStartSuccess]: (state) => {
        state.isSubmitting = false;
    },
    [mutationTypes.registrationFail]: (state) => {
        state.isSubmitting = false;
    },
    [mutationTypes.loginStart]: (state) => {
        state.isLoginSubmit = true;
        state.authError = [];
    },
    [mutationTypes.loginStartSuccess]: (state) => {
        state.isLoginSubmit = false;
    },
    [mutationTypes.loginFail]: (state, errors) => {
        state.isLoginSubmit = false;
        state.authError = errors;
    },
    [mutationTypes.me]: (state, user) => {
        state.user = user;
    },
    [mutationTypes.isAuth]: (state) => {
        state.isAuth = true;
    },
    [mutationTypes.logout]: (state) => {
        state.isAuth = false;
        state.user = null;
    },
};

const actions = {
    [actionTypes.register]: (state, payload) => {
        return new Promise((resolve) => {
            state.commit(mutationTypes.registrationStart);
            authApi.registration(payload)
                .then(response => {
                    state.commit(mutationTypes.registrationStartSuccess);
                    resolve(response);
                })
                .catch(result => {
                    state.commit(mutationTypes.registrationFail);
                    resolve(result);
                });
        });
    },
    
    [actionTypes.login]: (state, payload) => {
        return new Promise((resolve) => {
            state.commit(mutationTypes.loginStart);
            authApi.login(payload)
                .then(response => {
                    const resp = response.data;

                    if (resp.status === true) {
                        state.commit(mutationTypes.loginStartSuccess);
                        setItem('access_token', resp.data.access_token);
                        state.commit(mutationTypes.isAuth);
                        state.commit(mutationTypes.me, resp.data.user);
                        window.location = '/';
                        resolve(response);
                    } else {
                        state.commit(mutationTypes.loginFail, [resp.message]);
                        resolve(response);
                    }
                })
                .catch(result => {
                    state.commit(mutationTypes.loginFail, result.response?.data || result);
                    resolve(result);
                });
        });
    },

    [actionTypes.me]: (state) => {
        return new Promise((resolve) => {
            authApi.me()
                .then(response => {
                    state.commit(mutationTypes.me, response.data.data.user);
                    state.commit(mutationTypes.isAuth);
                    resolve(response);
                })
                .catch(error => {
                    console.log('error', error);
                    resolve(error);
                });
        });
    },

    [actionTypes.logout]: (state) => {
        return new Promise((resolve) => {
            authApi.logout()
                .then(() => {
                    removeItem('access_token');
                    state.commit(mutationTypes.logout);
                    window.location = '/login';
                    resolve();
                })
                .catch(err => {
                    console.log(err);
                    // Выходим даже при ошибке
                    removeItem('access_token');
                    state.commit(mutationTypes.logout);
                    window.location = '/login';
                    resolve();
                });
        });
    }
};

export default {
    state,
    mutations,
    actions,
    getters
};
