<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import AppLayout from '../../components/Layout/AppLayout.vue';

const props = defineProps({
    playlists: { type: Array, default: () => [] },
    categories: { type: Array, default: () => [] },
    totalPlaylists: { type: Number, default: 0 },
    selectedCategory: { type: Object, default: null },
    search: { type: String, default: '' }
});

const searchInput = ref(props.search);
const categoryId = ref(props.selectedCategory?.id ?? '');

const selectCategory = (id) => {
    router.get('/rktube', {
        category_id: id || undefined,
        search: searchInput.value || undefined
    }, { preserveState: true, preserveScroll: true });
};

const doSearch = () => {
    router.get('/rktube', {
        category_id: categoryId.value || undefined,
        search: searchInput.value || undefined
    }, { preserveState: true, preserveScroll: true });
};

const pageTitle = computed(() => props.selectedCategory?.name || 'RkTube — Видео');
const pageSubtitle = computed(() =>
    props.selectedCategory ? `Категория: ${props.selectedCategory.name}` : 'Корпоративное видео'
);

const totalPlaylists = computed(() => props.totalPlaylists ?? 0);

const placeholderImg = '/images/news-placeholder.svg';
</script>

<template>
    <Head :title="pageTitle" />
    <AppLayout>
        <div class="container">
            <div class="content-wrapper">
                <div class="content-inner">
                    <div class="row">
                        <div class="col-lg-3 sidebar-left">
                            <div class="search-section mb-3">
                                <input
                                    v-model="searchInput"
                                    type="text"
                                    class="form-control"
                                    placeholder="Поиск по плейлистам..."
                                    @keyup.enter="doSearch"
                                />
                                <button class="btn btn-primary mt-2 w-100" @click="doSearch">Найти</button>
                            </div>
                            <div class="categories-section">
                                <h2 class="categories-title">
                                    <i class="bi bi-collection-play"></i>
                                    Категории
                                </h2>
                                <ul class="categories-list">
                                    <li>
                                        <a
                                            href="#"
                                            class="category-link"
                                            :class="{ active: !selectedCategory }"
                                            @click.prevent="selectCategory(null)"
                                        >
                                            <span>Все плейлисты</span>
                                            <span class="category-count">{{ totalPlaylists }}</span>
                                        </a>
                                    </li>
                                    <li v-for="category in categories" :key="category.id">
                                        <a
                                            href="#"
                                            class="category-link"
                                            :class="{ active: selectedCategory && selectedCategory.id === category.id }"
                                            @click.prevent="selectCategory(category.id)"
                                        >
                                            <span>{{ category.name }}</span>
                                            <span class="category-count">{{ category.playlists_count || 0 }}</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="col-lg-9 rktube-content">
                            <div class="page-header">
                                <h1 class="page-title">
                                    <span class="page-title-icon"><i class="bi bi-camera-video"></i></span>
                                    {{ pageTitle }}
                                </h1>
                                <p class="page-subtitle">{{ pageSubtitle }}</p>
                            </div>

                            <div class="playlists-grid">
                                <Link
                                    v-for="p in playlists"
                                    :key="p.id"
                                    :href="`/rktube/playlist/${p.id}`"
                                    class="playlist-card"
                                >
                                    <div class="playlist-preview">
                                        <img :src="p.preview_url || placeholderImg" :alt="p.name" />
                                    </div>
                                    <div class="playlist-body">
                                        <h3 class="playlist-name">{{ p.name }}</h3>
                                        <p v-if="p.description" class="playlist-desc">{{ p.description }}</p>
                                        <span class="playlist-meta">{{ p.videos_count ?? 0 }} видео</span>
                                    </div>
                                </Link>
                            </div>

                            <div v-if="playlists.length === 0" class="empty-state">
                                <p>Плейлистов не найдено</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
.sidebar-left {
    border-right: 1px solid rgba(0, 0, 0, 0.08);
    padding-right: 24px;
}
.categories-section { position: sticky; top: 100px; }
.categories-title {
    color: #7c2d36;
    font-size: 1.1rem;
    font-weight: 700;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}
.categories-list { list-style: none; padding: 0; margin: 0; }
.categories-list li { margin-bottom: 4px; }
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
.category-link:hover { background: rgba(124, 45, 54, 0.06); color: #7c2d36; }
.category-link.active { background: rgba(124, 45, 54, 0.1); color: #7c2d36; }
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
.category-link.active .category-count { background: #7c2d36; color: white; }
.rktube-content { padding-left: 24px; }
.page-header { margin-bottom: 24px; }
.page-title {
    color: #7c2d36;
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 12px;
}
.page-subtitle { color: #6b7280; font-size: 0.95rem; }
.playlists-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 24px;
}
.playlist-card {
    display: block;
    border: 1px solid #ebeef5;
    border-radius: 12px;
    overflow: hidden;
    background: #fff;
    text-decoration: none;
    color: inherit;
    transition: box-shadow 0.2s, transform 0.2s;
}
.playlist-card:hover {
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
    transform: translateY(-2px);
}
.playlist-preview {
    aspect-ratio: 16/9;
    background: #f5f7fa;
    overflow: hidden;
}
.playlist-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.playlist-body { padding: 16px; }
.playlist-name { margin: 0 0 8px; font-size: 1.1rem; color: #333; }
.playlist-desc {
    font-size: 0.9rem;
    color: #6b7280;
    margin: 0 0 8px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.playlist-meta { font-size: 0.8rem; color: #909399; }
.empty-state { text-align: center; padding: 60px 20px; color: #6b7280; }
</style>
