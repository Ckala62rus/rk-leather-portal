<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { computed, getCurrentInstance, ref } from 'vue';
import AdminLayout from '../../components/Layout/AdminLayout.vue';
import toastr from 'toastr';

const props = defineProps({
    stats: {
        type: Object,
        default: () => ({})
    },
    latestNews: {
        type: Array,
        default: () => []
    },
    background: {
        type: String,
        default: null
    }
});

const formatDate = (date) => {
    if (!date) return '—';
    return new Date(date).toLocaleDateString('ru-RU');
};

const settingsForm = useForm({
    background: null
});

const swal = getCurrentInstance().appContext.config.globalProperties.$swal;
const newBackgroundPreview = ref(null);

const handleBackground = (file) => {
    settingsForm.background = file.raw || null;
    if (file.raw) {
        newBackgroundPreview.value = URL.createObjectURL(file.raw);
    }
};

const clearBackgroundSelection = () => {
    settingsForm.background = null;
    newBackgroundPreview.value = null;
};

const submitBackground = () => {
    if (!settingsForm.background) {
        toastr.error('Сначала выберите изображение');
        return;
    }
    swal.fire({
        title: 'Сменить фоновое изображение?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Да',
        cancelButtonText: 'Нет'
    }).then((result) => {
        if (!result.isConfirmed) return;
        settingsForm.post('/admin/settings', {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => {
                swal.fire({
                    icon: 'success',
                    title: 'Фон обновлен',
                    timer: 1500,
                    showConfirmButton: false
                });
                toastr.success('Фоновое изображение обновлено');
                clearBackgroundSelection();
            }
        });
    });
};

const columns = ['id', 'title', 'published_at', 'views_count', 'status', 'actions'];
const options = computed(() => ({
    headings: {
        id: 'ID',
        title: 'ЗАГОЛОВОК',
        published_at: 'ДАТА ПУБЛИКАЦИИ',
        views_count: 'ПРОСМОТРЫ',
        status: 'СТАТУС',
        actions: 'ДЕЙСТВИЯ'
    },
    sortable: ['id', 'title', 'published_at'],
    filterable: ['title'],
    perPage: 5,
    texts: {
        filter: 'Поиск:',
        count: 'Показано {from} - {to} из {count}',
        noResults: 'Новостей пока нет',
        loading: 'Загрузка...',
        filterPlaceholder: 'Введите текст'
    }
}));

const deleteForm = useForm({});
const confirmRemove = (id) => {
    swal({
        title: 'Удалить новость?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Удалить',
        cancelButtonText: 'Отмена'
    }).then((result) => {
        if (result.isConfirmed) {
            deleteForm.delete(`/admin/news/${id}`, {
                preserveScroll: true,
                onSuccess: () => {
                    swal.fire({
                        icon: 'success',
                        title: 'Новость удалена',
                        timer: 1500,
                        showConfirmButton: false
                    });
                    showToast('Новость удалена успешно');
                }
            });
        }
    });
};
</script>

<template>
    <Head title="Главная панель" />
    <AdminLayout>
        <template #title>Главная панель</template>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon bg-red">
                    <i class="bi bi-newspaper"></i>
                </div>
                <div class="stat-value">{{ stats.news ?? 0 }}</div>
                <div class="stat-label">Новости</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon bg-green">
                    <i class="bi bi-people"></i>
                </div>
                <div class="stat-value">{{ stats.users ?? 0 }}</div>
                <div class="stat-label">Пользователи</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon bg-blue">
                    <i class="bi bi-folder2-open"></i>
                </div>
                <div class="stat-value">{{ stats.documents ?? 0 }}</div>
                <div class="stat-label">Документы</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon bg-amber">
                    <i class="bi bi-telephone"></i>
                </div>
                <div class="stat-value">{{ stats.phones ?? 0 }}</div>
                <div class="stat-label">Телефоны</div>
            </div>
        </div>

        <div class="admin-panel">
            <div class="admin-panel-header">
                <div class="admin-panel-title">
                    <i class="bi bi-newspaper"></i>
                    Управление новостями
                </div>
                <el-button type="primary" @click="$inertia.visit('/admin/news/create')">
                    <i class="bi bi-plus"></i>
                    Добавить новость
                </el-button>
            </div>
            <v-client-table :data="latestNews" :columns="columns" :options="options">
                <template #published_at="{ row }">
                    {{ formatDate(row.published_at || row.created_at) }}
                </template>
                <template #status="{ row }">
                    <el-tag :type="row.is_published ? 'success' : 'info'">
                        {{ row.is_published ? 'Опубликовано' : 'Черновик' }}
                    </el-tag>
                </template>
                <template #actions="{ row }">
                    <el-button size="small" @click="$inertia.visit(`/admin/news/${row.id}/edit`)">
                        Редактировать
                    </el-button>
                    <el-button size="small" type="danger" @click="confirmRemove(row.id)">
                        Удалить
                    </el-button>
                </template>
            </v-client-table>
        </div>

        <div class="admin-panel">
            <div class="admin-panel-header">
                <div class="admin-panel-title">
                    <i class="bi bi-image"></i>
                    Фоновое изображение сайта
                </div>
            </div>
            <div class="background-grid">
                <div class="background-preview">
                    <div class="preview-title">Текущий фон</div>
                    <div class="preview-box">
                        <img v-if="background" :src="background" alt="Фон" />
                        <div v-else class="preview-placeholder">Фон не загружен</div>
                    </div>
                </div>
                <div class="background-upload">
                    <div class="preview-title">Загрузить новый фон</div>
                    <div v-if="newBackgroundPreview" class="upload-preview">
                        <img :src="newBackgroundPreview" alt="Новый фон" />
                        <el-button class="upload-cancel" @click="clearBackgroundSelection">
                            Отменить
                        </el-button>
                    </div>
                    <el-upload
                        v-else
                        class="background-dropzone"
                        drag
                        :auto-upload="false"
                        :show-file-list="false"
                        accept="image/*"
                        :on-change="handleBackground"
                    >
                        <div class="el-upload__text">Перетащите изображение или нажмите для выбора</div>
                    </el-upload>
                    <el-button
                        type="primary"
                        :loading="settingsForm.processing"
                        :disabled="!settingsForm.background"
                        @click="submitBackground"
                    >
                        Сохранить фон
                    </el-button>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<style scoped>
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 16px;
    margin-bottom: 20px;
}

.stat-card {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 16px;
}

.stat-icon {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 12px;
    color: #fff;
}

.stat-icon.bg-red { background: #7c2d36; }
.stat-icon.bg-green { background: #16a34a; }
.stat-icon.bg-blue { background: #2563eb; }
.stat-icon.bg-amber { background: #f59e0b; }

.stat-value {
    font-size: 1.4rem;
    font-weight: 700;
    color: #111827;
}

.stat-label {
    color: #6b7280;
    font-size: 0.85rem;
}

.admin-panel {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
}

.admin-panel + .admin-panel {
    margin-top: 16px;
}

.admin-panel-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 16px;
    border-bottom: 1px solid #e5e7eb;
}

.admin-panel-title {
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
}

.admin-empty {
    padding: 20px;
    color: #9ca3af;
}

.admin-panel :deep(.VueTables__wrapper) {
    padding: 8px 16px 16px;
}

.admin-panel :deep(.VueTables__search-field) {
    padding: 16px 16px 8px;
}

.admin-panel :deep(.VueTables__search) {
    margin: 0;
}

.admin-panel :deep(.VueTables__search-field label) {
    margin-bottom: 6px;
    display: inline-flex;
}

.background-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 16px;
    padding: 16px;
}

.preview-title {
    font-weight: 600;
    margin-bottom: 10px;
}

.preview-box {
    border: 1px dashed #e5e7eb;
    border-radius: 12px;
    min-height: 180px;
    background: #f9fafb;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.preview-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.preview-placeholder {
    color: #9ca3af;
    font-size: 0.85rem;
}

.background-upload :deep(.el-upload) {
    width: 100%;
}

.background-dropzone :deep(.el-upload-dragger) {
    width: 100%;
    min-height: 120px;
    border-radius: 12px;
    border: 1px dashed #e5e7eb;
    background: #f9fafb;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 12px;
}

.upload-preview {
    border: 1px dashed #e5e7eb;
    border-radius: 12px;
    background: #f9fafb;
    padding: 12px;
    min-height: 120px;
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-bottom: 12px;
}

.upload-preview img {
    width: 100%;
    max-height: 200px;
    object-fit: cover;
    border-radius: 10px;
}

.upload-cancel {
    align-self: flex-end;
}

.background-upload .form-control {
    width: 100%;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 10px 12px;
    font-size: 0.9rem;
    margin-bottom: 12px;
}
</style>
