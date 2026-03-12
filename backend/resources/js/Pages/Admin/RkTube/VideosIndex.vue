<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, getCurrentInstance, ref, watch } from 'vue';
import AdminLayout from '../../../components/Layout/AdminLayout.vue';

const props = defineProps({
    videos: { type: Object, default: () => ({ data: [] }) },
    categories: { type: Array, default: () => [] },
    filters: { type: Object, default: () => ({ search: '', category_id: null }) }
});

const search = ref(props.filters?.search ?? '');
const categoryId = ref(props.filters?.category_id ?? '');

const swal = getCurrentInstance().appContext.config.globalProperties.$swal;

watch([search, categoryId], () => {
    router.get('/admin/rktube/videos', {
        search: search.value || undefined,
        category_id: categoryId.value || undefined
    }, { preserveState: true });
}, { deep: true });

const confirmRemove = (id, title) => {
    swal({
        title: 'Удалить видео?',
        text: title,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Удалить',
        cancelButtonText: 'Отмена'
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(`/admin/rktube/videos/${id}`, {
                preserveScroll: true,
                onSuccess: () => {
                    swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: 'Видео удалено',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true
                    });
                }
            });
        }
    });
};

const videosList = computed(() => props.videos?.data ?? []);
</script>

<template>
    <Head title="Видео RkTube" />
    <AdminLayout>
        <template #title>Видео RkTube</template>

        <el-card class="admin-card">
            <template #header>
                <div class="card-header-flex">
                    <span>Список видео</span>
                    <Link href="/admin/rktube/videos/create" class="el-button el-button--primary">
                        Добавить видео
                    </Link>
                </div>
            </template>

            <div class="filters mb-3">
                <el-input
                    v-model="search"
                    placeholder="Поиск по названию или описанию"
                    clearable
                    style="max-width: 320px; margin-right: 12px;"
                />
                <el-select v-model="categoryId" placeholder="Все категории" clearable style="width: 200px;">
                    <el-option label="Все категории" value="" />
                    <el-option v-for="c in categories" :key="c.id" :label="c.name" :value="c.id" />
                </el-select>
            </div>

            <el-table :data="videosList" stripe>
                <el-table-column prop="id" label="ID" width="70" />
                <el-table-column label="Видео" width="140">
                    <template #default="{ row }">
                        <div v-if="row.video_url" class="video-preview">
                            <video :src="row.video_url" preload="metadata" muted style="pointer-events: none; max-width: 120px; max-height: 80px;" />
                        </div>
                        <span v-else class="text-muted">—</span>
                    </template>
                </el-table-column>
                <el-table-column prop="title" label="Заголовок" min-width="200" />
                <el-table-column prop="category.name" label="Категория" width="140">
                    <template #default="{ row }">{{ row.category?.name ?? '—' }}</template>
                </el-table-column>
                <el-table-column prop="sort_order" label="Порядок" width="80" />
                <el-table-column label="Действия" width="200" fixed="right">
                    <template #default="{ row }">
                        <Link :href="`/admin/rktube/videos/${row.id}/edit`" class="el-button el-button--small">
                            Редактировать
                        </Link>
                        <el-button type="danger" size="small" @click="confirmRemove(row.id, row.title)">
                            Удалить
                        </el-button>
                    </template>
                </el-table-column>
            </el-table>

            <div v-if="videos?.last_page > 1" class="pagination-wrapper mt-3">
                <Link
                    v-if="videos.current_page > 1"
                    :href="`/admin/rktube/videos?page=${videos.current_page - 1}&search=${search}&category_id=${categoryId}`"
                    class="el-button el-button--default"
                >
                    Назад
                </Link>
                <span class="mx-2">Страница {{ videos?.current_page }} из {{ videos?.last_page }}</span>
                <Link
                    v-if="videos.current_page < videos.last_page"
                    :href="`/admin/rktube/videos?page=${videos.current_page + 1}&search=${search}&category_id=${categoryId}`"
                    class="el-button el-button--default"
                >
                    Вперед
                </Link>
            </div>

            <div v-if="videosList.length === 0" class="empty-state">
                <p>Видео пока нет. <Link href="/admin/rktube/videos/create">Добавить видео</Link></p>
            </div>
        </el-card>
    </AdminLayout>
</template>

<style scoped>
.admin-card { margin-bottom: 16px; }
.card-header-flex { display: flex; justify-content: space-between; align-items: center; }
.filters { display: flex; flex-wrap: wrap; gap: 8px; }
.mb-3 { margin-bottom: 1rem; }
.mt-3 { margin-top: 1rem; }
.mx-2 { margin: 0 8px; }
.pagination-wrapper { display: flex; align-items: center; }
.empty-state { text-align: center; padding: 40px; color: #909399; }
.text-muted { color: #909399; }
.video-preview video { display: block; border-radius: 6px; object-fit: cover; }
</style>
