<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import AdminLayout from '../../../components/Layout/AdminLayout.vue';

const props = defineProps({
    video: { type: Object, required: true },
    categories: { type: Array, default: () => [] }
});

const form = useForm({
    title: props.video.title ?? '',
    description: props.video.description ?? '',
    category_id: props.video.category_id ?? '',
    sort_order: props.video.sort_order ?? 0,
    video: null,
    preview: null
});

const submit = () => {
    form.transform((data) => ({
        ...data,
        _method: 'put',
        video: data.video || undefined,
        preview: data.preview || undefined
    })).post(`/admin/rktube/videos/${props.video.id}`, {
        forceFormData: true,
        onSuccess: () => {}
    });
};

const fileList = ref([]);

const onFileChange = (uploadFile, list) => {
    fileList.value = list;
    form.video = uploadFile?.raw ?? list[0]?.raw ?? null;
};

const onFileRemove = () => {
    fileList.value = [];
    form.video = null;
};

const previewList = ref([]);
const onPreviewChange = (uploadFile, list) => {
    previewList.value = list;
    form.preview = uploadFile?.raw ?? list[0]?.raw ?? null;
};
const onPreviewRemove = () => {
    previewList.value = [];
    form.preview = null;
};
</script>

<template>
    <Head :title="`Редактировать: ${video.title}`" />
    <AdminLayout>
        <template #title>Редактировать видео</template>

        <el-card class="admin-card">
            <template #header>
                <Link href="/admin/rktube/videos" class="el-button el-button--default el-button--small">
                    ← Назад к списку
                </Link>
            </template>

            <el-form label-position="top" @submit.prevent="submit">
                <el-form-item label="Заголовок" required :error="form.errors.title">
                    <el-input v-model="form.title" placeholder="Название видео" />
                </el-form-item>
                <el-form-item label="Описание" :error="form.errors.description">
                    <el-input v-model="form.description" type="textarea" :rows="3" placeholder="Краткое описание" />
                </el-form-item>
                <el-form-item label="Категория" :error="form.errors.category_id">
                    <el-select v-model="form.category_id" placeholder="Выберите категорию" clearable style="width: 100%;">
                        <el-option label="Без категории" value="" />
                        <el-option v-for="c in categories" :key="c.id" :label="c.name" :value="c.id" />
                    </el-select>
                </el-form-item>
                <el-form-item label="Порядок сортировки" :error="form.errors.sort_order">
                    <el-input-number v-model="form.sort_order" :min="0" />
                </el-form-item>
                <el-form-item label="Превью" :error="form.errors.preview">
                    <div v-if="video.preview_url" class="mb-2">
                        <img :src="video.preview_url" alt="preview" style="max-width: 200px; border-radius: 8px;" />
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
                        <div class="upload-content-small">
                            <i class="bi bi-image upload-icon-small"></i>
                            <p class="upload-text-small">Превью для плейлиста</p>
                        </div>
                    </el-upload>
                </el-form-item>
                <el-form-item label="Видеофайл" :error="form.errors.video">
                    <div v-if="video.video_url" class="mb-3 current-video">
                        <p class="text-muted mb-2">Текущее видео. Загрузите новый файл, чтобы заменить.</p>
                        <video :src="video.video_url" preload="metadata" muted style="max-width: 400px; max-height: 200px; border-radius: 8px; object-fit: contain;" />
                    </div>
                    <el-upload
                        v-model:file-list="fileList"
                        class="video-upload"
                        drag
                        :auto-upload="false"
                        :limit="1"
                        accept="video/mp4,video/webm,video/ogg"
                        :on-change="onFileChange"
                        :on-remove="onFileRemove"
                    >
                        <div class="upload-content">
                            <i class="bi bi-cloud-arrow-up upload-icon"></i>
                            <p class="upload-text">Перетащите видео сюда или нажмите для выбора</p>
                            <p class="upload-hint">MP4, WebM, OGG до 500 МБ</p>
                        </div>
                    </el-upload>
                </el-form-item>
                <el-form-item>
                    <el-button type="primary" :loading="form.processing" @click="submit">Обновить</el-button>
                    <Link href="/admin/rktube/videos" class="el-button ml-2">Отмена</Link>
                </el-form-item>
            </el-form>
        </el-card>
    </AdminLayout>
</template>

<style scoped>
.admin-card { margin-bottom: 16px; }
.mb-2 { margin-bottom: 8px; }
.mb-3 { margin-bottom: 16px; }
.mt-1 { margin-top: 4px; }
.ml-2 { margin-left: 8px; }
.text-muted { color: #909399; font-size: 0.85rem; }
.current-video video { display: block; }
.video-upload { width: 100%; }
.video-upload :deep(.el-upload-dragger) {
    width: 100%; min-height: 160px; padding: 24px;
}
.upload-content { text-align: center; }
.upload-icon { font-size: 48px; color: #7c2d36; margin-bottom: 12px; display: block; }
.upload-text { font-size: 0.95rem; color: #606266; margin: 0 0 8px; }
.upload-hint { font-size: 0.8rem; color: #909399; margin: 0; }
.preview-upload { width: 100%; }
.preview-upload :deep(.el-upload-dragger) { width: 100%; min-height: 100px; padding: 16px; }
.upload-content-small { text-align: center; }
.upload-icon-small { font-size: 32px; color: #7c2d36; display: block; margin-bottom: 4px; }
.upload-text-small { font-size: 0.85rem; color: #606266; margin: 0; }
</style>
