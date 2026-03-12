<script setup>
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { getCurrentInstance, ref, watch } from 'vue';
import AdminLayout from '../../../components/Layout/AdminLayout.vue';

const props = defineProps({
    album: { type: Object, required: true }
});

const form = useForm({
    name: props.album.name ?? '',
    slug: props.album.slug ?? '',
    description: props.album.description ?? '',
    date: props.album.date ?? '',
    sort_order: props.album.sort_order ?? 0,
    preview: null,
    remove_preview: false
});

const previewList = ref(props.album.preview_url ? [{ name: 'preview', url: props.album.preview_url }] : []);
const albumPhotos = ref([...(props.album.photos || [])]);
const photoUploadList = ref([]);
const isUploading = ref(false);
const previewDialogVisible = ref(false);
const previewDialogImage = ref('');

watch(() => props.album.photos, (p) => {
    albumPhotos.value = p ? [...p] : [];
}, { deep: true });

const swal = getCurrentInstance().appContext.config.globalProperties.$swal;

const onPreviewChange = (uploadFile, list) => {
    previewList.value = list;
    form.preview = uploadFile?.raw ?? list[0]?.raw ?? null;
    form.remove_preview = false;
};

const onPreviewRemove = () => {
    previewList.value = [];
    form.preview = null;
    form.remove_preview = true;
};

const submitAlbum = () => {
    form.transform((data) => ({
        ...data,
        _method: 'put',
        preview: data.preview || undefined,
        remove_preview: data.remove_preview ? 1 : 0
    })).post(`/admin/gallery/${props.album.id}`, {
        forceFormData: true,
        onSuccess: () => {
            swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'Альбом обновлён',
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true
            });
        }
    });
};

const photoFileList = ref([]);

const buildPhotoFileList = () => {
    const existing = albumPhotos.value.map((p, i) => ({
        uid: `existing-${p.id}`,
        id: p.id,
        name: p.name || `Фото ${i + 1}`,
        url: p.thumb_url || p.url,
        _url: p.url,
        _isExisting: true
    }));
    const pending = photoUploadList.value.map((f, i) => ({
        uid: `new-${i}-${f.name}`,
        name: f.name,
        url: f.url || (f.raw ? URL.createObjectURL(f.raw) : ''),
        raw: f.raw,
        _isExisting: false
    }));
    photoFileList.value = [...existing, ...pending];
};

watch([albumPhotos, photoUploadList], buildPhotoFileList, { immediate: true, deep: true });

const handlePhotosChange = (uploadFile, fileList) => {
    const newFiles = fileList.filter((f) => f.raw).map((f) => ({
        name: f.name,
        url: f.url || (f.raw ? URL.createObjectURL(f.raw) : ''),
        raw: f.raw
    }));
    if (newFiles.length > 0) {
        photoUploadList.value = newFiles;
    }
};

const handlePhotosRemove = (file) => {
    if (file._isExisting && file.id) {
        swal({
            title: 'Удалить фото?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Удалить',
            cancelButtonText: 'Отмена'
        }).then((result) => {
            if (result.isConfirmed) {
                router.delete(`/admin/gallery/${props.album.id}/photos/${file.id}`, {
                    preserveScroll: true,
                    onSuccess: () => {
                        albumPhotos.value = albumPhotos.value.filter((x) => x.id !== file.id);
                        buildPhotoFileList();
                    }
                });
            } else {
                buildPhotoFileList();
            }
        });
    } else {
        const uid = file.uid || '';
        photoUploadList.value = photoUploadList.value.filter((f, i) => `new-${i}-${f.name}` !== uid);
        buildPhotoFileList();
    }
};

const openPhotoPreview = (file) => {
    previewDialogImage.value = file._url || file.url || (file.raw ? URL.createObjectURL(file.raw) : '');
    previewDialogVisible.value = true;
};

const uploadPhotos = () => {
    const files = photoUploadList.value.map((f) => f.raw).filter(Boolean);
    if (files.length === 0) {
        swal.fire({ toast: true, position: 'top-end', icon: 'warning', title: 'Выберите фото', timer: 2000 });
        return;
    }
    isUploading.value = true;
    const formData = new FormData();
    files.forEach((file) => formData.append('photos[]', file));
    router.post(`/admin/gallery/${props.album.id}/photos/upload`, formData, {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            photoUploadList.value = [];
            swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'Фото добавлены',
                timer: 2000,
                timerProgressBar: true
            });
        },
        onFinish: () => {
            isUploading.value = false;
        }
    });
};

const movePhotoUp = (idx) => {
    if (idx <= 0) return;
    const list = [...albumPhotos.value];
    [list[idx - 1], list[idx]] = [list[idx], list[idx - 1]];
    albumPhotos.value = list;
    saveOrder();
};

const movePhotoDown = (idx) => {
    if (idx >= albumPhotos.value.length - 1) return;
    const list = [...albumPhotos.value];
    [list[idx], list[idx + 1]] = [list[idx + 1], list[idx]];
    albumPhotos.value = list;
    saveOrder();
};

const saveOrder = () => {
    const order = albumPhotos.value.map((p) => p.id);
    router.put(`/admin/gallery/${props.album.id}/photos/reorder`, { order }, {
        preserveScroll: true
    });
};
</script>

<template>
    <Head :title="`Редактировать: ${album.name}`" />
    <AdminLayout>
        <template #title>Редактировать альбом</template>

        <el-card class="admin-card">
            <template #header>
                <Link href="/admin/gallery" class="el-button el-button--default el-button--small">
                    ← Назад к списку
                </Link>
            </template>

            <el-form label-position="top" @submit.prevent="submitAlbum">
                <el-row :gutter="16">
                    <el-col :xs="24" :md="12">
                        <el-form-item label="Название" required :error="form.errors.name">
                            <el-input v-model="form.name" placeholder="Название альбома" />
                        </el-form-item>
                    </el-col>
                    <el-col :xs="24" :md="12">
                        <el-form-item label="Slug" :error="form.errors.slug">
                            <el-input v-model="form.slug" placeholder="url-slug" />
                        </el-form-item>
                    </el-col>
                    <el-col :xs="24">
                        <el-form-item label="Описание" :error="form.errors.description">
                            <el-input v-model="form.description" type="textarea" :rows="2" />
                        </el-form-item>
                    </el-col>
                    <el-col :xs="24" :md="8">
                        <el-form-item label="Дата" :error="form.errors.date">
                            <el-date-picker
                                v-model="form.date"
                                type="date"
                                placeholder="Дата"
                                format="YYYY-MM-DD"
                                value-format="YYYY-MM-DD"
                                style="width: 100%;"
                            />
                        </el-form-item>
                    </el-col>
                    <el-col :xs="24" :md="8">
                        <el-form-item label="Сортировка" :error="form.errors.sort_order">
                            <el-input-number v-model="form.sort_order" :min="0" />
                        </el-form-item>
                    </el-col>
                    <el-col :xs="24" :md="8">
                        <el-form-item label="Превью" :error="form.errors.preview">
                            <el-upload
                                v-model:file-list="previewList"
                                class="preview-upload"
                                :class="{ 'is-hidden': previewList.length }"
                                list-type="picture-card"
                                :limit="1"
                                :auto-upload="false"
                                accept="image/jpeg,image/png,image/gif"
                                :on-change="onPreviewChange"
                                :on-remove="onPreviewRemove"
                                :on-preview="(f) => { previewDialogImage.value = f.url || f._url; previewDialogVisible.value = true }"
                            >
                                <i class="bi bi-plus-lg"></i>
                            </el-upload>
                            <p v-if="previewList.length" class="form-hint mt-1">Нажмите крестик на превью, чтобы удалить.</p>
                        </el-form-item>
                    </el-col>
                </el-row>
                <el-button type="primary" :loading="form.processing" @click="submitAlbum">Сохранить</el-button>
            </el-form>
        </el-card>

        <el-card class="admin-card">
            <template #header>Фото в альбоме</template>

            <el-form-item label="Фотографии">
                <div class="form-hint mb-2">
                    Добавьте фото. Нажмите на карточку для просмотра, крестик — для удаления.
                </div>
                <el-upload
                    :file-list="photoFileList"
                    list-type="picture-card"
                    :auto-upload="false"
                    multiple
                    accept="image/jpeg,image/png,image/gif"
                    :on-change="handlePhotosChange"
                    :on-remove="handlePhotosRemove"
                    :on-preview="openPhotoPreview"
                >
                    <i class="bi bi-plus-lg"></i>
                </el-upload>
                <el-button
                    v-if="photoUploadList.length"
                    type="primary"
                    :loading="isUploading"
                    class="mt-2"
                    @click="uploadPhotos"
                >
                    Загрузить {{ photoUploadList.length }} фото
                </el-button>
            </el-form-item>

            <div v-if="albumPhotos.length > 1" class="reorder-section">
                <div class="form-hint mb-2">Порядок фото (стрелки для сортировки)</div>
                <div class="photo-reorder-list">
                    <div v-for="(photo, idx) in albumPhotos" :key="photo.id" class="photo-reorder-item">
                        <img :src="photo.thumb_url || photo.url" :alt="photo.name" />
                        <span>{{ photo.name || `Фото ${idx + 1}` }}</span>
                        <div class="reorder-actions">
                            <el-button size="small" :disabled="idx === 0" @click="movePhotoUp(idx)">
                                <i class="bi bi-arrow-up"></i>
                            </el-button>
                            <el-button size="small" :disabled="idx === albumPhotos.length - 1" @click="movePhotoDown(idx)">
                                <i class="bi bi-arrow-down"></i>
                            </el-button>
                        </div>
                    </div>
                </div>
            </div>

            <el-dialog v-model="previewDialogVisible" width="80%" top="5vh">
                <img :src="previewDialogImage" alt="Просмотр" class="preview-image" />
            </el-dialog>
        </el-card>
    </AdminLayout>
</template>

<style scoped>
.admin-card { margin-bottom: 16px; }
.mb-3 { margin-bottom: 1rem; }
.mt-1 { margin-top: 4px; }
.mt-2 { margin-top: 8px; }
.preview-upload, .photo-drop { width: 100%; }
.preview-upload.is-hidden :deep(.el-upload--picture-card) {
    display: none;
}
.preview-upload :deep(.el-upload-dragger),
.photo-drop :deep(.el-upload-dragger) {
    width: 100%;
    min-height: 120px;
    padding: 20px;
}
.upload-content { text-align: center; }
.upload-icon { font-size: 40px; color: #7c2d36; display: block; margin-bottom: 8px; }
.upload-text { font-size: 0.9rem; color: #606266; margin: 0; }

.form-hint { font-size: 0.8rem; color: #909399; }
.mb-2 { margin-bottom: 8px; }

:deep(.el-upload--picture-card) {
    border: 1px dashed #e5e7eb;
    border-radius: 12px;
    background: #f9fafb;
}
:deep(.el-upload--picture-card:hover) {
    border-color: #7c2d36;
}
:deep(.el-upload-list--picture-card .el-upload-list__item) {
    border-radius: 12px;
}

.photo-reorder-list {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
}
.photo-reorder-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 12px;
    border: 1px solid #ebeef5;
    border-radius: 8px;
    font-size: 0.85rem;
}
.photo-reorder-item img {
    width: 48px;
    height: 48px;
    object-fit: cover;
    border-radius: 6px;
}
.reorder-actions { display: flex; gap: 4px; }

.preview-image {
    width: 100%;
    display: block;
    max-height: 80vh;
    object-fit: contain;
}

.reorder-section {
    margin-top: 24px;
    padding-top: 24px;
    border-top: 1px solid #ebeef5;
}
</style>
