<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { computed, onMounted, ref, watch } from 'vue';
import AppLayout from '../../components/Layout/AppLayout.vue';
import ImageLightbox from '../../components/ImageLightbox.vue';

const props = defineProps({
    news: Object,
    isNew: Boolean,
});

const videos = computed(() => props.news?.videos || []);
const images = computed(() => props.news?.images || []);
const attachments = computed(() => props.news?.attachments || []);
const playerRef = ref(null);
const currentVideo = ref(null);
const lightboxOpen = ref(false);
const lightboxIndex = ref(0);

const getVideoUrl = (v) => v?.video_url || v?.url;

const playVideo = (video) => {
    if (!video) return;
    const url = getVideoUrl(video);
    if (!url) return;
    currentVideo.value = video;
    const el = playerRef.value;
    if (el) {
        el.src = url;
        el.load();
        el.play().catch(() => {});
    }
};

const loadFirstVideo = () => {
    const list = videos.value;
    if (!list?.length) return;
    if (!currentVideo.value || !list.find((v) => v.id === currentVideo.value?.id)) {
        currentVideo.value = list[0];
    }
    const url = getVideoUrl(currentVideo.value);
    if (url && playerRef.value) {
        playerRef.value.src = url;
        playerRef.value.load();
    }
};

watch(videos, loadFirstVideo, { immediate: true, deep: true });
onMounted(loadFirstVideo);

const formatDate = (date) => new Date(date).toLocaleDateString('ru-RU', {
    day: 'numeric',
    month: 'long',
    year: 'numeric'
});

const formatTime = (date) => new Date(date).toLocaleTimeString('ru-RU', {
    hour: '2-digit',
    minute: '2-digit'
});

const openLightbox = (index) => {
    lightboxIndex.value = index;
    lightboxOpen.value = true;
};

const placeholderImg = '/images/news-placeholder.svg';
</script>

<template>
    <Head :title="news.title" />
    <AppLayout>
        <div class="container">
            <div class="content-wrapper">
                <div class="content-inner">
                    <div class="news-detail">
                        <div class="news-breadcrumbs">
                            <Link href="/" class="breadcrumb-link">Главная</Link>
                            <span class="breadcrumb-separator">/</span>
                            <Link href="/news" class="breadcrumb-link">Новости</Link>
                            <span class="breadcrumb-separator">/</span>
                            <span class="breadcrumb-current">{{ news.title }}</span>
                        </div>
                        <div class="news-header">
                            <div class="news-badges">
                                <span v-if="isNew" class="news-badge">NEW</span>
                                <span v-if="news.category" class="news-badge category">
                                    {{ news.category.name }}
                                </span>
                            </div>
                            <h1 class="news-title">{{ news.title }}</h1>
                            <div class="news-meta">
                                <span><i class="bi bi-calendar3 me-1"></i>{{ formatDate(news.published_at || news.created_at) }}</span>
                                <span><i class="bi bi-clock me-1"></i>{{ formatTime(news.published_at || news.created_at) }}</span>
                                <span v-if="news.views_count"><i class="bi bi-eye me-1"></i>{{ news.views_count }} просмотров</span>
                                <span v-if="news.author"><i class="bi bi-person me-1"></i>{{ news.author.name }}</span>
                            </div>
                        </div>
                        
                        <div class="news-content" v-html="news.content"></div>

                        <div v-if="videos.length" class="news-videos">
                            <div class="news-videos-title">Видео</div>
                            <div class="player-with-playlist">
                                <div class="video-wrapper">
                                    <video
                                        ref="playerRef"
                                        class="news-video-player"
                                        controls
                                        playsinline
                                        preload="metadata"
                                        @ended="() => {}"
                                    ></video>
                                </div>
                                <div class="playlist-section">
                                    <h3 class="playlist-title"><i class="bi bi-list-ul"></i> Плейлист</h3>
                                    <ul class="playlist">
                                        <li
                                            v-for="(video, idx) in videos"
                                            :key="video.id"
                                            class="playlist-item"
                                            :class="{ active: currentVideo?.id === video.id }"
                                            @click="playVideo(video)"
                                        >
                                            <div class="playlist-item-thumb">
                                                <video
                                                    v-if="getVideoUrl(video)"
                                                    :src="getVideoUrl(video)"
                                                    preload="metadata"
                                                    muted
                                                    playsinline
                                                />
                                                <img v-else :src="placeholderImg" :alt="video.name || video.title" />
                                            </div>
                                            <div class="playlist-item-info">
                                                <span class="playlist-num">{{ idx + 1 }}</span>
                                                <span class="playlist-name">{{ video.name || video.title || `Видео ${idx + 1}` }}</span>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div v-if="images.length" class="news-gallery">
                            <div class="news-gallery-title">Фотогалерея</div>
                            <div class="news-gallery-grid">
                                <button
                                    v-for="(image, index) in images"
                                    :key="image.id || image.url"
                                    type="button"
                                    class="gallery-item"
                                    @click="openLightbox(index)"
                                >
                                    <img :src="image.url" :alt="image.name" />
                                </button>
                            </div>
                        </div>

                        <div v-if="news.attachments && news.attachments.length" class="attachments">
                            <div class="attachments-title">Вложения</div>
                            <div class="attachment-list">
                                <div v-for="file in news.attachments" :key="file.id" class="attachment-item">
                                    <video
                                        v-if="file.mime_type && file.mime_type.startsWith('video/')"
                                        class="attachment-video"
                                        controls
                                        :src="file.url"
                                    ></video>
                                    <a v-else :href="file.url" target="_blank" class="attachment-link">
                                        <i class="bi bi-file-earmark-text"></i>
                                        {{ file.name }}
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <ImageLightbox
                            v-model="lightboxOpen"
                            :images="images"
                            :initial-index="lightboxIndex"
                        />

                        <div class="news-footer">
                            <Link href="/news" class="btn-back">
                                <i class="bi bi-arrow-left"></i>
                                Вернуться к списку новостей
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
.news-detail {
    max-width: 900px;
    margin: 0 auto;
}

.news-breadcrumbs {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.8rem;
    color: var(--text-muted);
    margin-bottom: 16px;
}

.breadcrumb-link {
    color: var(--text-medium);
    text-decoration: none;
}

.breadcrumb-link:hover {
    color: var(--primary-color);
}

.breadcrumb-separator {
    color: var(--text-muted);
}

.breadcrumb-current {
    color: var(--text-dark);
    font-weight: 500;
}

.news-header {
    margin-bottom: 32px;
    padding-bottom: 24px;
    border-bottom: 2px solid var(--border-color);
}

.news-badges {
    display: flex;
    gap: 8px;
    margin-bottom: 16px;
}

.news-badge {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
    font-size: 0.65rem;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 4px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.news-badge.category {
    background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
}

.news-title {
    color: var(--primary-color);
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 16px;
    line-height: 1.3;
}

.news-meta {
    display: flex;
    align-items: center;
    gap: 20px;
    font-size: 0.875rem;
    color: var(--text-muted);
}

.news-content {
    font-size: 1rem;
    line-height: 1.8;
    color: var(--text-dark);
    margin-bottom: 40px;
    overflow-wrap: break-word;
}

.news-content :deep(img) {
    max-width: 100%;
    height: auto;
    display: block;
    border-radius: 8px;
}

.news-content :deep(video),
.news-content :deep(iframe) {
    max-width: 100%;
}

.news-videos {
    margin-bottom: 32px;
}
.news-videos-title {
    font-weight: 600;
    margin-bottom: 12px;
}
.player-with-playlist {
    display: grid;
    grid-template-columns: 1fr 360px;
    gap: 24px;
    align-items: start;
}
@media (max-width: 992px) {
    .player-with-playlist { grid-template-columns: 1fr; }
}
.video-wrapper {
    background: #000;
    border-radius: 12px;
    overflow: hidden;
    position: relative;
    width: 100%;
    aspect-ratio: 16/9;
    min-height: 280px;
}
.news-video-player {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: contain;
}
.playlist-section {
    background: #fafafa;
    border-radius: 12px;
    padding: 16px;
    max-height: 500px;
    overflow-y: auto;
}
.playlist-title {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 12px;
    color: #333;
    display: flex;
    align-items: center;
    gap: 8px;
}
.news-videos .playlist {
    list-style: none;
    padding: 0;
    margin: 0;
}
.news-videos .playlist-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 12px;
    cursor: pointer;
    border-radius: 8px;
    transition: background 0.15s;
    margin-bottom: 8px;
}
.news-videos .playlist-item:last-child { margin-bottom: 0; }
.news-videos .playlist-item:hover { background: rgba(0, 0, 0, 0.04); }
.news-videos .playlist-item.active { background: rgba(124, 45, 54, 0.1); }
.playlist-item-thumb {
    width: 120px;
    height: 68px;
    flex-shrink: 0;
    border-radius: 6px;
    overflow: hidden;
    background: #000;
}
.playlist-item-thumb img,
.playlist-item-thumb video {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.playlist-item-info { flex: 1; min-width: 0; }
.news-videos .playlist-num {
    display: inline-block;
    width: 22px;
    height: 22px;
    line-height: 22px;
    text-align: center;
    background: rgba(124, 45, 54, 0.2);
    color: #7c2d36;
    border-radius: 4px;
    font-size: 0.75rem;
    font-weight: 600;
    margin-right: 8px;
}
.playlist-name { font-size: 0.95rem; font-weight: 500; }

.news-gallery {
    margin-bottom: 32px;
}

.news-gallery-title {
    font-weight: 600;
    margin-bottom: 12px;
}

.news-gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
    gap: 12px;
}

.gallery-item {
    border: none;
    background: transparent;
    padding: 0;
    cursor: pointer;
}

.gallery-item img {
    width: 100%;
    height: 140px;
    object-fit: cover;
    border-radius: 10px;
    border: 1px solid var(--border-color);
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
}

.gallery-item:hover img {
    transform: translateY(-2px);
    border-color: rgba(124, 45, 54, 0.35);
    box-shadow: 0 10px 18px rgba(0, 0, 0, 0.08);
}

.lightbox {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.7);
    z-index: 2000;
    display: flex;
    align-items: center;
    justify-content: center;
}

.lightbox-content {
    max-width: 90vw;
    max-height: 80vh;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.lightbox-content img {
    max-width: 90vw;
    max-height: 80vh;
    object-fit: contain;
    transition: transform 0.2s ease;
}

.lightbox-close {
    position: absolute;
    top: 16px;
    right: 16px;
    border: none;
    background: rgba(255, 255, 255, 0.1);
    color: #fff;
    width: 40px;
    height: 40px;
    border-radius: 999px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
}

.lightbox-nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    border: none;
    background: rgba(255, 255, 255, 0.15);
    color: #fff;
    width: 44px;
    height: 44px;
    border-radius: 999px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
}

.lightbox-nav.prev {
    left: 20px;
}

.lightbox-nav.next {
    right: 20px;
}

.lightbox-toolbar {
    position: absolute;
    bottom: 16px;
    left: 50%;
    transform: translateX(-50%);
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: rgba(0, 0, 0, 0.35);
    padding: 8px 12px;
    border-radius: 999px;
    color: #fff;
    font-size: 0.85rem;
}

.lightbox-toolbar button {
    border: none;
    background: transparent;
    color: #fff;
    cursor: pointer;
}

.attachments {
    margin-bottom: 32px;
}

.attachments-title {
    font-weight: 600;
    margin-bottom: 12px;
}

.attachment-list {
    display: grid;
    gap: 12px;
}

.attachment-item {
    padding: 12px;
    border-radius: 10px;
    border: 1px solid var(--border-color);
    background: #fafafa;
}

.attachment-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: var(--primary-color);
    text-decoration: none;
}

.attachment-video {
    width: 100%;
    max-width: 720px;
    border-radius: 10px;
}

.news-footer {
    padding-top: 24px;
    border-top: 1px solid var(--border-color);
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}

.btn-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    background: transparent;
    border: 2px solid var(--border-color);
    color: var(--text-medium);
    font-weight: 500;
    font-size: 0.9rem;
    border-radius: 8px;
    text-decoration: none;
    transition: all 0.15s ease;
}

.btn-back:hover {
    border-color: var(--primary-color);
    color: var(--primary-color);
}

.btn-home {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    background: var(--primary-color);
    color: white;
    font-weight: 500;
    font-size: 0.9rem;
    border-radius: 8px;
    text-decoration: none;
    transition: all 0.15s ease;
}

.btn-home:hover {
    background: var(--primary-dark);
}
</style>
