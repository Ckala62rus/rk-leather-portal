<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import AppLayout from '../components/Layout/AppLayout.vue';

const props = defineProps({
    user: {
        type: Object,
        default: null
    }
});

const activeTab = ref('edit');

const displayName = computed(() => props.user?.name || 'Гость');
const displayEmail = computed(() => props.user?.email || '—');

const initials = computed(() => {
    if (!props.user?.name) return 'RK';
    return props.user.name
        .split(' ')
        .filter(Boolean)
        .slice(0, 2)
        .map(part => part[0]?.toUpperCase())
        .join('');
});
</script>

<template>
    <Head title="Профиль" />
    <AppLayout>
        <div class="container">
            <div class="content-wrapper">
                <div class="content-inner">
                    <div class="section-header">
                        <h2 class="section-title">
                            <span class="section-title-icon">
                                <i class="bi bi-person-circle"></i>
                            </span>
                            Профиль
                        </h2>
                    </div>

                    <div v-if="!user" class="panel">
                        <div class="empty-state">
                            Пользователь не авторизован.
                            <Link href="/login" class="btn-link ms-2">Войти</Link>
                        </div>
                    </div>

                    <div v-else class="profile-section">
                        <div class="profile-card">
                            <div class="profile-avatar">
                                <div class="avatar-placeholder">{{ initials }}</div>
                            </div>
                            <div class="profile-details">
                                <h3 class="profile-name">{{ displayName }}</h3>
                                <p class="profile-position">Должность не указана</p>
                                <ul class="profile-info-list">
                                    <li>
                                        <span class="info-label"><i class="bi bi-building me-2"></i>Подразделение:</span>
                                        <span class="info-value">—</span>
                                    </li>
                                    <li>
                                        <span class="info-label"><i class="bi bi-telephone me-2"></i>Внутренний телефон:</span>
                                        <span class="info-value">—</span>
                                    </li>
                                    <li>
                                        <span class="info-label"><i class="bi bi-phone me-2"></i>Мобильный телефон:</span>
                                        <span class="info-value">—</span>
                                    </li>
                                    <li>
                                        <span class="info-label"><i class="bi bi-envelope me-2"></i>Email:</span>
                                        <span class="info-value">{{ displayEmail }}</span>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="profile-tabs">
                            <div class="tab-buttons">
                                <button class="tab-btn" :class="{ active: activeTab === 'edit' }" @click="activeTab = 'edit'">
                                    <i class="bi bi-pencil-square me-1"></i> Редактировать профиль
                                </button>
                                <button class="tab-btn" :class="{ active: activeTab === 'password' }" @click="activeTab = 'password'">
                                    <i class="bi bi-key me-1"></i> Сменить пароль
                                </button>
                                <button class="tab-btn" :class="{ active: activeTab === 'activity' }" @click="activeTab = 'activity'">
                                    <i class="bi bi-clock-history me-1"></i> История активности
                                </button>
                            </div>

                            <div v-if="activeTab === 'edit'" class="tab-panel">
                                <el-form class="edit-form" @submit.prevent>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Мобильный телефон</label>
                                            <el-input placeholder="+7 (900) 123-45-67" />
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Личный Email</label>
                                            <el-input placeholder="name@company.ru" />
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Skype</label>
                                            <el-input placeholder="skype-id" />
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Telegram</label>
                                            <el-input placeholder="@telegram" />
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">О себе</label>
                                        <el-input type="textarea" :rows="3" placeholder="Расскажите немного о себе..." />
                                    </div>
                                    <el-button type="primary" native-type="submit">
                                        <i class="bi bi-check-lg me-1"></i> Сохранить изменения
                                    </el-button>
                                </el-form>
                            </div>

                            <div v-if="activeTab === 'password'" class="tab-panel">
                                <el-form class="edit-form" @submit.prevent>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Текущий пароль</label>
                                                <el-input type="password" show-password />
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Новый пароль</label>
                                                <el-input type="password" show-password />
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Подтвердите пароль</label>
                                                <el-input type="password" show-password />
                                            </div>
                                            <el-button type="primary" native-type="submit">
                                                <i class="bi bi-key me-1"></i> Сменить пароль
                                            </el-button>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="alert alert-info">
                                                <h6><i class="bi bi-info-circle me-1"></i> Требования к паролю:</h6>
                                                <ul class="mb-0 small">
                                                    <li>Минимум 8 символов</li>
                                                    <li>Хотя бы одна заглавная буква</li>
                                                    <li>Хотя бы одна цифра</li>
                                                    <li>Хотя бы один специальный символ</li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </el-form>
                            </div>

                            <div v-if="activeTab === 'activity'" class="tab-panel">
                                <ul class="activity-list">
                                    <li class="activity-item">
                                        <i class="bi bi-box-arrow-in-right activity-icon"></i>
                                        <div class="activity-text">
                                            <div>Вход в систему</div>
                                            <div class="activity-date">23 января 2026 г. 09:15</div>
                                        </div>
                                    </li>
                                    <li class="activity-item">
                                        <i class="bi bi-newspaper activity-icon"></i>
                                        <div class="activity-text">
                                            <div>Просмотр новости "Детский отдых 2026 год"</div>
                                            <div class="activity-date">21 января 2026 г. 11:20</div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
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

.panel {
    background: #fff;
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 16px;
    box-shadow: var(--shadow-sm);
}

.empty-state {
    color: var(--text-muted);
    font-size: 0.9rem;
}

.btn-link {
    color: var(--primary-color);
    text-decoration: none;
    font-weight: 500;
}

.profile-section h2 {
    color: var(--primary-color);
    text-align: center;
    margin-bottom: 30px;
    font-size: 1.5rem;
}

.profile-card {
    display: flex;
    gap: 30px;
    margin-bottom: 30px;
    padding: 20px;
    border: 1px solid var(--border-color);
    border-radius: 12px;
    background: #fff;
    box-shadow: var(--shadow-sm);
}

.profile-avatar {
    flex-shrink: 0;
}

.avatar-placeholder {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
    color: #fff;
    font-size: 2rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 3px solid var(--primary-color);
}

.profile-details {
    flex: 1;
}

.profile-name {
    color: var(--primary-color);
    font-size: 1.4rem;
    font-weight: 700;
    margin-bottom: 10px;
}

.profile-position {
    color: var(--text-muted);
    font-size: 1rem;
    margin-bottom: 15px;
}

.profile-info-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.profile-info-list li {
    padding: 8px 0;
    border-bottom: 1px solid #f0f0f0;
    display: flex;
    gap: 10px;
}

.profile-info-list li:last-child {
    border-bottom: none;
}

.info-label {
    color: var(--text-muted);
    min-width: 180px;
    font-weight: 500;
}

.info-value {
    color: var(--text-dark);
}

.profile-tabs {
    margin-top: 30px;
}

.tab-buttons {
    display: flex;
    gap: 4px;
    border-bottom: 2px solid var(--primary-color);
    flex-wrap: wrap;
}

.tab-btn {
    border: none;
    background: transparent;
    color: var(--text-dark);
    padding: 10px 20px;
    font-weight: 500;
    border-bottom: 3px solid transparent;
    transition: color var(--transition-fast);
}

.tab-btn.active {
    color: var(--primary-color);
    border-bottom-color: var(--primary-color);
}

.tab-panel {
    padding: 20px 0;
}

.edit-form .form-label {
    color: var(--text-dark);
    font-weight: 500;
}

.edit-form .form-control {
    border-color: var(--border-color);
}

.edit-form .form-control:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 0.2rem rgba(124, 45, 54, 0.25);
}

.activity-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.activity-item {
    padding: 12px 0;
    border-bottom: 1px solid #f0f0f0;
    display: flex;
    gap: 15px;
    align-items: flex-start;
}

.activity-icon {
    color: var(--primary-color);
    font-size: 1.2rem;
    flex-shrink: 0;
}

.activity-date {
    color: var(--text-muted);
    font-size: 0.85rem;
}

@media (max-width: 768px) {
    .profile-card {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .profile-info-list li {
        flex-direction: column;
        gap: 3px;
    }

    .info-label {
        min-width: auto;
    }
}
</style>
