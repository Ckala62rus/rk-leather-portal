<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import AppLayout from '../../components/Layout/AppLayout.vue';
import ImageLightbox from '../../components/ImageLightbox.vue';

const props = defineProps({
    album: { type: Object, required: true }
});

const photos = computed(() => props.album?.photos || []);
const lightboxOpen = ref(false);
const lightboxIndex = ref(0);

const formatDate = (d) => {
    if (!d) return '';
    try {
        return new Date(d).toLocaleDateString('ru-RU', {
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        });
    } catch {
        return d;
    }
};

const openLightbox = (index) => {
    lightboxIndex.value = index;
    lightboxOpen.value = true;
};
</script>

<template>
    <Head :title="album?.name || 'Фотогалерея'" />
    <AppLayout>
        <div class="container">
            <div class="content-wrapper">
                <div class="content-inner">
                    <div class="gallery-detail">
                        <div class="gallery-breadcrumbs">
                            <Link href="/" class="breadcrumb-link">Главная</Link>
                            <span class="breadcrumb-separator">/</span>
                            <Link href="/gallery" class="breadcrumb-link">Фотогалерея</Link>
                            <span class="breadcrumb-separator">/</span>
                            <span class="breadcrumb-current">{{ album.name }}</span>
                        </div>
                        <div class="gallery-header">
                            <h1 class="gallery-title">{{ album.name }}</h1>
                            <div class="gallery-meta">
                                <span v-if="album.date">
                                    <i class="bi bi-calendar3 me-1"></i>{{ formatDate(album.date) }}
                                </span>
                                <span v-if="photos.length">{{ photos.length }} фото</span>
                            </div>
                            <p v-if="album.description" class="gallery-desc">{{ album.description }}</p>
                        </div>

                        <div v-if="photos.length" class="gallery-grid">
                            <button
                                v-for="(photo, index) in photos"
                                :key="photo.id || index"
                                type="button"
                                class="gallery-item"
                                @click="openLightbox(index)"
                            >
                                <img :src="photo.thumb_url || photo.url" :alt="photo.name" />
                            </button>
                        </div>

                        <div v-else class="empty-state">В альбоме пока нет фотографий</div>

                        <ImageLightbox
                            v-model="lightboxOpen"
                            :images="photos"
                            :initial-index="lightboxIndex"
                        />

                        <div class="gallery-footer">
                            <Link href="/gallery" class="btn-back">
                                <i class="bi bi-arrow-left"></i>
                                Вернуться к альбомам
                            </Link>
                            <Link href="/" class="btn-home">
                                <i class="bi bi-house"></i>
                                На главную
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
.gallery-detail {
    max-width: 1000px;
    margin: 0 auto;
}
.gallery-breadcrumbs {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.8rem;
    color: var(--text-muted, #6b7280);
    margin-bottom: 16px;
}
.breadcrumb-link {
    color: var(--text-medium, #4a4a4a);
    text-decoration: none;
}
.breadcrumb-link:hover { color: var(--primary-color, #7c2d36); }
.breadcrumb-separator { color: #9ca3af; }
.breadcrumb-current { color: #111827; font-weight: 500; }

.gallery-header {
    margin-bottom: 32px;
    padding-bottom: 24px;
    border-bottom: 2px solid var(--border-color, #e5e7eb);
}
.gallery-title {
    color: var(--primary-color, #7c2d36);
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 12px;
}
.gallery-meta {
    display: flex;
    gap: 20px;
    font-size: 0.875rem;
    color: #6b7280;
    margin-bottom: 12px;
}
.gallery-desc {
    font-size: 1rem;
    color: #374151;
    line-height: 1.6;
}

.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 16px;
    margin-bottom: 40px;
}
.gallery-item {
    border: none;
    background: transparent;
    padding: 0;
    cursor: pointer;
}
.gallery-item img {
    width: 100%;
    height: 160px;
    object-fit: cover;
    border-radius: 10px;
    border: 1px solid #e5e7eb;
    transition: transform 0.2s, box-shadow 0.2s;
}
.gallery-item:hover img {
    transform: translateY(-2px);
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    color: #6b7280;
}

.gallery-footer {
    padding-top: 24px;
    border-top: 1px solid #e5e7eb;
    display: flex;
    gap: 12px;
}
.btn-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    background: transparent;
    border: 2px solid #e5e7eb;
    color: #4a4a4a;
    font-weight: 500;
    font-size: 0.9rem;
    border-radius: 8px;
    text-decoration: none;
}
.btn-back:hover { border-color: #7c2d36; color: #7c2d36; }
.btn-home {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    background: #7c2d36;
    color: white;
    font-weight: 500;
    font-size: 0.9rem;
    border-radius: 8px;
    text-decoration: none;
}
.btn-home:hover { background: #5e2329; }
</style>
