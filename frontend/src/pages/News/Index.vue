<template>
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
                                        <a 
                                            href="#" 
                                            class="category-link"
                                            :class="{ active: selectedCategory === null }"
                                            @click.prevent="selectCategory(null)"
                                        >
                                            <span>Все новости</span>
                                            <span class="category-count">{{ totalNews }}</span>
                                        </a>
                                    </li>
                                    <li v-for="category in categories" :key="category.id">
                                        <a 
                                            href="#" 
                                            class="category-link"
                                            :class="{ active: selectedCategory === category.id }"
                                            @click.prevent="selectCategory(category.id)"
                                        >
                                            <span>{{ category.name }}</span>
                                            <span class="category-count">{{ category.count || 0 }}</span>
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
                                    Все новости
                                </h1>
                                <p class="page-subtitle">Актуальные новости и события компании</p>
                            </div>
                            
                            <!-- Фильтры и поиск -->
                            <div class="news-filters">
                                <div class="search-box">
                                    <i class="bi bi-search"></i>
                                    <el-input 
                                        v-model="searchQuery"
                                        placeholder="Поиск по новостям..."
                                        clearable
                                        @input="handleSearch"
                                    />
                                </div>
                                <el-select v-model="sortBy" placeholder="Сортировка" @change="loadNews">
                                    <el-option label="По дате" value="date" />
                                    <el-option label="По популярности" value="views" />
                                    <el-option label="По алфавиту" value="title" />
                                </el-select>
                            </div>
                            
                            <!-- Список новостей -->
                            <div class="news-list" v-loading="loading">
                                <article v-for="newsItem in news" :key="newsItem.id" class="news-item">
                                    <div class="news-header">
                                        <span v-if="newsItem.is_new" class="news-badge">NEW</span>
                                        <span v-if="newsItem.category" class="news-badge category">
                                            {{ newsItem.category.name }}
                                        </span>
                                        <h3 class="news-title">
                                            <Link :href="`/news/${newsItem.id}`">{{ newsItem.title }}</Link>
                                        </h3>
                                    </div>
                                    <div class="news-meta">
                                        <span><i class="bi bi-calendar3 me-1"></i>{{ formatDate(newsItem.created_at) }}</span>
                                        <span><i class="bi bi-clock me-1"></i>{{ formatTime(newsItem.created_at) }}</span>
                                        <span v-if="newsItem.views_count"><i class="bi bi-eye me-1"></i>{{ newsItem.views_count }} просмотров</span>
                                    </div>
                                    <div class="news-content">
                                        <div class="news-image" v-if="newsItem.image">
                                            <img :src="newsItem.image" :alt="newsItem.title" />
                                        </div>
                                        <div class="news-text">
                                            <p>{{ truncate(newsItem.content, 200) }}</p>
                                            <Link :href="`/news/${newsItem.id}`" class="news-more">
                                                Подробнее <i class="bi bi-arrow-right"></i>
                                            </Link>
                                        </div>
                                    </div>
                                </article>
                                
                                <el-empty v-if="!loading && news.length === 0" description="Новости не найдены" />
                            </div>

                            <!-- Пагинация -->
                            <el-pagination
                                v-if="pagination.last_page > 1"
                                v-model:current-page="currentPage"
                                :page-size="pagination.per_page"
                                :total="pagination.total"
                                layout="prev, pager, next"
                                @current-change="handlePageChange"
                                class="pagination-wrapper"
                            />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue';
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/components/Layout/AppLayout.vue';
import newsApi from '@/api/modules/news';

const loading = ref(false);
const searchQuery = ref('');
const sortBy = ref('date');
const selectedCategory = ref(null);
const currentPage = ref(1);

const news = ref([]);
const categories = ref([]);
const totalNews = ref(0);
const pagination = reactive({
    current_page: 1,
    last_page: 1,
    per_page: 10,
    total: 0
});

const loadNews = async () => {
    loading.value = true;
    try {
        const params = {
            page: currentPage.value,
            limit: 10,
            category_id: selectedCategory.value,
            sort: sortBy.value,
            search: searchQuery.value || undefined
        };
        
        const response = await newsApi.getNews(params);
        
        if (response.data.status) {
            news.value = response.data.data.news;
            pagination.current_page = response.data.data.pagination.current_page;
            pagination.last_page = response.data.data.pagination.last_page;
            pagination.per_page = response.data.data.pagination.per_page;
            pagination.total = response.data.data.pagination.total;
        }
    } catch (error) {
        console.error('Ошибка при загрузке новостей', error);
    } finally {
        loading.value = false;
    }
};

const selectCategory = (categoryId) => {
    selectedCategory.value = categoryId;
    currentPage.value = 1;
    loadNews();
};

const handlePageChange = (page) => {
    currentPage.value = page;
    loadNews();
};

const handleSearch = () => {
    currentPage.value = 1;
    loadNews();
};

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

onMounted(() => {
    loadNews();
});
</script>

<style scoped>
.sidebar-left {
    border-right: 1px solid var(--border-color);
    padding-right: 24px;
}

.categories-section {
    position: sticky;
    top: 100px;
}

.categories-title {
    color: var(--primary-color);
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
    color: var(--text-medium);
    text-decoration: none;
    border-radius: 8px;
    transition: all 0.15s ease;
    font-size: 0.9rem;
    font-weight: 500;
    cursor: pointer;
}

.category-link:hover {
    background: rgba(124, 45, 54, 0.06);
    color: var(--primary-color);
}

.category-link.active {
    background: rgba(124, 45, 54, 0.1);
    color: var(--primary-color);
}

.category-count {
    background: rgba(124, 45, 54, 0.1);
    color: var(--primary-color);
    font-size: 0.75rem;
    font-weight: 600;
    padding: 2px 8px;
    border-radius: 12px;
    min-width: 24px;
    text-align: center;
}

.category-link.active .category-count {
    background: var(--primary-color);
    color: white;
}

.news-content-section {
    padding-left: 24px;
}

.page-header {
    margin-bottom: 32px;
}

.page-title {
    color: var(--primary-color);
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 12px;
}

.page-subtitle {
    color: var(--text-muted);
    font-size: 0.95rem;
}

.news-filters {
    display: flex;
    gap: 12px;
    margin-bottom: 24px;
}

.search-box {
    flex: 1;
    position: relative;
}

.search-box i {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--text-muted);
    z-index: 1;
}

.search-box :deep(.el-input__wrapper) {
    padding-left: 36px;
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

.news-badge.category {
    background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
}

.news-title {
    font-size: 1.1rem;
    font-weight: 600;
    margin: 0;
    line-height: 1.4;
    flex: 1;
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
    gap: 16px;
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
    width: 160px;
    height: 120px;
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

.pagination-wrapper {
    display: flex;
    justify-content: center;
    margin-top: 32px;
    padding-top: 24px;
    border-top: 1px solid var(--border-color);
}
</style>
