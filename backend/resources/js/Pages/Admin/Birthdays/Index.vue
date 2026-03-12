<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { computed, getCurrentInstance, ref } from 'vue';
import AdminLayout from '../../../components/Layout/AdminLayout.vue';

const props = defineProps({
    birthdays: {
        type: Array,
        default: () => []
    }
});

const form = useForm({
    full_name: '',
    department: '',
    birthday: ''
});

const editDialogVisible = ref(false);
const editForm = useForm({
    id: null,
    full_name: '',
    department: '',
    birthday: ''
});

const deleteForm = useForm({});
const swal = getCurrentInstance().appContext.config.globalProperties.$swal;

const submit = () => {
    form.post('/admin/birthdays', {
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
            deleteForm.delete(`/admin/birthdays/${id}`, {
                preserveScroll: true,
                onSuccess: () => {
                    swal.fire({
                        icon: 'success',
                        title: 'Запись удалена',
                        timer: 1500,
                        showConfirmButton: false
                    });
                    swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: 'День рождения удален',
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
    editForm.full_name = row.full_name || '';
    editForm.department = row.department || '';
    editForm.birthday = row.birthday || '';
    editDialogVisible.value = true;
};

const update = () => {
    editForm.put(`/admin/birthdays/${editForm.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            editDialogVisible.value = false;
            swal.fire({
                icon: 'success',
                title: 'Запись обновлена',
                timer: 1500,
                showConfirmButton: false
            });
        }
    });
};

const columns = ['full_name', 'department', 'birthday', 'actions'];
const options = computed(() => ({
    headings: {
        full_name: 'ФИО',
        department: 'Подразделение',
        birthday: 'Дата',
        actions: 'Действия'
    },
    sortable: ['full_name', 'birthday'],
    filterable: ['full_name', 'department'],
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
    <Head title="Дни рождения" />
    <AdminLayout>
        <template #title>Дни рождения</template>

        <el-card class="admin-card">
            <template #header>Добавить запись</template>
            <el-form label-position="top" @submit.prevent="submit">
                <el-row :gutter="12">
                    <el-col :xs="24" :sm="12" :md="8">
                        <el-form-item label="ФИО">
                            <el-input v-model="form.full_name" placeholder="ФИО" />
                        </el-form-item>
                    </el-col>
                    <el-col :xs="24" :sm="12" :md="8">
                        <el-form-item label="Подразделение">
                            <el-input v-model="form.department" placeholder="Подразделение" />
                        </el-form-item>
                    </el-col>
                    <el-col :xs="24" :sm="12" :md="8">
                        <el-form-item label="Дата рождения">
                            <el-date-picker
                                v-model="form.birthday"
                                type="date"
                                value-format="YYYY-MM-DD"
                                placeholder="Выберите дату"
                                class="w-100"
                            />
                        </el-form-item>
                    </el-col>
                </el-row>
                <el-button type="primary" :loading="form.processing" @click="submit">Добавить</el-button>
            </el-form>
        </el-card>

        <el-card class="admin-card">
            <template #header>Список дней рождения</template>
            <v-client-table :data="birthdays" :columns="columns" :options="options">
                <template #actions="{ row }">
                    <el-button size="small" @click="openEdit(row)">Редактировать</el-button>
                    <el-button type="danger" size="small" @click="confirmRemove(row.id)">Удалить</el-button>
                </template>
            </v-client-table>
        </el-card>

        <el-dialog v-model="editDialogVisible" title="Редактировать запись" width="560px">
            <el-form label-position="top">
                <el-row :gutter="12">
                    <el-col :xs="24" :sm="12">
                        <el-form-item label="ФИО">
                            <el-input v-model="editForm.full_name" />
                        </el-form-item>
                    </el-col>
                    <el-col :xs="24" :sm="12">
                        <el-form-item label="Подразделение">
                            <el-input v-model="editForm.department" />
                        </el-form-item>
                    </el-col>
                    <el-col :xs="24" :sm="12">
                        <el-form-item label="Дата рождения">
                            <el-date-picker
                                v-model="editForm.birthday"
                                type="date"
                                value-format="YYYY-MM-DD"
                                placeholder="Выберите дату"
                                class="w-100"
                            />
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
