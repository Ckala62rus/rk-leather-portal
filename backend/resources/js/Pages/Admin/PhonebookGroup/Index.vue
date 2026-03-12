<script setup>
import { Head, useForm } from '@inertiajs/vue3';
import { computed, getCurrentInstance, ref } from 'vue';
import AdminLayout from '../../../components/Layout/AdminLayout.vue';

const props = defineProps({
    groups: { type: Array, default: () => [] },
    companies: { type: Array, default: () => [] },
    phonebookItems: { type: Array, default: () => [] }
});

const form = useForm({
    name: '',
    phone: '',
    description: '',
    sort_order: 0,
    company_id: '',
    member_ids: []
});

const editDialogVisible = ref(false);
const editForm = useForm({
    id: null,
    name: '',
    phone: '',
    description: '',
    sort_order: 0,
    company_id: '',
    member_ids: []
});

const deleteForm = useForm({});
const swal = getCurrentInstance().appContext.config.globalProperties.$swal;

const phonebookByCompany = computed(() => {
    const by = {};
    props.phonebookItems.forEach((p) => {
        const cid = p.company_id || 'none';
        if (!by[cid]) by[cid] = [];
        by[cid].push(p);
    });
    return by;
});

const formMembersOptions = computed(() => {
    const cid = form.company_id ? parseInt(form.company_id, 10) : null;
    if (!cid) return props.phonebookItems;
    return props.phonebookItems.filter((p) => p.company_id === cid) || [];
});

const editMembersOptions = computed(() => {
    const cid = editForm.company_id ? parseInt(editForm.company_id, 10) : null;
    if (!cid) return props.phonebookItems;
    return props.phonebookItems.filter((p) => p.company_id === cid) || [];
});

const submit = () => {
    form.post('/admin/phonebook-groups', {
        preserveScroll: true,
        onSuccess: () => form.reset()
    });
};

const confirmRemove = (id) => {
    swal({
        title: 'Удалить группу?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Удалить',
        cancelButtonText: 'Отмена'
    }).then((result) => {
        if (result.isConfirmed) {
            deleteForm.delete(`/admin/phonebook-groups/${id}`, {
                preserveScroll: true,
                onSuccess: () => {
                    swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: 'Группа удалена успешно',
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
    editForm.clearErrors();
    editForm.id = row.id;
    editForm.name = row.name ?? '';
    editForm.phone = row.phone ?? '';
    editForm.description = row.description ?? '';
    editForm.sort_order = row.sort_order ?? 0;
    editForm.company_id = row.company_id ?? '';
    editForm.member_ids = row.member_ids ? [...row.member_ids] : [];
    editDialogVisible.value = true;
};

const submitEdit = () => {
    if (!editForm.id) return;
    editForm.put(`/admin/phonebook-groups/${editForm.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            editDialogVisible.value = false;
            swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: 'Группа обновлена',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true
            });
        }
    });
};

const formatMembers = (members) => {
    if (!members || !members.length) return [];
    return members.map((m) => `${m.position || '—'}(${m.phone || '—'})`);
};

const columns = ['name', 'phone', 'company', 'members', 'description', 'sort_order', 'actions'];
const options = computed(() => ({
    headings: {
        name: 'Название',
        phone: 'Номер телефона',
        company: 'Организация',
        members: 'Участники',
        description: 'Описание',
        sort_order: 'Сортировка',
        actions: 'Действия'
    },
    sortable: ['name', 'sort_order'],
    filterable: ['name', 'phone', 'description'],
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
    <Head title="Групповые номера" />
    <AdminLayout>
        <template #title>Групповые номера</template>

        <el-card class="admin-card">
            <template #header>Добавить группу</template>
            <el-form label-position="top" @submit.prevent="submit">
                <el-row :gutter="12">
                    <el-col :xs="24" :sm="12" :md="6">
                        <el-form-item label="Название группы">
                            <el-input v-model="form.name" placeholder="Название группы" />
                        </el-form-item>
                    </el-col>
                    <el-col :xs="24" :sm="12" :md="6">
                        <el-form-item label="Номер">
                            <el-input v-model="form.phone" placeholder="Номер" />
                        </el-form-item>
                    </el-col>
                    <el-col :xs="24" :sm="12" :md="6">
                        <el-form-item label="Организация">
                            <el-select v-model="form.company_id" placeholder="Выберите" clearable style="width: 100%;">
                                <el-option v-for="c in companies" :key="c.id" :label="c.name" :value="c.id" />
                            </el-select>
                        </el-form-item>
                    </el-col>
                    <el-col :xs="24" :sm="12" :md="6">
                        <el-form-item label="Сортировка">
                            <el-input-number v-model="form.sort_order" :min="0" />
                        </el-form-item>
                    </el-col>
                    <el-col :xs="24">
                        <el-form-item label="Участники (переадресация на)">
                            <el-select
                                v-model="form.member_ids"
                                multiple
                                filterable
                                placeholder="Выберите участников"
                                style="width: 100%;"
                            >
                                <el-option
                                    v-for="p in formMembersOptions"
                                    :key="p.id"
                                    :label="`${p.full_name} (${p.position || '—'}, ${p.phone || '—'})`"
                                    :value="p.id"
                                />
                            </el-select>
                            <p class="form-hint">При звонке на групповой номер звонок переадресуется на выбранных участников</p>
                        </el-form-item>
                    </el-col>
                    <el-col :xs="24">
                        <el-form-item label="Описание">
                            <el-input v-model="form.description" placeholder="Описание" type="textarea" :rows="2" />
                        </el-form-item>
                    </el-col>
                </el-row>
                <el-button type="primary" :loading="form.processing" @click="submit">Добавить</el-button>
            </el-form>
        </el-card>

        <el-card class="admin-card">
            <template #header>Список групп</template>
            <v-client-table :data="groups" :columns="columns" :options="options">
                <template #company="{ row }">
                    {{ row.company?.name || '—' }}
                </template>
                <template #members="{ row }">
                    <span v-if="!row.members?.length">—</span>
                    <div v-else class="members-list">
                        <span v-for="(m, i) in formatMembers(row.members)" :key="i" class="member-line">{{ m }}</span>
                    </div>
                </template>
                <template #actions="{ row }">
                    <el-button size="small" @click="openEdit(row)">Редактировать</el-button>
                    <el-button type="danger" size="small" @click="confirmRemove(row.id)">Удалить</el-button>
                </template>
            </v-client-table>
        </el-card>

        <el-dialog v-model="editDialogVisible" title="Редактировать группу" width="560px">
            <el-form label-position="top" @submit.prevent="submitEdit">
                <el-form-item label="Название группы" :error="editForm.errors.name">
                    <el-input v-model="editForm.name" placeholder="Название группы" />
                </el-form-item>
                <el-form-item label="Номер" :error="editForm.errors.phone">
                    <el-input v-model="editForm.phone" placeholder="Номер" />
                </el-form-item>
                <el-form-item label="Организация">
                    <el-select v-model="editForm.company_id" placeholder="Выберите" clearable style="width: 100%;">
                        <el-option v-for="c in companies" :key="c.id" :label="c.name" :value="c.id" />
                    </el-select>
                </el-form-item>
                <el-form-item label="Участники">
                    <el-select
                        v-model="editForm.member_ids"
                        multiple
                        filterable
                        placeholder="Выберите участников"
                        style="width: 100%;"
                    >
                        <el-option
                            v-for="p in editMembersOptions"
                            :key="p.id"
                            :label="`${p.full_name} (${p.position || '—'}, ${p.phone || '—'})`"
                            :value="p.id"
                        />
                    </el-select>
                </el-form-item>
                <el-form-item label="Описание" :error="editForm.errors.description">
                    <el-input v-model="editForm.description" placeholder="Описание" type="textarea" :rows="2" />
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
.admin-card {
    margin-bottom: 16px;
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

.w-100 {
    width: 100%;
}

.form-hint {
    font-size: 0.8rem;
    color: #909399;
    margin-top: 4px;
}

.members-list {
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.member-line {
    display: block;
}
</style>
