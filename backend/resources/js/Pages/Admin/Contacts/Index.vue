<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { computed, getCurrentInstance, ref } from 'vue';
import AdminLayout from '../../../components/Layout/AdminLayout.vue';

const props = defineProps({
    contacts: {
        type: Array,
        default: () => []
    },
    departments: {
        type: Array,
        default: () => []
    }
});

const form = useForm({
    department_id: '',
    full_name: '',
    position: '',
    email: '',
    phone: ''
});

const editDialogVisible = ref(false);
const editForm = useForm({
    id: null,
    department_id: '',
    full_name: '',
    position: '',
    email: '',
    phone: ''
});

const deleteForm = useForm({});
const swal = getCurrentInstance().appContext.config.globalProperties.$swal;

const submit = () => {
    form.post('/admin/contacts', {
        preserveScroll: true,
        onSuccess: () => form.reset()
    });
};

const confirmRemove = (id) => {
    swal({
        title: 'Удалить контакт?',
        text: 'Действие нельзя отменить.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Удалить',
        cancelButtonText: 'Отмена'
    }).then((result) => {
        if (result.isConfirmed) {
            deleteForm.delete(`/admin/contacts/${id}`, {
                preserveScroll: true,
                onSuccess: () => {
                    swal.fire({
                        icon: 'success',
                        title: 'Контакт удален',
                        timer: 1500,
                        showConfirmButton: false
                    });
                    swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: 'Контакт удален успешно',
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
    editForm.department_id = row.department_id || '';
    editForm.full_name = row.full_name || '';
    editForm.position = row.position || '';
    editForm.email = row.email || '';
    editForm.phone = row.phone || '';
    editDialogVisible.value = true;
};

const update = () => {
    editForm.put(`/admin/contacts/${editForm.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            editDialogVisible.value = false;
            swal.fire({
                icon: 'success',
                title: 'Контакт обновлен',
                timer: 1500,
                showConfirmButton: false
            });
        }
    });
};

const columns = ['full_name', 'position', 'department', 'email', 'phone', 'actions'];
const options = computed(() => ({
    headings: {
        full_name: 'ФИО',
        position: 'Должность',
        department: 'Подразделение',
        email: 'Email',
        phone: 'Телефон',
        actions: 'Действия'
    },
    sortable: ['full_name', 'department'],
    filterable: ['full_name', 'department', 'email', 'phone'],
    perPage: 10,
    texts: {
        filter: 'Поиск:',
        count: 'Показано {from} - {to} из {count}',
        noResults: 'Контактов пока нет',
        loading: 'Загрузка...',
        filterPlaceholder: 'Введите текст'
    }
}));
</script>

<template>
    <Head title="Контакты" />
    <AdminLayout>
        <template #title>Контакты сотрудников</template>

        <el-card class="admin-card">
            <template #header>Добавить контакт</template>
            <el-form label-position="top" @submit.prevent="submit">
                <el-row :gutter="12">
                    <el-col :xs="24" :sm="12" :md="8">
                        <el-form-item label="Подразделение">
                            <el-select v-model="form.department_id" placeholder="Выберите подразделение" class="w-100">
                                <el-option v-for="dept in departments" :key="dept.id" :label="dept.name" :value="dept.id" />
                            </el-select>
                        </el-form-item>
                    </el-col>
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
                        <el-form-item label="Email">
                            <el-input v-model="form.email" placeholder="Email" />
                        </el-form-item>
                    </el-col>
                    <el-col :xs="24" :sm="12" :md="8">
                        <el-form-item label="Телефон">
                            <el-input v-model="form.phone" placeholder="Телефон" />
                        </el-form-item>
                    </el-col>
                </el-row>
                <el-button type="primary" :loading="form.processing" @click="submit">Добавить</el-button>
            </el-form>
        </el-card>

        <el-card class="admin-card">
            <template #header>Список контактов</template>
            <v-client-table :data="contacts" :columns="columns" :options="options">
                <template #actions="{ row }">
                    <el-button size="small" @click="openEdit(row)">Редактировать</el-button>
                    <el-button type="danger" size="small" @click="confirmRemove(row.id)">Удалить</el-button>
                </template>
            </v-client-table>
        </el-card>

        <el-dialog v-model="editDialogVisible" title="Редактировать контакт" width="640px">
            <el-form label-position="top">
                <el-row :gutter="12">
                    <el-col :xs="24" :sm="12">
                        <el-form-item label="Подразделение">
                            <el-select v-model="editForm.department_id" placeholder="Выберите подразделение" class="w-100">
                                <el-option v-for="dept in departments" :key="dept.id" :label="dept.name" :value="dept.id" />
                            </el-select>
                        </el-form-item>
                    </el-col>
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
                        <el-form-item label="Email">
                            <el-input v-model="editForm.email" />
                        </el-form-item>
                    </el-col>
                    <el-col :xs="24" :sm="12">
                        <el-form-item label="Телефон">
                            <el-input v-model="editForm.phone" />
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
</style>
