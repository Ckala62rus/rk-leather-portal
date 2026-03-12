<script setup>
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { computed, getCurrentInstance, nextTick, ref, watch } from 'vue';
import AdminLayout from '../../../components/Layout/AdminLayout.vue';
import { useVideoPlayer } from '../../../composables/useVideoPlayer';

const props = defineProps({
    playlist: { type: Object, required: true },
    categories: { type: Array, default: () => [] }
});

const form = useForm({
    name: props.playlist.name ?? '',
    slug: props.playlist.slug ?? '',
    description: props.playlist.description ?? '',
    category_id: props.playlist.category_id ?? '',
    sort_order: props.playlist.sort_order ?? 0,
    preview: null
});

const previewList = ref([]);
const playlistVideos = ref([...(props.playlist.videos || [])]);
const videoUploadList = ref([]);
const isUploading = ref(false);
const playModalVisible = ref(false);
const playingVideo = ref(null);
const playerRef = ref(null);

const playModalVideos = computed(() =>
    playingVideo.value?.video_url ? [playingVideo.value] : []
);

const { initPlayer, dispose } = useVideoPlayer(playerRef, playModalVideos, {
    autoplay: true
});

watch(() => props.playlist.videos, (v) => {
    playlistVideos.value = v ? [...v] : [];
}, { deep: true });

const swal = getCurrentInstance().appContext.config.globalProperties.$swal;

const onPreviewChange = (uploadFile, list) => {
    previewList.value = list;
    form.preview = uploadFile?.raw ?? list[0]?.raw ?? null;
};

const onPreviewRemove = () => {
    previewList.value = [];
    form.preview = null;
};

const submitPlaylist = () => {
    form.transform((data) => ({
        ...data,
        _method: 'put',
        preview: data.preview || undefined
    })).post(`/admin/rktube/playlists/${props.playlist.id}`, {
        forceFormData: true,
        onSuccess: () => {
            swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'Плейлист обновлён',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            });
        }
    });
};

const onVideoFilesChange = (uploadFile, list) => {
    videoUploadList.value = list;
};

const uploadVideos = () => {
    const files = videoUploadList.value.map((f) => f.raw).filter(Boolean);
    if (files.length === 0) {
        swal.fire({ toast: true, position: 'top-end', icon: 'warning', title: 'Выберите видео', timer: 2000 });
        return;
    }
    isUploading.value = true;
    const formData = new FormData();
    files.forEach((file) => formData.append('videos[]', file));
    router.post(`/admin/rktube/playlists/${props.playlist.id}/videos/upload`, formData, {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            videoUploadList.value = [];
            swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'Видео добавлены',
                timer: 2000,
                timerProgressBar: true
            });
        },
        onFinish: () => {
            isUploading.value = false;
        }
    });
};

const removeVideo = (video) => {
    swal({
        title: 'Удалить видео?',
        text: video.title,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Удалить',
        cancelButtonText: 'Отмена'
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(`/admin/rktube/playlists/${props.playlist.id}/videos/${video.id}`, {
                preserveScroll: true,
                onSuccess: () => {
                    playlistVideos.value = playlistVideos.value.filter((x) => x.id !== video.id);
                }
            });
        }
    });
};

const moveUp = (index) => {
    if (index <= 0) return;
    [playlistVideos.value[index], playlistVideos.value[index - 1]] =
        [playlistVideos.value[index - 1], playlistVideos.value[index]];
    saveOrder();
};

const moveDown = (index) => {
    if (index >= playlistVideos.value.length - 1) return;
    [playlistVideos.value[index], playlistVideos.value[index + 1]] =
        [playlistVideos.value[index + 1], playlistVideos.value[index]];
    saveOrder();
};

const saveOrder = () => {
    router.put(`/admin/rktube/playlists/${props.playlist.id}/videos/reorder`, {
        video_ids: playlistVideos.value.map((v) => v.id)
    }, { preserveScroll: true });
};

const openPlayModal = (video) => {
    playingVideo.value = video;
    playModalVisible.value = true;
    nextTick(() => initPlayer());
};

const closePlayModal = () => {
    playModalVisible.value = false;
    playingVideo.value = null;
    dispose();
};

const editVideoForm = ref(null);
const editVideoDialogVisible = ref(false);
const editVideoData = ref({ id: null, title: '', description: '', preview: null, previewList: [] });

const openEditVideo = (video) => {
    editVideoData.value = {
        id: video.id,
        title: video.title ?? '',
        description: video.description ?? '',
        preview: null,
        previewList: []
    };
    editVideoDialogVisible.value = true;
};

const submitEditVideo = () => {
    const d = editVideoData.value;
    const fd = new FormData();
    fd.append('_method', 'put');
    if (d.title) fd.append('title', d.title);
    if (d.description !== undefined) fd.append('description', d.description);
    if (d.preview) fd.append('preview', d.preview);
    router.post(`/admin/rktube/playlists/${props.playlist.id}/videos/${d.id}`, fd, {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            const v = playlistVideos.value.find((x) => x.id === d.id);
            if (v) {
                v.title = d.title;
                v.description = d.description;
                if (d.preview) {
                    v.preview_url = URL.createObjectURL(d.preview);
                }
            }
            editVideoDialogVisible.value = false;
        }
    });
};

const onEditPreviewChange = (file, list) => {
    editVideoData.value.previewList = list;
    editVideoData.value.preview = file?.raw ?? list[0]?.raw ?? null;
};

const placeholderImg = '/images/news-placeholder.svg';
</script>

<template>
    <Head :title="`Редактировать: ${playlist.name}`" />
    <AdminLayout>
        <template #title>Редактировать плейлист</template>

        <el-card class="admin-card">
            <template #header>
                <Link href="/admin/rktube/playlists" class="el-button el-button--default el-button--small">
                    ← Назад к списку
                </Link>
            </template>

            <el-form label-position="top" @submit.prevent="submitPlaylist">
                <el-row :gutter="20">
                    <el-col :xs="24" :md="12">
                        <el-form-item label="Название" required :error="form.errors.name">
                            <el-input v-model="form.name" placeholder="Название плейлиста" />
                        </el-form-item>
                        <el-form-item label="Slug" :error="form.errors.slug">
                            <el-input v-model="form.slug" placeholder="url-slug" />
                        </el-form-item>
                        <el-form-item label="Описание" :error="form.errors.description">
                            <el-input v-model="form.description" type="textarea" :rows="3" />
                        </el-form-item>
                        <el-form-item label="Категория" :error="form.errors.category_id">
                            <el-select v-model="form.category_id" placeholder="Выберите категорию" clearable style="width: 100%;">
                                <el-option label="Без категории" value="" />
                                <el-option v-for="c in categories" :key="c.id" :label="c.name" :value="c.id" />
                            </el-select>
                        </el-form-item>
                        <el-form-item label="Сортировка" :error="form.errors.sort_order">
                            <el-input-number v-model="form.sort_order" :min="0" />
                        </el-form-item>
                        <el-form-item label="Превью плейлиста" :error="form.errors.preview">
                            <div v-if="playlist.preview_url" class="mb-2">
                                <img :src="playlist.preview_url" alt="preview" style="max-width: 200px; border-radius: 8px;" />
                                <p class="text-muted mt-1">Загрузите новый файл, чтобы заменить.</p>
                            </div>
                            <el-upload
                                v-model:file-list="previewList"
                                class="preview-upload"
                                drag
                                :auto-upload="false"
                                :limit="1"
                                accept="image/*"
                                :on-change="onPreviewChange"
                                :on-remove="onPreviewRemove"
                            >
                                <div class="upload-content">
                                    <i class="bi bi-image upload-icon"></i>
                                    <p class="upload-text">Загрузить новое превью</p>
                                </div>
                            </el-upload>
                        </el-form-item>
                        <el-form-item>
                            <el-button type="primary" :loading="form.processing" @click="submitPlaylist">Сохранить плейлист</el-button>
                        </el-form-item>
                    </el-col>
                    <el-col :xs="24" :md="12">
                        <h3 class="section-title">Видео в плейлисте</h3>

                        <div class="add-video-block mb-3">
                            <el-upload
                                v-model:file-list="videoUploadList"
                                class="video-drop-zone"
                                drag
                                multiple
                                :auto-upload="false"
                                accept="video/mp4,video/webm,video/ogg"
                                :on-change="onVideoFilesChange"
                            >
                                <div class="upload-content">
                                    <i class="bi bi-cloud-arrow-up upload-icon"></i>
                                    <p class="upload-text">Перетащите видео сюда или нажмите для выбора</p>
                                    <p class="upload-hint">MP4, WebM, OGG. Можно несколько файлов.</p>
                                </div>
                            </el-upload>
                            <el-button
                                type="primary"
                                :loading="isUploading"
                                :disabled="videoUploadList.length === 0"
                                class="mt-2"
                                @click="uploadVideos"
                            >
                                Добавить видео
                            </el-button>
                        </div>

                        <ul class="video-list">
                            <li v-for="(video, idx) in playlistVideos" :key="video.id" class="video-list-item">
                                <div class="video-thumb">
                                    <img :src="video.preview_url || video.video_url || placeholderImg" :alt="video.title" />
                                </div>
                                <div class="video-info">
                                    <span class="video-title">{{ video.title }}</span>
                                </div>
                                <div class="video-actions">
                                    <el-button size="small" title="Редактировать" @click="openEditVideo(video)">
                                        <i class="bi bi-pencil"></i>
                                    </el-button>
                                    <el-button size="small" title="Предпросмотр" @click="openPlayModal(video)">
                                        <i class="bi bi-play-circle"></i>
                                    </el-button>
                                    <el-button size="small" :disabled="idx === 0" @click="moveUp(idx)">
                                        <i class="bi bi-arrow-up"></i>
                                    </el-button>
                                    <el-button size="small" :disabled="idx === playlistVideos.length - 1" @click="moveDown(idx)">
                                        <i class="bi bi-arrow-down"></i>
                                    </el-button>
                                    <el-button type="danger" size="small" @click="removeVideo(video)">
                                        <i class="bi bi-trash"></i>
                                    </el-button>
                                </div>
                            </li>
                        </ul>
                        <p v-if="playlistVideos.length === 0" class="text-muted">Видео пока нет. Загрузите через блок выше.</p>
                    </el-col>
                </el-row>
            </el-form>
        </el-card>

        <el-dialog
            v-model="playModalVisible"
            title="Предпросмотр видео"
            width="90%"
            max-width="800px"
            destroy-on-close
            @close="closePlayModal"
        >
            <div v-if="playingVideo" class="modal-player">
                <video
                    ref="playerRef"
                    class="video-js vjs-big-play-centered vjs-fluid"
                    playsinline
                    controls
                ></video>
            </div>
        </el-dialog>

        <el-dialog v-model="editVideoDialogVisible" title="Редактировать видео" width="480px" destroy-on-close>
            <el-form v-if="editVideoData.id" label-position="top">
                <el-form-item label="Название">
                    <el-input v-model="editVideoData.title" placeholder="Название видео" />
                </el-form-item>
                <el-form-item label="Описание">
                    <el-input v-model="editVideoData.description" type="textarea" :rows="2" placeholder="Описание" />
                </el-form-item>
                <el-form-item label="Превью">
                    <el-upload
                        :file-list="editVideoData.previewList"
                        drag
                        :auto-upload="false"
                        :limit="1"
                        accept="image/*"
                        :on-change="onEditPreviewChange"
                    >
                        <p class="upload-text-small">Загрузить превью</p>
                    </el-upload>
                </el-form-item>
            </el-form>
            <template #footer>
                <el-button @click="editVideoDialogVisible = false">Отмена</el-button>
                <el-button type="primary" @click="submitEditVideo">Сохранить</el-button>
            </template>
        </el-dialog>
    </AdminLayout>
</template>

<style scoped>
.admin-card { margin-bottom: 16px; }
.mb-2 { margin-bottom: 8px; }
.mb-3 { margin-bottom: 16px; }
.mt-1 { margin-top: 4px; }
.mt-2 { margin-top: 12px; }
.text-muted { color: #909399; font-size: 0.85rem; }
.preview-upload { width: 100%; }
.preview-upload :deep(.el-upload-dragger) { width: 100%; min-height: 100px; padding: 16px; }
.upload-content { text-align: center; }
.upload-icon { font-size: 32px; color: #7c2d36; display: block; margin-bottom: 4px; }
.upload-text { font-size: 0.85rem; color: #606266; margin: 0; }
.upload-text-small { font-size: 0.85rem; margin: 0; }
.section-title { margin: 0 0 16px; font-size: 1rem; }
.add-video-block {
    padding: 20px;
    border: 2px dashed #dcdfe6;
    border-radius: 12px;
    background: #fafafa;
}
.video-drop-zone { width: 100%; }
.video-drop-zone :deep(.el-upload-dragger) { width: 100%; min-height: 140px; padding: 24px; }
.video-drop-zone .upload-icon { font-size: 48px; }
.video-drop-zone .upload-text { font-size: 1rem; margin-bottom: 4px; }
.upload-hint { font-size: 0.8rem; color: #909399; margin: 0; }
.video-list { list-style: none; padding: 0; margin: 0; }
.video-list-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 12px;
    border: 1px solid #ebeef5;
    border-radius: 8px;
    margin-bottom: 8px;
}
.video-thumb {
    width: 80px;
    height: 45px;
    flex-shrink: 0;
    border-radius: 6px;
    overflow: hidden;
    background: #f5f7fa;
}
.video-thumb img { width: 100%; height: 100%; object-fit: cover; }
.video-info { flex: 1; min-width: 0; }
.video-title { font-size: 0.9rem; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; display: block; }
.video-actions { display: flex; gap: 4px; flex-wrap: wrap; }
.modal-player { background: #000; border-radius: 8px; overflow: hidden; }
.modal-player :deep(.video-js) { width: 100%; }
</style>
