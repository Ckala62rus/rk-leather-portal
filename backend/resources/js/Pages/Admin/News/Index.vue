<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { computed, getCurrentInstance } from 'vue';
import AdminLayout from '../../../components/Layout/AdminLayout.vue';

const props = defineProps({
    news: {
        type: Array,
        default: () => []
    }
});

const formatDate = (date) => {
    if (!date) return '—';
    return new Date(date).toLocaleDateString('ru-RU');
};

const swal = getCurrentInstance().appContext.config.globalProperties.$swal;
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
                    swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: 'Новость удалена успешно',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true
                    });
                }
            });
        }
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
    perPage: 10,
    texts: {
        filter: 'Поиск:',
        count: 'Показано {from} - {to} из {count}',
        noResults: 'Новостей пока нет',
        loading: 'Загрузка...',
        filterPlaceholder: 'Введите текст'
    }
}));
</script>

<template>
    <Head title="Новости" />
    <AdminLayout>
        <template #title>Управление новостями</template>

        <div class="admin-panel">
            <div class="admin-panel-header">
                <div class="admin-panel-title">
                    <i class="bi bi-newspaper"></i>
                    Все новости
                </div>
                <el-button type="primary" @click="$inertia.visit('/admin/news/create')">
                    <i class="bi bi-plus"></i>
                    Добавить новость
                </el-button>
            </div>
            <v-client-table :data="news" :columns="columns" :options="options">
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
    </AdminLayout>
</template>

<style scoped>
.admin-panel {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    margin-bottom: 16px;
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
    padding: 16px 16px 16px;
    margin-bottom: 12px;
}

.admin-panel :deep(.VueTables__search) {
    margin: 0;
}

.admin-panel :deep(.VueTables__search-field label) {
    margin-bottom: 6px;
    display: inline-flex;
}
</style>
