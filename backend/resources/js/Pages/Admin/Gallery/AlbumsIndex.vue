<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import { getCurrentInstance } from 'vue';
import AdminLayout from '../../../components/Layout/AdminLayout.vue';

const props = defineProps({
    albums: { type: Array, default: () => [] }
});

const swal = getCurrentInstance().appContext.config.globalProperties.$swal;
const placeholderImg = '/images/news-placeholder.svg';

const confirmRemove = (id, name) => {
    swal({
        title: 'Удалить альбом?',
        text: name,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Удалить',
        cancelButtonText: 'Отмена'
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete(`/admin/gallery/${id}`, {
                preserveScroll: true,
                onSuccess: () => {
                    swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: 'Альбом удалён',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true
                    });
                }
            });
        }
    });
};

const formatDate = (d) => {
    if (!d) return '—';
    try {
        return new Date(d).toLocaleDateString('ru-RU', { day: 'numeric', month: 'long', year: 'numeric' });
    } catch {
        return d;
    }
};
</script>

<template>
    <Head title="Фотогалерея" />
    <AdminLayout>
        <template #title>Фотогалерея</template>

        <el-card class="admin-card">
            <template #header>
                <div class="card-header-flex">
                    <span>Альбомы</span>
                    <Link href="/admin/gallery/create" class="el-button el-button--primary">
                        Добавить альбом
                    </Link>
                </div>
            </template>

            <div class="albums-grid">
                <div v-for="a in albums" :key="a.id" class="album-card">
                    <div class="album-preview">
                        <img :src="a.preview_url || placeholderImg" :alt="a.name" />
                    </div>
                    <div class="album-body">
                        <h4 class="album-name">{{ a.name }}</h4>
                        <p v-if="a.date" class="album-date">{{ formatDate(a.date) }}</p>
                        <p v-if="a.description" class="album-desc">{{ a.description }}</p>
                        <div class="album-meta">
                            <span>{{ a.photos_count ?? 0 }} фото</span>
                        </div>
                        <div class="album-actions">
                            <Link :href="`/admin/gallery/${a.id}/edit`" class="el-button el-button--small">
                                Редактировать
                            </Link>
                            <el-button type="danger" size="small" @click="confirmRemove(a.id, a.name)">
                                Удалить
                            </el-button>
                        </div>
                    </div>
                </div>
            </div>

            <div v-if="albums.length === 0" class="empty-state">
                <p>Альбомов пока нет. <Link href="/admin/gallery/create">Добавить альбом</Link></p>
            </div>
        </el-card>
    </AdminLayout>
</template>

<style scoped>
.admin-card { margin-bottom: 16px; }
.card-header-flex { display: flex; justify-content: space-between; align-items: center; }
.albums-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 20px;
}
.album-card {
    border: 1px solid #ebeef5;
    border-radius: 12px;
    overflow: hidden;
    background: #fff;
}
.album-preview {
    aspect-ratio: 16/9;
    background: #f5f7fa;
    overflow: hidden;
}
.album-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.album-body { padding: 16px; }
.album-name { margin: 0 0 8px; font-size: 1rem; }
.album-date { font-size: 0.85rem; color: #909399; margin: 0 0 4px; }
.album-desc {
    font-size: 0.85rem;
    color: #606266;
    margin: 0 0 12px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.album-meta { font-size: 0.8rem; color: #909399; margin-bottom: 12px; }
.album-actions { display: flex; gap: 8px; flex-wrap: wrap; }
.empty-state { text-align: center; padding: 40px; color: #909399; }
</style>
