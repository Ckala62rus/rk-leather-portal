<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { computed, getCurrentInstance, ref } from 'vue';
import AdminLayout from '../../../components/Layout/AdminLayout.vue';

const props = defineProps({
    items: {
        type: Array,
        default: () => []
    },
    companies: {
        type: Array,
        default: () => []
    }
});

const form = useForm({
    full_name: '',
    position: '',
    company_id: null,
    phone: '',
    mobile: '',
    email: ''
});

const editDialogVisible = ref(false);
const editForm = useForm({
    id: null,
    full_name: '',
    position: '',
    company_id: null,
    phone: '',
    mobile: '',
    email: ''
});

const deleteForm = useForm({});
const swal = getCurrentInstance().appContext.config.globalProperties.$swal;

const submit = () => {
    form.transform((data) => ({
        ...data,
        company_id: data.company_id || null
    })).post('/admin/phonebook', {
        preserveScroll: true,
        onSuccess: () => form.reset()
    });
};

const confirmRemove = (id) => {
    swal({
        title: 'Удалить запись?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Удалить',
        cancelButtonText: 'Отмена'
    }).then((result) => {
        if (result.isConfirmed) {
            deleteForm.delete(`/admin/phonebook/${id}`, {
                preserveScroll: true,
                onSuccess: () => {
                    swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: 'Запись удалена успешно',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true
                    });
                }
            });
        }
    });
};

const openEdit = (row) => {
    editForm.id = row.id;
    editForm.full_name = row.full_name;
    editForm.position = row.position || '';
    editForm.company_id = row.company_id ?? null;
    editForm.phone = row.phone || '';
    editForm.mobile = row.mobile || '';
    editForm.email = row.email || '';
    editDialogVisible.value = true;
};

const update = () => {
    editForm.transform((data) => ({
        ...data,
        company_id: data.company_id || null
    })).put(`/admin/phonebook/${editForm.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            editDialogVisible.value = false;
            swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'Запись обновлена успешно',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
        }
    });
};

const columns = ['full_name', 'position', 'company_name', 'phone', 'mobile', 'email', 'actions'];
const options = computed(() => ({
    headings: {
        full_name: 'ФИО',
        position: 'Должность',
        company_name: 'Компания',
        phone: 'Внутренний',
        mobile: 'Мобильный',
        email: 'Email',
        actions: 'Действия'
    },
    sortable: ['full_name', 'company_name'],
    filterable: ['full_name', 'company_name', 'phone', 'mobile', 'email'],
    perPage: 10,
    texts: {
        filter: 'Поиск:',
        count: 'Показано {from} - {to} из {count}',
        noResults: 'Записей пока нет',
        loading: 'Загрузка...',
        filterPlaceholder: 'Введите текст'
    }
}));
</script>

<template>
    <Head title="Телефонная книга" />
    <AdminLayout>
        <template #title>Телефонная книга</template>

        <el-card class="admin-card">
            <template #header>Добавить контакт</template>
            <el-form label-position="top" @submit.prevent="submit">
                <el-row :gutter="12">
                    <el-col :xs="24" :sm="12" :md="8">
                        <el-form-item label="ФИО">
                            <el-input v-model="form.full_name" placeholder="ФИО" />
                        </el-form-item>
                    </el-col>
                    <el-col :xs="24" :sm="12" :md="8">
                        <el-form-item label="Должность">
                            <el-input v-model="form.position" placeholder="Должность" />
                        </el-form-item>
                    </el-col>
                    <el-col :xs="24" :sm="12" :md="8">
                        <el-form-item label="Компания">
                            <el-select v-model="form.company_id" placeholder="Выберите компанию" class="w-100" clearable>
                                <el-option v-for="c in companies" :key="c.id" :label="c.name" :value="c.id" />
                            </el-select>
                        </el-form-item>
                    </el-col>
                    <el-col :xs="24" :sm="12" :md="8">
                        <el-form-item label="Внутренний телефон">
                            <el-input v-model="form.phone" placeholder="Внутренний" />
                        </el-form-item>
                    </el-col>
                    <el-col :xs="24" :sm="12" :md="8">
                        <el-form-item label="Мобильный телефон">
                            <el-input v-model="form.mobile" placeholder="Мобильный" />
                        </el-form-item>
                    </el-col>
                    <el-col :xs="24" :sm="12" :md="8">
                        <el-form-item label="Email">
                            <el-input v-model="form.email" placeholder="Email" />
                        </el-form-item>
                    </el-col>
                </el-row>
                <el-button type="primary" :loading="form.processing" @click="submit">Добавить</el-button>
            </el-form>
        </el-card>

        <el-card class="admin-card">
            <template #header>Список сотрудников</template>
            <v-client-table :data="items" :columns="columns" :options="options">
                <template #actions="{ row }">
                    <el-button size="small" @click="openEdit(row)">Редактировать</el-button>
                    <el-button type="danger" size="small" @click="confirmRemove(row.id)">Удалить</el-button>
                </template>
            </v-client-table>
        </el-card>

        <el-dialog v-model="editDialogVisible" title="Редактировать запись" width="640px">
            <el-form label-position="top">
                <el-row :gutter="12">
                    <el-col :xs="24" :sm="12">
                        <el-form-item label="ФИО">
                            <el-input v-model="editForm.full_name" />
                        </el-form-item>
                    </el-col>
                    <el-col :xs="24" :sm="12">
                        <el-form-item label="Должность">
                            <el-input v-model="editForm.position" />
                        </el-form-item>
                    </el-col>
                    <el-col :xs="24" :sm="12">
                        <el-form-item label="Компания">
                            <el-select v-model="editForm.company_id" placeholder="Выберите компанию" class="w-100" clearable>
                                <el-option v-for="c in companies" :key="c.id" :label="c.name" :value="c.id" />
                            </el-select>
                        </el-form-item>
                    </el-col>
                    <el-col :xs="24" :sm="12">
                        <el-form-item label="Внутренний телефон">
                            <el-input v-model="editForm.phone" />
                        </el-form-item>
                    </el-col>
                    <el-col :xs="24" :sm="12">
                        <el-form-item label="Мобильный телефон">
                            <el-input v-model="editForm.mobile" />
                        </el-form-item>
                    </el-col>
                    <el-col :xs="24" :sm="12">
                        <el-form-item label="Email">
                            <el-input v-model="editForm.email" />
                        </el-form-item>
                    </el-col>
                </el-row>
            </el-form>
            <template #footer>
                <el-button @click="editDialogVisible = false">Отмена</el-button>
                <el-button type="primary" :loading="editForm.processing" @click="update">Сохранить</el-button>
            </template>
        </el-dialog>
    </AdminLayout>
</template>

<style scoped>
.admin-card {
    margin-bottom: 16px;
}

.w-100 {
    width: 100%;
}

.admin-card :deep(.VueTables__wrapper) {
    padding: 8px 16px 16px;
}

.admin-card :deep(.VueTables__search-field) {
    padding: 16px 16px 16px;
    margin-bottom: 12px;
}

.admin-card :deep(.VueTables__search) {
    margin: 0;
}

.admin-card :deep(.VueTables__search-field label) {
    margin-bottom: 6px;
    display: inline-flex;
}
</style>
