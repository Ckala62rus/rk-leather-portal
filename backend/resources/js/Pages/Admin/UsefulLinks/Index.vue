<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { computed, getCurrentInstance, ref } from 'vue';
import AdminLayout from '../../../components/Layout/AdminLayout.vue';

const props = defineProps({
    links: {
        type: Array,
        default: () => []
    }
});

const form = useForm({
    title: '',
    url: '',
    sort_order: 0,
    is_active: true
});

const editDialogVisible = ref(false);
const editForm = useForm({
    id: null,
    title: '',
    url: '',
    sort_order: 0,
    is_active: true
});

const deleteForm = useForm({});
const swal = getCurrentInstance().appContext.config.globalProperties.$swal;

const submit = () => {
    form.post('/admin/useful-links', {
        preserveScroll: true,
        onSuccess: () => form.reset()
    });
};

const confirmRemove = (id) => {
    swal({
        title: 'Удалить ссылку?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Удалить',
        cancelButtonText: 'Отмена'
    }).then((result) => {
        if (result.isConfirmed) {
            deleteForm.delete(`/admin/useful-links/${id}`, {
                preserveScroll: true,
                onSuccess: () => {
                    swal.fire({
                        icon: 'success',
                        title: 'Ссылка удалена',
                        timer: 1500,
                        showConfirmButton: false
                    });
                    swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: 'Ссылка удалена успешно',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true
                    });
                }
            });
        }
    });
};

const openEdit = (link) => {
    editForm.clearErrors();
    editForm.id = link.id;
    editForm.title = link.title;
    editForm.url = link.url;
    editForm.sort_order = link.sort_order ?? 0;
    editForm.is_active = !!link.is_active;
    editDialogVisible.value = true;
};

const submitEdit = () => {
    if (!editForm.id) return;
    editForm.put(`/admin/useful-links/${editForm.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            editDialogVisible.value = false;
        }
    });
};

const columns = ['title', 'url', 'sort_order', 'is_active', 'actions'];
const options = computed(() => ({
    headings: {
        title: 'Название',
        url: 'Ссылка',
        sort_order: 'Сортировка',
        is_active: 'Активна',
        actions: 'Действия'
    },
    sortable: ['title', 'sort_order'],
    filterable: ['title', 'url'],
    perPage: 10,
    texts: {
        filter: 'Поиск:',
        count: 'Показано {from} - {to} из {count}',
        noResults: 'Ссылок пока нет',
        loading: 'Загрузка...',
        filterPlaceholder: 'Введите текст'
    }
}));
</script>

<template>
    <Head title="Полезные ресурсы" />
    <AdminLayout>
        <template #title>Полезные ресурсы</template>

        <el-card class="admin-card">
            <template #header>Добавить ссылку</template>
            <el-form label-position="top" @submit.prevent="submit">
                <el-row :gutter="12">
                    <el-col :xs="24" :sm="12" :md="8">
                        <el-form-item label="Название">
                            <el-input v-model="form.title" placeholder="Название" />
                        </el-form-item>
                    </el-col>
                    <el-col :xs="24" :sm="12" :md="8">
                        <el-form-item label="Ссылка">
                            <el-input v-model="form.url" placeholder="https://..." />
                        </el-form-item>
                    </el-col>
                    <el-col :xs="24" :sm="12" :md="4">
                        <el-form-item label="Сортировка">
                            <el-input-number v-model="form.sort_order" :min="0" />
                        </el-form-item>
                    </el-col>
                    <el-col :xs="24" :sm="12" :md="4">
                        <el-form-item label="Активна">
                            <el-switch v-model="form.is_active" />
                        </el-form-item>
                    </el-col>
                </el-row>
                <el-button type="primary" :loading="form.processing" @click="submit">Добавить</el-button>
            </el-form>
        </el-card>

        <el-card class="admin-card">
            <template #header>Список ссылок</template>
            <v-client-table :data="links" :columns="columns" :options="options">
                <template #url="{ row }">
                    <a :href="row.url" target="_blank" class="link">{{ row.url }}</a>
                </template>
                <template #is_active="{ row }">
                    <el-tag :type="row.is_active ? 'success' : 'info'">
                        {{ row.is_active ? 'Да' : 'Нет' }}
                    </el-tag>
                </template>
                <template #actions="{ row }">
                    <el-button size="small" @click="openEdit(row)">Редактировать</el-button>
                    <el-button type="danger" size="small" @click="confirmRemove(row.id)">Удалить</el-button>
                </template>
            </v-client-table>
        </el-card>

        <el-dialog v-model="editDialogVisible" title="Редактировать ссылку" width="520px">
            <el-form label-position="top" @submit.prevent="submitEdit">
                <el-form-item label="Название" :error="editForm.errors.title">
                    <el-input v-model="editForm.title" placeholder="Название" />
                </el-form-item>
                <el-form-item label="Ссылка" :error="editForm.errors.url">
                    <el-input v-model="editForm.url" placeholder="https://..." />
                </el-form-item>
                <el-form-item label="Сортировка" :error="editForm.errors.sort_order">
                    <el-input-number v-model="editForm.sort_order" :min="0" class="w-100" />
                </el-form-item>
                <el-form-item label="Активна" :error="editForm.errors.is_active">
                    <el-switch v-model="editForm.is_active" />
                </el-form-item>
            </el-form>
            <template #footer>
                <el-button @click="editDialogVisible = false">Отмена</el-button>
                <el-button type="primary" :loading="editForm.processing" @click="submitEdit">
                    Сохранить
                </el-button>
            </template>
        </el-dialog>
    </AdminLayout>
</template>

<style scoped>
.admin-card {
    margin-bottom: 16px;
}

.link {
    color: #7c2d36;
    text-decoration: none;
}

.admin-card :deep(.VueTables__wrapper) {
    padding: 8px 16px 16px;
}

.admin-card :deep(.VueTables__search-field) {
    padding: 16px 16px 8px;
}

.admin-card :deep(.VueTables__search) {
    margin: 0;
}

.admin-card :deep(.VueTables__search-field label) {
    margin-bottom: 6px;
    display: inline-flex;
}

.w-100 {
    width: 100%;
}
</style>
