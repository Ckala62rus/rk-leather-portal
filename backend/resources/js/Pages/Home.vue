<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '../components/Layout/AppLayout.vue';

const props = defineProps({
    news: {
        type: Array,
        default: () => []
    },
    departments: {
        type: Array,
        default: () => []
    },
    birthdays: {
        type: Array,
        default: () => []
    }
});
</script>

<template>
    <Head title="Главная" />
    <AppLayout>
        <div class="container">
            <div class="content-wrapper">
                <div class="content-inner">
                    <div class="row">
                        <!-- Левая колонка - Меню отделов -->
                        <div class="col-lg-3 sidebar-left">
                            <Link href="/director-line" prefetch class="sidebar-cta">
                                <div class="sidebar-cta-title">
                                    <i class="bi bi-chat-dots me-2"></i>Прямая линия
                                </div>
                                <div class="sidebar-cta-subtitle">с Генеральным директором</div>
                            </Link>
                            
                            <ul class="sidebar-menu">
                                <li v-for="department in departments" :key="department.id">
                                    <a href="#" class="sidebar-menu-link">
                                        {{ department.name }}
                                        <span class="dept-arrow" aria-hidden="true"></span>
                                    </a>
                                    <div class="submenu">
                                        <Link :href="`/contacts?department=${department.id}&tab=contacts`">Контакты</Link>
                                        <Link :href="`/contacts?department=${department.id}&tab=documents`">Документы</Link>
                                    </div>
                                </li>
                            </ul>
                        </div>

                        <!-- Центральная колонка - Новости -->
                        <div class="col-lg-6 news-section">
                            <div class="section-header">
                                <h2 class="section-title">
                                    <span class="section-title-icon">
                                        <i class="bi bi-newspaper"></i>
                                    </span>
                                    Новости
                                </h2>
                                <Link href="/news" prefetch class="news-more">
                                    Все новости <i class="bi bi-arrow-right"></i>
                                </Link>
                            </div>
                            
                            <article v-for="newsItem in news" :key="newsItem.id" class="news-item">
                                <div class="news-header">
                                    <span v-if="newsItem.is_new" class="news-badge">NEW</span>
                                    <h3 class="news-title">
                                        <Link :href="`/news/${newsItem.id}`">{{ newsItem.title }}</Link>
                                    </h3>
                                </div>
                                <div class="news-meta">
                                    <span><i class="bi bi-calendar3 me-1"></i>{{ formatDate(newsItem.published_at || newsItem.created_at) }}</span>
                                    <span><i class="bi bi-clock me-1"></i>{{ formatTime(newsItem.published_at || newsItem.created_at) }}</span>
                                </div>
                                <div class="news-content">
                                    <div class="news-image" v-if="newsItem.image">
                                        <img :src="newsItem.image" :alt="newsItem.title" />
                                    </div>
                                    <div class="news-text">
                                        <p>{{ truncate(newsItem.preview_text || newsItem.content, 150) }}</p>
                                        <Link :href="`/news/${newsItem.id}`" class="news-more">
                                            Подробнее <i class="bi bi-arrow-right"></i>
                                        </Link>
                                    </div>
                                </div>
                            </article>
                        </div>

                        <!-- Правая колонка - Дни рождения -->
                        <div class="col-lg-3 sidebar-right">
                            <div class="birthdays-section">
                                <div class="section-header">
                                    <h3 class="section-title">
                                        <span class="section-title-icon">
                                            <i class="bi bi-gift"></i>
                                        </span>
                                        Дни рождения
                                    </h3>
                                </div>
                                
                                <div v-for="group in birthdays" :key="group.date" class="birthday-group">
                                    <div class="birthday-date" :class="{ today: group.isToday }">
                                        <i :class="group.isToday ? 'bi bi-star-fill' : 'bi bi-calendar-event'"></i>
                                        {{ group.label }}
                                    </div>
                                    <ul class="birthday-list">
                                        <li v-for="person in group.people" :key="person.id">
                                            <span class="birthday-icon">
                                                <i class="bi bi-balloon-fill"></i>
                                            </span>
                                            <a href="#">{{ person.full_name }}</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script>
export default {
    methods: {
        formatDate(date) {
            return new Date(date).toLocaleDateString('ru-RU', {
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });
        },
        formatTime(date) {
            return new Date(date).toLocaleTimeString('ru-RU', {
                hour: '2-digit',
                minute: '2-digit'
            });
        },
        truncate(text, length) {
            if (!text) return '';
            return text.length > length ? text.substring(0, length) + '...' : text;
        }
    }
}
</script>

<style scoped>
.content-wrapper {
    background: var(--bg-light);
    border-radius: 16px;
    box-shadow: var(--shadow-lg);
    overflow: visible;
}

.content-inner {
    padding: 24px;
}

.sidebar-left {
    border-right: 1px solid var(--border-color);
    padding-right: 24px;
    position: relative;
    z-index: 2;
    overflow: visible;
}

.sidebar-cta {
    background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
    color: white;
    padding: 16px;
    border-radius: 12px;
    margin-bottom: 20px;
    text-decoration: none;
    display: block;
    transition: transform 0.15s ease, box-shadow 0.15s ease;
}

.sidebar-cta:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 16px rgba(124, 45, 54, 0.25);
    color: white;
}

.sidebar-cta-title {
    font-weight: 600;
    font-size: 0.9rem;
    margin-bottom: 4px;
}

.sidebar-cta-subtitle {
    font-size: 0.75rem;
    opacity: 0.9;
}

.sidebar-menu {
    list-style: none;
    padding: 0;
    margin: 0;
}

.sidebar-menu > li {
    margin-bottom: 2px;
    position: relative;
}

.sidebar-menu-link {
    color: var(--text-medium);
    text-decoration: none;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 12px;
    border-radius: 8px;
    font-size: 0.875rem;
    font-weight: 500;
    transition: all 0.15s ease;
}

.sidebar-menu-link:hover {
    background: rgba(124, 45, 54, 0.06);
    color: var(--primary-color);
}

.sidebar-menu-link.active {
    background: rgba(124, 45, 54, 0.1);
    color: var(--primary-color);
}

.sidebar-menu-link .dept-arrow {
    position: relative;
    width: 10px;
    height: 10px;
    flex: 0 0 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.sidebar-menu-link .dept-arrow::before {
    content: '';
    width: 6px;
    height: 6px;
    border-right: 2px solid #111;
    border-bottom: 2px solid #111;
    transform: rotate(-45deg);
    transition: transform 0.3s ease-in-out;
}

.sidebar-menu > li:hover > .submenu {
    display: block;
}

.sidebar-menu > li:hover > .sidebar-menu-link .dept-arrow::before {
    transform: rotate(45deg);
}

/* Подменю всегда в потоке (под кнопкой), не всплывающее окно — на всех экранах */
.submenu {
    display: none;
    position: static;
    margin-left: 0;
    margin-top: 4px;
    padding: 8px 8px 8px 20px;
    background: transparent;
    border: none;
    box-shadow: none;
    border-radius: 0;
}

.submenu a {
    display: block;
    color: var(--text-medium);
    text-decoration: none;
    padding: 10px 14px;
    border-radius: 8px;
    font-size: 0.85rem;
    transition: all var(--transition-fast);
}

.submenu a:hover {
    background: rgba(124, 45, 54, 0.08);
    color: var(--primary-color);
}

.news-section {
    padding: 0 24px;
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

.news-item {
    background: #fafafa;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 16px;
    transition: all 0.15s ease;
    border: 1px solid transparent;
}

.news-item:hover {
    background: #f5f5f5;
    border-color: var(--border-color);
    box-shadow: var(--shadow-sm);
}

.news-header {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-bottom: 12px;
}

.news-badge {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
    font-size: 0.65rem;
    font-weight: 700;
    padding: 3px 8px;
    border-radius: 4px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    flex-shrink: 0;
}

.news-title {
    font-size: 1.05rem;
    font-weight: 600;
    margin: 0;
    line-height: 1.4;
}

.news-title a {
    color: var(--text-dark);
    text-decoration: none;
    transition: color var(--transition-fast);
}

.news-title a:hover {
    color: var(--primary-color);
}

.news-meta {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 12px;
    font-size: 0.8rem;
    color: var(--text-muted);
}

.news-meta i {
    color: var(--primary-color);
    opacity: 0.7;
}

.news-content {
    display: flex;
    gap: 16px;
}

.news-image {
    flex-shrink: 0;
    width: 140px;
    height: 100px;
    border-radius: 10px;
    overflow: hidden;
    background: #e5e5e5;
}

.news-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform var(--transition-normal);
}

.news-item:hover .news-image img {
    transform: scale(1.05);
}

.news-text {
    flex: 1;
    font-size: 0.875rem;
    color: var(--text-medium);
    line-height: 1.6;
}

.news-text p {
    margin: 0 0 10px 0;
}

.news-more {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    color: var(--primary-color);
    text-decoration: none;
    font-weight: 500;
    font-size: 0.85rem;
    transition: gap var(--transition-fast);
}

.news-more:hover {
    gap: 8px;
    color: var(--primary-light);
}

.sidebar-right {
    border-left: 1px solid var(--border-color);
    padding-left: 24px;
}

.birthdays-section .section-header {
    border-bottom: none;
    padding-bottom: 0;
    margin-bottom: 16px;
}

.birthdays-section .section-title {
    font-size: 1.1rem;
}

.birthday-group {
    margin-bottom: 20px;
}

.birthday-date {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(124, 45, 54, 0.08);
    color: var(--primary-color);
    font-weight: 600;
    font-size: 0.8rem;
    padding: 6px 12px;
    border-radius: 20px;
    margin-bottom: 10px;
}

.birthday-date.today {
    background: linear-gradient(135deg, #fbbf24, #f59e0b);
    color: white;
}

.birthday-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.birthday-list li {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 0;
    border-bottom: 1px solid var(--border-color);
}

.birthday-list li:last-child {
    border-bottom: none;
}

.birthday-icon {
    width: 28px;
    height: 28px;
    background: linear-gradient(135deg, #fbbf24, #f59e0b);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 0.75rem;
    flex-shrink: 0;
}

.birthday-list a {
    color: var(--text-medium);
    text-decoration: none;
    font-size: 0.85rem;
    transition: color var(--transition-fast);
}

.birthday-list a:hover {
    color: var(--primary-color);
}


@media (max-width: 991px) {
    .sidebar-left,
    .sidebar-right {
        border: none;
        padding: 0;
        margin-bottom: 24px;
    }

    .sidebar-left {
        border-bottom: 1px solid var(--border-color);
        padding-bottom: 24px;
    }

    .news-section {
        padding: 0;
    }

    .sidebar-right {
        border-top: 1px solid var(--border-color);
        padding-top: 24px;
    }

    .news-content {
        flex-direction: column;
    }

    .news-image {
        width: 100%;
        height: 180px;
    }
}

@media (max-width: 576px) {
    .content-inner {
        padding: 16px;
    }

    .section-title {
        font-size: 1.2rem;
    }

    .news-item {
        padding: 16px;
    }
}
</style>
