<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { computed } from 'vue';
import AppLayout from '../../components/Layout/AppLayout.vue';

const props = defineProps({
    news: {
        type: Array,
        default: () => []
    },
    categories: {
        type: Array,
        default: () => []
    },
    selectedCategory: {
        type: Object,
        default: null
    },
    pagination: {
        type: Object,
        default: () => ({})
    }
});

const selectCategory = (categoryId) => {
    router.get('/news', { category_id: categoryId }, {
        preserveState: true,
        preserveScroll: true,
    });
};

const pageTitle = computed(() => props.selectedCategory?.name || 'Все новости');
const pageSubtitle = computed(() => (
    props.selectedCategory
        ? `Категория: ${props.selectedCategory.name}`
        : 'Актуальные новости и события компании'
));

const buildPageLink = (page) => {
    const params = new URLSearchParams();
    params.set('page', page);
    if (props.selectedCategory?.id) {
        params.set('category_id', props.selectedCategory.id);
    }
    return `/news?${params.toString()}`;
};
</script>

<template>
    <Head :title="pageTitle" />
    <AppLayout>
        <div class="container">
            <div class="content-wrapper">
                <div class="content-inner">
                    <div class="row">
                        <!-- Левая колонка - Категории -->
                        <div class="col-lg-3 sidebar-left">
                            <div class="categories-section">
                                <h2 class="categories-title">
                                    <i class="bi bi-folder-fill"></i>
                                    Категории новостей
                                </h2>
                                <ul class="categories-list">
                                    <li>
                                        <Link href="/news" class="category-link" :class="{ active: !selectedCategory }">
                                            <span>Все новости</span>
                                            <span class="category-count">{{ pagination.total || 0 }}</span>
                                        </Link>
                                    </li>
                                    <li v-for="category in categories" :key="category.id">
                                        <a
                                            href="#"
                                            class="category-link"
                                            :class="{ active: selectedCategory && selectedCategory.id === category.id }"
                                            @click.prevent="selectCategory(category.id)"
                                        >
                                            <span>{{ category.name }}</span>
                                            <span class="category-count">{{ category.news_count || 0 }}</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <!-- Правая колонка - Контент -->
                        <div class="col-lg-9 news-content-section">
                            <div class="page-header">
                                <h1 class="page-title">
                                    <span class="page-title-icon">
                                        <i class="bi bi-newspaper"></i>
                                    </span>
                                    {{ pageTitle }}
                                </h1>
                                <p class="page-subtitle">{{ pageSubtitle }}</p>
                            </div>
                            
                            <!-- Список новостей -->
                            <div class="news-list">
                                <article v-for="newsItem in news" :key="newsItem.id" class="news-item">
                                    <div class="news-header">
                                        <span v-if="isNewToday(newsItem.created_at)" class="news-badge">NEW</span>
                                        <span v-if="newsItem.category" class="news-badge category">
                                            {{ newsItem.category.name }}
                                        </span>
                                        <h3 class="news-title">
                                            <Link :href="`/news/${newsItem.id}`">{{ newsItem.title }}</Link>
                                        </h3>
                                    </div>
                                    <div class="news-meta">
                                        <span><i class="bi bi-calendar3 me-1"></i>{{ formatDate(newsItem.published_at || newsItem.created_at) }}</span>
                                        <span><i class="bi bi-clock me-1"></i>{{ formatTime(newsItem.published_at || newsItem.created_at) }}</span>
                                        <span v-if="newsItem.views_count"><i class="bi bi-eye me-1"></i>{{ newsItem.views_count }} просмотров</span>
                                    </div>
                                    <div class="news-content">
                                        <div class="news-image" v-if="newsItem.image">
                                            <img :src="newsItem.image" :alt="newsItem.title" />
                                        </div>
                                        <div class="news-text">
                                            <p>{{ truncate(newsItem.preview_text || newsItem.content, 200) }}</p>
                                            <Link :href="`/news/${newsItem.id}`" class="news-more">
                                                Подробнее <i class="bi bi-arrow-right"></i>
                                            </Link>
                                        </div>
                                    </div>
                                </article>
                                
                                <div v-if="news.length === 0" class="empty-state">
                                    <p>Новости не найдены</p>
                                </div>
                            </div>

                            <!-- Пагинация через Inertia -->
                            <div v-if="pagination.last_page > 1" class="pagination-wrapper">
                                <Link 
                                    v-if="pagination.current_page > 1"
                                    :href="buildPageLink(pagination.current_page - 1)"
                                    class="pagination-link"
                                >
                                    Назад
                                </Link>
                                <span class="pagination-info">
                                    Страница {{ pagination.current_page }} из {{ pagination.last_page }}
                                </span>
                                <Link 
                                    v-if="pagination.current_page < pagination.last_page"
                                    :href="buildPageLink(pagination.current_page + 1)"
                                    class="pagination-link"
                                >
                                    Вперед
                                </Link>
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
        },
        isNewToday(date) {
            const newsDate = new Date(date);
            const today = new Date();
            return newsDate.toDateString() === today.toDateString();
        }
    }
}
</script>

<style scoped>
.sidebar-left {
    border-right: 1px solid rgba(0, 0, 0, 0.08);
    padding-right: 24px;
}

.categories-section {
    position: sticky;
    top: 100px;
}

.categories-title {
    color: #7c2d36;
    font-size: 1.1rem;
    font-weight: 700;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.categories-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.categories-list li {
    margin-bottom: 4px;
}

.category-link {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 16px;
    color: #4a4a4a;
    text-decoration: none;
    border-radius: 8px;
    transition: all 0.15s ease;
    font-size: 0.9rem;
    font-weight: 500;
    cursor: pointer;
}

.category-link:hover {
    background: rgba(124, 45, 54, 0.06);
    color: #7c2d36;
}

.category-link.active {
    background: rgba(124, 45, 54, 0.1);
    color: #7c2d36;
}

.category-count {
    background: rgba(124, 45, 54, 0.1);
    color: #7c2d36;
    font-size: 0.75rem;
    font-weight: 600;
    padding: 2px 8px;
    border-radius: 12px;
    min-width: 24px;
    text-align: center;
}

.category-link.active .category-count {
    background: #7c2d36;
    color: white;
}

.news-content-section {
    padding-left: 24px;
}

.page-header {
    margin-bottom: 32px;
}

.page-title {
    color: #7c2d36;
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.page-subtitle {
    color: #6b7280;
    font-size: 0.95rem;
}

.news-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.news-item {
    background: #fafafa;
    border-radius: 12px;
    padding: 20px;
    transition: all 0.15s ease;
    border: 1px solid transparent;
}

.news-item:hover {
    background: #f5f5f5;
    border-color: rgba(0, 0, 0, 0.08);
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

.news-badge.category {
    background: linear-gradient(135deg, #7c2d36, #9a3a45);
}

.news-title {
    font-size: 1.1rem;
    font-weight: 600;
    margin: 0;
    line-height: 1.4;
    flex: 1;
}

.news-title a {
    color: #1a1a1a;
    text-decoration: none;
    transition: color 0.15s ease;
}

.news-title a:hover {
    color: #7c2d36;
}

.news-meta {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 12px;
    font-size: 0.8rem;
    color: #6b7280;
}

.news-content {
    display: flex;
    gap: 16px;
}

.news-image {
    flex-shrink: 0;
    width: 160px;
    height: 110px;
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
    color: #4a4a4a;
    line-height: 1.6;
}

.pagination-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 16px;
    margin-top: 32px;
    padding-top: 24px;
    border-top: 1px solid rgba(0, 0, 0, 0.08);
}

.pagination-link {
    padding: 8px 16px;
    color: #7c2d36;
    text-decoration: none;
    border: 1px solid rgba(124, 45, 54, 0.2);
    border-radius: 6px;
    transition: all 0.15s ease;
}

.pagination-link:hover {
    background: rgba(124, 45, 54, 0.1);
    border-color: #7c2d36;
}

.pagination-info {
    color: #6b7280;
    font-size: 0.875rem;
}

.empty-state {
    text-align: center;
    padding: 40px;
    color: #6b7280;
}
</style>
