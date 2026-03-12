<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { getCurrentInstance, ref } from 'vue';
import AdminLayout from '../../../components/Layout/AdminLayout.vue';

const props = defineProps({
    users: {
        type: Array,
        default: () => []
    },
    departments: {
        type: Array,
        default: () => []
    }
});

const editDialogVisible = ref(false);
const editForm = useForm({
    id: null,
    name: '',
    department_id: null
});

const swal = getCurrentInstance().appContext.config.globalProperties.$swal;

const openEdit = (user) => {
    editForm.clearErrors();
    editForm.id = user.id;
    editForm.name = user.name;
    editForm.department_id = user.department_id ?? null;
    editDialogVisible.value = true;
};

const submitEdit = () => {
    if (!editForm.id) return;
    editForm.put(`/admin/users/${editForm.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            editDialogVisible.value = false;
            swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'Отдел пользователя обновлён',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
        }
    });
};

const rolesLabel = (user) => {
    if (!user.roles?.length) return '—';
    return user.roles.map((r) => r.name).join(', ');
};
</script>

<template>
    <Head title="Пользователи" />
    <AdminLayout>
        <template #title>Пользователи</template>

        <el-card class="admin-card">
            <template #header>
                <div>
                    <span>Список пользователей</span>
                    <p class="card-hint">Назначьте пользователю подразделение — он сможет управлять документами только этого подразделения. Администратор видит все отделы.</p>
                </div>
            </template>

            <el-table :data="users" stripe style="width: 100%">
                <el-table-column prop="name" label="Имя" min-width="160" />
                <el-table-column prop="email" label="Email" min-width="200" />
                <el-table-column label="Роли" min-width="180">
                    <template #default="{ row }">
                        {{ rolesLabel(row) }}
                    </template>
                </el-table-column>
                <el-table-column label="Подразделение" min-width="200">
                    <template #default="{ row }">
                        {{ row.department?.name ?? '—' }}
                    </template>
                </el-table-column>
                <el-table-column label="Действия" width="160" fixed="right">
                    <template #default="{ row }">
                        <el-button size="small" type="primary" @click="openEdit(row)">
                            Назначить отдел
                        </el-button>
                    </template>
                </el-table-column>
            </el-table>

            <div v-if="!users.length" class="admin-empty">Пользователей пока нет</div>
        </el-card>

        <el-dialog
            v-model="editDialogVisible"
            title="Назначить подразделение"
            width="440px"
            destroy-on-close
        >
            <p class="edit-user-name">
                <strong>{{ editForm.name }}</strong>
            </p>
            <el-form label-position="top" @submit.prevent="submitEdit">
                <el-form-item label="Подразделение" :error="editForm.errors.department_id">
                    <el-select
                        v-model="editForm.department_id"
                        placeholder="Без привязки (только админ видит все документы)"
                        clearable
                        class="w-100"
                    >
                        <el-option
                            v-for="d in departments"
                            :key="d.id"
                            :label="d.name"
                            :value="d.id"
                        />
                    </el-select>
                    <div class="form-hint">Если выбрано — пользователь сможет просматривать и управлять документами только этого подразделения.</div>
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

.card-hint {
    margin: 8px 0 0;
    font-size: 0.85rem;
    color: #6b7280;
    font-weight: normal;
}

.edit-user-name {
    margin-bottom: 16px;
    font-size: 1rem;
}

.form-hint {
    font-size: 0.8rem;
    color: #909399;
    margin-top: 4px;
}

.w-100 {
    width: 100%;
}

.admin-empty {
    padding: 24px;
    text-align: center;
    color: #9ca3af;
}
</style>
