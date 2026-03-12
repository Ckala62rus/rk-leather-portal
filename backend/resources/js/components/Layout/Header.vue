<template>
    <header class="header-wrapper">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="logo-section">
                        <img :src="portalLogo" alt="Логотип компании" class="logo-img" />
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
                            <Link href="/profile" class="user-name">{{ $page.props.auth.user?.name || 'Гость' }}</Link>
                        </p>
                        <div class="user-actions">
                            <Link :href="adminHref" class="btn-admin" :class="{ 'is-disabled': !isAdmin }">
                                <i class="bi bi-gear-fill"></i>
                                Панель администратора
                            </Link>
                            <a v-if="isAuthenticated" href="#" @click.prevent="handleLogout" class="btn-logout" title="Выход">
                                <i class="bi bi-box-arrow-right"></i>
                            </a>
                            <Link v-else href="/login" class="btn-logout" title="Вход">
                                <i class="bi bi-box-arrow-in-right"></i>
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
</template>

<script setup>
import { Link, router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    auth: {
        type: Object,
        default: () => ({})
    }
});

const page = usePage();
const isAdmin = computed(() => {
    const user = props.auth?.user;
    if (!user || !user.roles) return false;
    return user.roles.some(role => role.slug === 'laravel-administrator');
});

const isAuthenticated = computed(() => !!props.auth?.user);
const portalLogo = computed(() => page.props.portal?.logo || '/images/logo.svg');

const adminHref = computed(() => (isAdmin.value ? '/admin' : '/login'));

const handleLogout = () => {
    router.post('/logout');
};
</script>

<style scoped>
.header-wrapper {
    background: rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    padding: 16px 0;
    border-bottom: 1px solid rgba(0, 0, 0, 0.08);
    position: sticky;
    top: 0;
    z-index: 1000;
}

.logo-section {
    display: flex;
    align-items: center;
    gap: 16px;
}

.logo-img {
    width: 72px;
    height: auto;
    border-radius: 8px;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
}

.portal-title {
    color: #7c2d36;
    font-size: 1.5rem;
    font-weight: 700;
    margin: 0;
    letter-spacing: -0.02em;
}

.portal-subtitle {
    font-size: 0.8rem;
    color: #6b7280;
    margin-top: 2px;
}

.user-info {
    text-align: right;
    font-size: 0.875rem;
}

.user-info .user-name {
    font-weight: 600;
    color: #1a1a1a;
}

.user-info a {
    color: #7c2d36;
    text-decoration: none;
    transition: color 0.15s ease;
}

.user-info a:hover {
    color: #9a3a45;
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
    color: #7c2d36;
    background: rgba(124, 45, 54, 0.08);
    border: 1px solid rgba(124, 45, 54, 0.15);
    border-radius: 6px;
    text-decoration: none;
    transition: all 0.15s ease;
}

.btn-admin:hover {
    background: rgba(124, 45, 54, 0.15);
    color: #5a1f27;
}

.btn-admin.is-disabled {
    opacity: 0.6;
}

.btn-logout {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: 6px;
    color: #6b7280;
    background: transparent;
    border: 1px solid rgba(0, 0, 0, 0.08);
    transition: all 0.15s ease;
    cursor: pointer;
}

.btn-logout:hover {
    background: #fee2e2;
    border-color: #fecaca;
    color: #dc2626;
}
</style>
