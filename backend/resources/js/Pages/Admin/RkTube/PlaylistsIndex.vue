<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, getCurrentInstance, ref, watch } from 'vue';
import AdminLayout from '../../../components/Layout/AdminLayout.vue';

const props = defineProps({
    playlists: { type: Array, default: () => [] },
    categories: { type: Array, default: () => [] },
    filters: { type: Object, default: () => ({ search: '', category_id: null }) }
});

const search = ref(props.filters?.search ?? '');
const categoryId = ref(props.filters?.category_id ?? '');

const swal = getCurrentInstance().appContext.config.globalProperties.$swal;

watch([search, categoryId], () => {
    router.get('/admin/rktube/playlists', {
        search: search.value || undefined,
        category_id: categoryId.value || undefined
    }, { preserveState: true });
}, { deep: true });

const confirmRemove = (id, name) => {
    swal({
        title: 'Удалить плейлист?',
        text: name,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Удалить',
        cancelButtonText: 'Отмена'
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(`/admin/rktube/playlists/${id}`, {
                preserveScroll: true,
                onSuccess: () => {
                    swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: 'Плейлист удалён',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true
                    });
                }
            });
        }
    });
};

const placeholderImg = '/images/news-placeholder.svg';
</script>

<template>
    <Head title="Плейлисты RkTube" />
    <AdminLayout>
        <template #title>Плейлисты RkTube</template>

        <el-card class="admin-card">
            <template #header>
                <div class="card-header-flex">
                    <span>Список плейлистов</span>
                    <Link href="/admin/rktube/playlists/create" class="el-button el-button--primary">
                        Добавить плейлист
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

            <div class="playlists-grid">
                <div
                    v-for="p in playlists"
                    :key="p.id"
                    class="playlist-card"
                >
                    <div class="playlist-preview">
                        <img :src="p.preview_url || placeholderImg" :alt="p.name" />
                    </div>
                    <div class="playlist-body">
                        <h4 class="playlist-name">{{ p.name }}</h4>
                        <p v-if="p.description" class="playlist-desc">{{ p.description }}</p>
                        <div class="playlist-meta">
                            <span>{{ p.videos_count ?? 0 }} видео</span>
                            <span v-if="p.category">{{ p.category.name }}</span>
                        </div>
                        <div class="playlist-actions">
                            <Link :href="`/admin/rktube/playlists/${p.id}/edit`" class="el-button el-button--small">
                                Редактировать
                            </Link>
                            <el-button type="danger" size="small" @click="confirmRemove(p.id, p.name)">
                                Удалить
                            </el-button>
                        </div>
                    </div>
                </div>
            </div>

            <div v-if="playlists.length === 0" class="empty-state">
                <p>Плейлистов пока нет. <Link href="/admin/rktube/playlists/create">Добавить плейлист</Link></p>
            </div>
        </el-card>
    </AdminLayout>
</template>

<style scoped>
.admin-card { margin-bottom: 16px; }
.card-header-flex { display: flex; justify-content: space-between; align-items: center; }
.filters { display: flex; flex-wrap: wrap; gap: 8px; }
.mb-3 { margin-bottom: 1rem; }
.playlists-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 20px;
}
.playlist-card {
    border: 1px solid #ebeef5;
    border-radius: 12px;
    overflow: hidden;
    background: #fff;
}
.playlist-preview {
    aspect-ratio: 16/9;
    background: #f5f7fa;
    overflow: hidden;
}
.playlist-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.playlist-body { padding: 16px; }
.playlist-name { margin: 0 0 8px; font-size: 1rem; }
.playlist-desc {
    font-size: 0.85rem;
    color: #909399;
    margin: 0 0 12px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.playlist-meta { font-size: 0.8rem; color: #909399; margin-bottom: 12px; }
.playlist-meta span { margin-right: 12px; }
.playlist-actions { display: flex; gap: 8px; flex-wrap: wrap; }
.empty-state { text-align: center; padding: 40px; color: #909399; }
</style>
