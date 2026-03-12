<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import AdminLayout from '../../../components/Layout/AdminLayout.vue';

const props = defineProps({
    categories: { type: Array, default: () => [] }
});

const form = useForm({
    name: '',
    slug: '',
    description: '',
    category_id: '',
    sort_order: 0,
    preview: null
});

const previewList = ref([]);

const onPreviewChange = (uploadFile, list) => {
    previewList.value = list;
    form.preview = uploadFile?.raw ?? list[0]?.raw ?? null;
};

const onPreviewRemove = () => {
    previewList.value = [];
    form.preview = null;
};

const submit = () => {
    form.post('/admin/rktube/playlists', {
        forceFormData: true,
        onSuccess: () => {
            form.reset();
            form.preview = null;
            previewList.value = [];
        }
    });
};
</script>

<template>
    <Head title="Добавить плейлист" />
    <AdminLayout>
        <template #title>Добавить плейлист</template>

        <el-card class="admin-card">
            <template #header>
                <Link href="/admin/rktube/playlists" class="el-button el-button--default el-button--small">
                    ← Назад к списку
                </Link>
            </template>

            <el-form label-position="top" @submit.prevent="submit">
                <el-form-item label="Название" required :error="form.errors.name">
                    <el-input v-model="form.name" placeholder="Название плейлиста" />
                </el-form-item>
                <el-form-item label="Slug" :error="form.errors.slug">
                    <el-input v-model="form.slug" placeholder="url-slug (опционально)" />
                </el-form-item>
                <el-form-item label="Описание" :error="form.errors.description">
                    <el-input v-model="form.description" type="textarea" :rows="3" placeholder="Описание плейлиста" />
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
                            <p class="upload-text">Перетащите изображение или нажмите для выбора</p>
                        </div>
                    </el-upload>
                </el-form-item>
                <el-form-item>
                    <el-button type="primary" :loading="form.processing" @click="submit">Создать плейлист</el-button>
                    <Link href="/admin/rktube/playlists" class="el-button ml-2">Отмена</Link>
                </el-form-item>
            </el-form>
        </el-card>
    </AdminLayout>
</template>

<style scoped>
.admin-card { margin-bottom: 16px; }
.ml-2 { margin-left: 8px; }
.preview-upload { width: 100%; }
.preview-upload :deep(.el-upload-dragger) { width: 100%; min-height: 120px; padding: 20px; }
.upload-content { text-align: center; }
.upload-icon { font-size: 40px; color: #7c2d36; display: block; margin-bottom: 8px; }
.upload-text { font-size: 0.9rem; color: #606266; margin: 0; }
</style>
