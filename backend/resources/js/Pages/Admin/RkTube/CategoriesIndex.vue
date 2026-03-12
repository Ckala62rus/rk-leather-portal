<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { computed, getCurrentInstance, ref } from 'vue';
import AdminLayout from '../../../components/Layout/AdminLayout.vue';

const props = defineProps({
    categories: { type: Array, default: () => [] }
});

const form = useForm({
    name: '',
    slug: '',
    description: '',
    sort_order: 0
});

const editDialogVisible = ref(false);
const editForm = useForm({
    id: null,
    name: '',
    slug: '',
    description: '',
    sort_order: 0
});

const deleteForm = useForm({});
const swal = getCurrentInstance().appContext.config.globalProperties.$swal;

const submit = () => {
    form.post('/admin/rktube/categories', {
        preserveScroll: true,
        onSuccess: () => form.reset()
    });
};

const confirmRemove = (id) => {
    swal({
        title: 'Удалить категорию?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Удалить',
        cancelButtonText: 'Отмена'
    }).then((result) => {
        if (result.isConfirmed) {
            deleteForm.delete(`/admin/rktube/categories/${id}`, {
                preserveScroll: true,
                onSuccess: () => {
                    swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: 'Категория удалена',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true
                    });
                }
            });
        }
    });
};

const openEdit = (c) => {
    editForm.clearErrors();
    editForm.id = c.id;
    editForm.name = c.name ?? '';
    editForm.slug = c.slug ?? '';
    editForm.description = c.description ?? '';
    editForm.sort_order = c.sort_order ?? 0;
    editDialogVisible.value = true;
};

const submitEdit = () => {
    if (!editForm.id) return;
    editForm.put(`/admin/rktube/categories/${editForm.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            editDialogVisible.value = false;
            swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'Категория обновлена',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
        }
    });
};

const columns = ['name', 'slug', 'videos_count', 'sort_order', 'actions'];
const options = computed(() => ({
    headings: {
        name: 'Название',
        slug: 'Slug',
        videos_count: 'Видео',
        sort_order: 'Сортировка',
        actions: 'Действия'
    },
    sortable: ['name', 'sort_order'],
    filterable: ['name'],
    perPage: 10,
    texts: {
        filter: 'Поиск:',
        count: 'Показано {from} - {to} из {count}',
        noResults: 'Категорий пока нет',
        loading: 'Загрузка...',
        filterPlaceholder: 'Введите текст'
    }
}));
</script>

<template>
    <Head title="Категории RkTube" />
    <AdminLayout>
        <template #title>Категории RkTube</template>

        <el-card class="admin-card">
            <template #header>Добавить категорию</template>
            <el-form label-position="top" @submit.prevent="submit">
                <el-row :gutter="12">
                    <el-col :xs="24" :sm="12" :md="6">
                        <el-form-item label="Название" :error="form.errors.name">
                            <el-input v-model="form.name" placeholder="Название категории" />
                        </el-form-item>
                    </el-col>
                    <el-col :xs="24" :sm="12" :md="6">
                        <el-form-item label="Slug" :error="form.errors.slug">
                            <el-input v-model="form.slug" placeholder="url-slug (опционально)" />
                        </el-form-item>
                    </el-col>
                    <el-col :xs="24" :sm="12" :md="4">
                        <el-form-item label="Сортировка" :error="form.errors.sort_order">
                            <el-input-number v-model="form.sort_order" :min="0" />
                        </el-form-item>
                    </el-col>
                </el-row>
                <el-button type="primary" :loading="form.processing" @click="submit">Добавить</el-button>
            </el-form>
        </el-card>

        <el-card class="admin-card">
            <template #header>Список категорий</template>
            <v-client-table :data="categories" :columns="columns" :options="options">
                <template #videos_count="{ row }">
                    {{ row.videos_count ?? 0 }}
                </template>
                <template #actions="{ row }">
                    <el-button size="small" @click="openEdit(row)">Редактировать</el-button>
                    <el-button type="danger" size="small" :disabled="(row.videos_count || 0) > 0" @click="confirmRemove(row.id)">
                        Удалить
                    </el-button>
                </template>
            </v-client-table>
        </el-card>

        <el-dialog v-model="editDialogVisible" title="Редактировать категорию" width="480px">
            <el-form label-position="top" @submit.prevent="submitEdit">
                <el-form-item label="Название" :error="editForm.errors.name">
                    <el-input v-model="editForm.name" placeholder="Название категории" />
                </el-form-item>
                <el-form-item label="Slug" :error="editForm.errors.slug">
                    <el-input v-model="editForm.slug" placeholder="url-slug" />
                </el-form-item>
                <el-form-item label="Описание" :error="editForm.errors.description">
                    <el-input v-model="editForm.description" type="textarea" :rows="2" placeholder="Описание (опционально)" />
                </el-form-item>
                <el-form-item label="Сортировка" :error="editForm.errors.sort_order">
                    <el-input-number v-model="editForm.sort_order" :min="0" class="w-100" />
                </el-form-item>
            </el-form>
            <template #footer>
                <el-button @click="editDialogVisible = false">Отмена</el-button>
                <el-button type="primary" :loading="editForm.processing" @click="submitEdit">Сохранить</el-button>
            </template>
        </el-dialog>
    </AdminLayout>
</template>

<style scoped>
.admin-card { margin-bottom: 16px; }
.admin-card :deep(.VueTables__wrapper) { padding: 8px 16px 16px; }
.admin-card :deep(.VueTables__search-field) { padding: 16px 16px 8px; }
.w-100 { width: 100%; }
</style>
