<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '../../components/Layout/AppLayout.vue';

const props = defineProps({
    albums: { type: Array, default: () => [] }
});

const placeholderImg = '/images/news-placeholder.svg';

const formatDate = (d) => {
    if (!d) return '';
    try {
        return new Date(d).toLocaleDateString('ru-RU', { day: 'numeric', month: 'long', year: 'numeric' });
    } catch {
        return d;
    }
};
</script>

<template>
    <Head title="Фотогалерея" />
    <AppLayout>
        <div class="container">
            <div class="content-wrapper">
                <div class="content-inner">
                    <div class="page-header">
                        <h1 class="page-title">
                            <span class="page-title-icon"><i class="bi bi-images"></i></span>
                            Фотогалерея
                        </h1>
                        <p class="page-subtitle">Альбомы фотографий с мероприятий</p>
                    </div>

                    <div class="albums-grid">
                        <Link
                            v-for="a in albums"
                            :key="a.id"
                            :href="`/gallery/${a.id}`"
                            class="album-card"
                        >
                            <div class="album-preview">
                                <img :src="a.preview_url || placeholderImg" :alt="a.name" />
                            </div>
                            <div class="album-body">
                                <h3 class="album-name">{{ a.name }}</h3>
                                <p v-if="a.date" class="album-date">{{ formatDate(a.date) }}</p>
                                <p v-if="a.description" class="album-desc">{{ a.description }}</p>
                                <span class="album-meta">{{ a.photos_count ?? 0 }} фото</span>
                            </div>
                        </Link>
                    </div>

                    <div v-if="albums.length === 0" class="empty-state">
                        <p>Альбомов пока нет</p>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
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
.albums-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 24px;
}
.album-card {
    display: block;
    border: 1px solid #ebeef5;
    border-radius: 12px;
    overflow: hidden;
    background: #fff;
    text-decoration: none;
    color: inherit;
    transition: box-shadow 0.2s, transform 0.2s;
}
.album-card:hover {
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
    transform: translateY(-2px);
}
.album-preview {
    aspect-ratio: 16/9;
    background: #f5f7fa;
    overflow: hidden;
}
.album-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.album-body { padding: 16px; }
.album-name { margin: 0 0 8px; font-size: 1.1rem; color: #333; }
.album-date { font-size: 0.85rem; color: #909399; margin: 0 0 4px; }
.album-desc {
    font-size: 0.9rem;
    color: #6b7280;
    margin: 0 0 8px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.album-meta { font-size: 0.8rem; color: #909399; }
.empty-state { text-align: center; padding: 60px 20px; color: #6b7280; }
</style>
