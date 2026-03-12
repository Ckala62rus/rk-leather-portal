<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import AppLayout from '../../components/Layout/AppLayout.vue';

const form = useForm({
    username: '',
    password: ''
});

const submit = () => {
    form.post('/login');
};
</script>

<template>
    <Head title="Вход" />
    <AppLayout>
        <div class="container">
            <div class="content-wrapper">
                <div class="content-inner">
                    <div class="section-header">
                        <h2 class="section-title">
                            <span class="section-title-icon">
                                <i class="bi bi-person-circle"></i>
                            </span>
                            Вход
                        </h2>
                    </div>

                    <div class="login-card">
                        <div class="login-title">Вход в систему</div>
                        <div class="login-subtitle">Авторизация через Active Directory</div>
                        <el-form label-position="top" @submit.prevent="submit">
                            <el-form-item label="Логин">
                                <el-input v-model="form.username" />
                                <div v-if="form.errors.username" class="form-error">
                                    {{ form.errors.username }}
                                </div>
                            </el-form-item>
                            <el-form-item label="Пароль">
                                <el-input v-model="form.password" type="password" show-password />
                                <div v-if="form.errors.password" class="form-error">
                                    {{ form.errors.password }}
                                </div>
                            </el-form-item>
                            <el-button type="primary" native-type="submit" :loading="form.processing">
                                Войти
                            </el-button>
                        </el-form>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
.content-wrapper {
    background: var(--bg-light);
    border-radius: 16px;
    box-shadow: var(--shadow-lg);
    overflow: hidden;
}

.content-inner {
    padding: 24px;
}

.section-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 24px;
    padding-bottom: 16px;
    border-bottom: 1px solid var(--border-color);
}

.section-title {
    color: var(--primary-color);
    font-size: 1.5rem;
    font-weight: 700;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.section-title-icon {
    width: 36px;
    height: 36px;
    background: rgba(124, 45, 54, 0.1);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--primary-color);
}

.login-card {
    max-width: 420px;
    background: #fff;
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 16px;
    box-shadow: var(--shadow-sm);
}

.login-title {
    font-weight: 700;
    color: var(--primary-color);
    font-size: 1.2rem;
    margin-bottom: 6px;
}

.login-subtitle {
    color: var(--text-muted);
    font-size: 0.9rem;
    margin-bottom: 16px;
}

.form-error {
    color: #dc2626;
    font-size: 0.85rem;
    margin-top: 6px;
}

.btn-primary-custom {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
    color: #fff;
}
</style>
