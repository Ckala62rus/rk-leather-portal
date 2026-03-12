<template>
    <header class="header-wrapper">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="logo-section">
                        <div class="logo-placeholder">
                            <span class="logo-text">РК</span>
                        </div>
                        <div>
                            <h1 class="portal-title">Корпоративный портал ГК "Русская кожа"</h1>
                            <p class="portal-subtitle">Группа компаний</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="user-info">
                        <p class="mb-1">
                            Здравствуйте, 
                            <a href="/profile" class="user-name">{{ user?.name || 'Гость' }}</a>
                        </p>
                        <div class="user-actions">
                            <a v-if="isAdmin" href="/admin" class="btn-admin">
                                <i class="bi bi-gear-fill"></i>
                                Панель администратора
                            </a>
                            <a href="#" @click.prevent="handleLogout" class="btn-logout" title="Выход">
                                <i class="bi bi-box-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
</template>

<script setup>
import { computed } from 'vue';
import { useStore } from 'vuex';
import { router } from '@inertiajs/vue3';
import { gettersTypes } from '@/store/modules/auth';

const store = useStore();

const user = computed(() => store.getters[gettersTypes.user]);
const isAuth = computed(() => store.getters[gettersTypes.isAuth]);
const isAdmin = computed(() => user.value?.roles?.some(role => role.slug === 'laravel-administrator'));

const handleLogout = () => {
    store.dispatch('auth/logout');
};
</script>

<style scoped>
.header-wrapper {
    background: var(--bg-glass);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    padding: 16px 0;
    border-bottom: 1px solid var(--border-color);
    position: sticky;
    top: 0;
    z-index: 1000;
}

.logo-section {
    display: flex;
    align-items: center;
    gap: 16px;
}

.logo-placeholder {
    width: 72px;
    height: 72px;
    background: linear-gradient(135deg, #7c2d36, #9a3a45);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
}

.logo-text {
    color: white;
    font-weight: 700;
    font-size: 1.5rem;
    letter-spacing: 1px;
}

.portal-title {
    color: var(--primary-color);
    font-size: 1.5rem;
    font-weight: 700;
    margin: 0;
    letter-spacing: -0.02em;
}

.portal-subtitle {
    font-size: 0.8rem;
    color: var(--text-muted);
    margin-top: 2px;
}

.user-info {
    text-align: right;
    font-size: 0.875rem;
}

.user-info .user-name {
    font-weight: 600;
    color: var(--text-dark);
}

.user-info a {
    color: var(--primary-color);
    text-decoration: none;
    transition: color 0.15s ease;
}

.user-info a:hover {
    color: var(--primary-light);
}

.user-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 12px;
    margin-top: 8px;
}

.btn-admin {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    font-size: 0.75rem;
    font-weight: 500;
    color: var(--primary-color);
    background: rgba(124, 45, 54, 0.08);
    border: 1px solid rgba(124, 45, 54, 0.15);
    border-radius: 6px;
    text-decoration: none;
    transition: all 0.15s ease;
}

.btn-admin:hover {
    background: rgba(124, 45, 54, 0.15);
    color: var(--primary-dark);
}

.btn-logout {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: 6px;
    color: var(--text-muted);
    background: transparent;
    border: 1px solid var(--border-color);
    transition: all 0.15s ease;
    cursor: pointer;
}

.btn-logout:hover {
    background: #fee2e2;
    border-color: #fecaca;
    color: #dc2626;
}
</style>
