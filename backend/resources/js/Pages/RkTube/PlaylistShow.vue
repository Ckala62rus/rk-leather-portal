<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { computed, onMounted, ref, watch } from 'vue';
import AppLayout from '../../components/Layout/AppLayout.vue';
import { useVideoPlayer } from '../../composables/useVideoPlayer';

const props = defineProps({
    playlist: { type: Object, required: true }
});

const playerRef = ref(null);
const searchInput = ref('');

const allVideos = computed(() => props.playlist?.videos?.filter((v) => v?.video_url) || []);
const videosList = computed(() => {
    const list = allVideos.value;
    const q = (searchInput.value || '').trim().toLowerCase();
    if (!q) return list;
    return list.filter(
        (v) =>
            (v.title || '').toLowerCase().includes(q) ||
            (v.description || '').toLowerCase().includes(q)
    );
});

const { currentVideo, playVideo, initPlayer } = useVideoPlayer(playerRef, videosList);

onMounted(() => initPlayer());
watch(() => props.playlist?.videos, () => initPlayer(), { deep: true });

const placeholderImg = '/images/news-placeholder.svg';
</script>

<template>
    <Head :title="playlist?.name || 'RkTube'" />
    <AppLayout>
        <div class="container">
            <div class="content-wrapper">
                <div class="content-inner">
                    <div class="playlist-page">
                        <div class="breadcrumbs mb-3">
                            <Link href="/" class="breadcrumb-link">Главная</Link>
                            <span class="breadcrumb-sep">/</span>
                            <Link href="/rktube" class="breadcrumb-link">RkTube</Link>
                            <span class="breadcrumb-sep">/</span>
                            <span class="breadcrumb-current">{{ playlist?.name }}</span>
                        </div>

                        <div class="page-header">
                            <h1 class="page-title">{{ playlist?.name }}</h1>
                            <p v-if="playlist?.description" class="page-desc">{{ playlist.description }}</p>
                            <div v-if="allVideos.length > 0" class="search-in-playlist mt-2">
                                <input
                                    v-model="searchInput"
                                    type="text"
                                    class="form-control"
                                    placeholder="Поиск по видео в плейлисте..."
                                    style="max-width: 300px;"
                                />
                            </div>
                        </div>

                        <div v-if="videosList.length > 0" class="player-with-playlist">
                            <div class="video-wrapper">
                                <video
                                    ref="playerRef"
                                    class="video-js vjs-big-play-centered vjs-fluid"
                                    playsinline
                                    width="640"
                                    height="360"
                                ></video>
                            </div>
                            <div class="playlist-section">
                                <h3 class="playlist-title"><i class="bi bi-list-ul"></i> Плейлист</h3>
                                <ul class="playlist">
                                    <li
                                        v-for="(video, idx) in videosList"
                                        :key="video.id"
                                        class="playlist-item"
                                        :class="{ active: currentVideo?.id === video.id }"
                                        @click="playVideo(video)"
                                    >
                                        <div class="playlist-item-thumb">
                                            <img :src="video.preview_url || video.video_url || placeholderImg" :alt="video.title" />
                                        </div>
                                        <div class="playlist-item-info">
                                            <span class="playlist-num">{{ idx + 1 }}</span>
                                            <span class="playlist-name">{{ video.title }}</span>
                                            <p v-if="video.description" class="playlist-desc">{{ video.description }}</p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div v-else class="empty-state">
                            <p>В этом плейлисте пока нет видео</p>
                        </div>

                        <div class="back-link mt-4">
                            <Link href="/rktube" class="btn-back">
                                <i class="bi bi-arrow-left"></i>
                                К списку плейлистов
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
.playlist-page { max-width: 1000px; margin: 0 auto; }
.breadcrumbs { font-size: 0.85rem; color: #6b7280; }
.breadcrumb-link { color: #7c2d36; text-decoration: none; }
.breadcrumb-link:hover { text-decoration: underline; }
.breadcrumb-sep { margin: 0 8px; }
.breadcrumb-current { color: #333; }
.mb-3 { margin-bottom: 16px; }
.mt-4 { margin-top: 24px; }
.page-header { margin-bottom: 24px; }
.page-title { color: #7c2d36; font-size: 2rem; font-weight: 700; margin-bottom: 8px; }
.page-desc { color: #6b7280; font-size: 1rem; margin: 0; }
.mt-2 { margin-top: 12px; }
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
    min-height: 360px;
}
.video-wrapper :deep(.video-js) {
    width: 100%;
    height: 0;
    padding-top: 56.25%;
    position: relative;
}
.video-wrapper :deep(.vjs-tech) {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
}
.video-wrapper :deep(.vjs-tech video) {
    width: 100%;
    height: 100%;
    object-fit: contain;
}
.playlist-section { background: #fafafa; border-radius: 12px; padding: 16px; max-height: 500px; overflow-y: auto; }
.playlist-title {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 12px;
    color: #333;
    display: flex;
    align-items: center;
    gap: 8px;
}
.playlist { list-style: none; padding: 0; margin: 0; }
.playlist-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 12px;
    cursor: pointer;
    border-radius: 8px;
    transition: background 0.15s;
    margin-bottom: 8px;
}
.playlist-item:last-child { margin-bottom: 0; }
.playlist-item:hover { background: rgba(0, 0, 0, 0.04); }
.playlist-item.active { background: rgba(124, 45, 54, 0.1); }
.playlist-item-thumb {
    width: 120px;
    height: 68px;
    flex-shrink: 0;
    border-radius: 6px;
    overflow: hidden;
    background: #000;
}
.playlist-item-thumb img { width: 100%; height: 100%; object-fit: cover; }
.playlist-item-info { flex: 1; min-width: 0; }
.playlist-num {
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
.playlist-desc {
    font-size: 0.8rem;
    color: #6b7280;
    margin: 4px 0 0;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.empty-state { text-align: center; padding: 60px 20px; color: #6b7280; }
.btn-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    background: transparent;
    border: 2px solid #e5e7eb;
    color: #4a4a4a;
    font-weight: 500;
    border-radius: 8px;
    text-decoration: none;
    transition: all 0.15s;
}
.btn-back:hover { border-color: #7c2d36; color: #7c2d36; }
</style>
