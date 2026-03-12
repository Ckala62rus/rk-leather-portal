<template>
    <AppLayout>
        <div class="container">
            <div class="content-wrapper">
                <div class="content-inner">
                    <div class="row">
                        <!-- Левая колонка - Меню отделов -->
                        <div class="col-lg-3 sidebar-left">
                            <Link href="/director-line" class="sidebar-cta">
                                <div class="sidebar-cta-title">
                                    <i class="bi bi-chat-dots me-2"></i>Прямая линия
                                </div>
                                <div class="sidebar-cta-subtitle">с Генеральным директором</div>
                            </Link>
                            
                            <ul class="sidebar-menu">
                                <li v-for="department in departments" :key="department.id">
                                    <a href="#" class="sidebar-menu-link">
                                        {{ department.name }}
                                        <span class="arrow">▶</span>
                                    </a>
                                    <div class="submenu">
                                        <Link :href="`/contacts?department=${department.id}`">Контакты</Link>
                                        <Link :href="`/documents?department=${department.id}`">Документы</Link>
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
                                <Link href="/news" class="news-more">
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
                                    <span><i class="bi bi-calendar3 me-1"></i>{{ formatDate(newsItem.created_at) }}</span>
                                    <span><i class="bi bi-clock me-1"></i>{{ formatTime(newsItem.created_at) }}</span>
                                </div>
                                <div class="news-content">
                                    <div class="news-image" v-if="newsItem.image">
                                        <img :src="newsItem.image" :alt="newsItem.title" />
                                    </div>
                                    <div class="news-text">
                                        <p>{{ truncate(newsItem.content, 150) }}</p>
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

<script setup>
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/components/Layout/AppLayout.vue';

defineProps({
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

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('ru-RU', {
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    });
};

const formatTime = (date) => {
    return new Date(date).toLocaleTimeString('ru-RU', {
        hour: '2-digit',
        minute: '2-digit'
    });
};

const truncate = (text, length) => {
    if (!text) return '';
    return text.length > length ? text.substring(0, length) + '...' : text;
};
</script>

<style scoped>
.content-wrapper {
    background: var(--bg-light);
    border-radius: 16px;
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    overflow: hidden;
}

.content-inner {
    padding: 24px;
}

.sidebar-left {
    border-right: 1px solid var(--border-color);
    padding-right: 24px;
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
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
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
    transition: color 0.15s ease;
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
}

.news-text {
    flex: 1;
    font-size: 0.875rem;
    color: var(--text-medium);
    line-height: 1.6;
}

.news-more {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    color: var(--primary-color);
    text-decoration: none;
    font-weight: 500;
    font-size: 0.85rem;
    transition: gap 0.15s ease;
}

.news-more:hover {
    gap: 8px;
    color: var(--primary-light);
}

.sidebar-right {
    border-left: 1px solid var(--border-color);
    padding-left: 24px;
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
    transition: color 0.15s ease;
}

.birthday-list a:hover {
    color: var(--primary-color);
}
</style>
