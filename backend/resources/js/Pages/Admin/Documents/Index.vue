<script setup>
import { Head, Link, router, useForm, usePage } from '@inertiajs/vue3';
import { computed, getCurrentInstance, ref } from 'vue';
import AdminLayout from '../../../components/Layout/AdminLayout.vue';

const props = defineProps({
    departments: {
        type: Array,
        default: () => []
    },
    documents: {
        type: Array,
        default: () => []
    },
    allDocuments: {
        type: Array,
        default: () => []
    },
    folderTree: {
        type: Array,
        default: () => []
    },
    selectedDepartmentId: {
        type: [String, Number],
        default: null
    },
    showAllDepartments: {
        type: Boolean,
        default: false
    },
    parentId: {
        type: [String, Number],
        default: null
    }
});

const page = usePage();
const isAdmin = computed(() => {
    const roles = page.props.auth?.user?.roles;
    return Array.isArray(roles) && roles.some((r) => r.slug === 'laravel-administrator');
});

const currentUserDepartmentId = computed(() => page.props.currentUserDepartmentId || null);

// При просмотре «всех» подразделений — пусто; иначе выбранный отдел или отдел пользователя
const initialDepartment = props.showAllDepartments
    ? ''
    : (props.selectedDepartmentId && props.selectedDepartmentId !== 'all'
        ? Number(props.selectedDepartmentId)
        : (currentUserDepartmentId.value ? Number(currentUserDepartmentId.value) : ''));
const initialParent = props.parentId ? Number(props.parentId) : null;

const form = useForm({
    department_id: initialDepartment,
    parent_id: initialParent,
    type: 'folder',
    name: '',
    file: null
});

const deleteForm = useForm({});
const departmentLoading = ref(false);

const changeDepartment = () => {
    form.parent_id = null;
    departmentLoading.value = true;
    // Сброс выбора (пусто) = показывать все подразделения для админа
    const department = form.department_id !== null && form.department_id !== '' ? form.department_id : 'all';
    router.get('/admin/documents', {
        department,
        parent: null
    }, {
        preserveState: true,
        preserveScroll: true,
        onFinish: () => { departmentLoading.value = false; }
    });
};

const handleFile = (event) => {
    form.file = event.raw || event.target?.files?.[0] || null;
};

const handleFileRemove = () => {
    form.file = null;
};

const swal = getCurrentInstance().appContext.config.globalProperties.$swal;
const searchTerm = ref('');

const filteredDocuments = computed(() => {
    if (!searchTerm.value) return props.documents;
    const query = searchTerm.value.toLowerCase();
    const source = props.allDocuments.length ? props.allDocuments : props.documents;
    return source.filter((doc) => doc.name.toLowerCase().includes(query));
});

const confirmRemove = (doc) => {
    swal({
        title: 'Удалить документ?',
        text: doc.type === 'folder' ? 'Будут удалены вложенные файлы.' : 'Действие нельзя отменить.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Удалить',
        cancelButtonText: 'Отмена'
    }).then((result) => {
        if (result.isConfirmed) {
            deleteForm.delete(`/admin/documents/${doc.id}`, {
                preserveScroll: true,
                onSuccess: () => {
                    swal.fire({
                        icon: 'success',
                        title: 'Документ удален',
                        timer: 1500,
                        showConfirmButton: false
                    });
                    swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: 'Файл удален успешно',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true
                    });
                }
            });
        }
    });
};

const submit = () => {
    form.post('/admin/documents', {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => form.reset('name', 'file')
    });
};

const getFileIcon = (doc) => {
    if (doc.type === 'folder') return 'bi-folder-fill';
    const ext = doc.file?.extension?.toLowerCase() || '';
    if (['pdf'].includes(ext)) return 'bi-filetype-pdf';
    if (['doc', 'docx'].includes(ext)) return 'bi-filetype-doc';
    if (['xls', 'xlsx'].includes(ext)) return 'bi-filetype-xls';
    if (['ppt', 'pptx'].includes(ext)) return 'bi-filetype-ppt';
    if (['zip', 'rar'].includes(ext)) return 'bi-filetype-zip';
    if (['jpg', 'jpeg'].includes(ext)) return 'bi-filetype-jpg';
    if (['png'].includes(ext)) return 'bi-filetype-png';
    if (['mp4', 'mov', 'avi'].includes(ext)) return 'bi-camera-video';
    return 'bi-file-earmark-text';
};

const resolveDepartmentId = (doc) => props.selectedDepartmentId || doc.department_id || '';
</script>

<template>
    <Head title="Документы" />
    <AdminLayout>
        <template #title>Документы</template>

        <div class="admin-panel">
            <div class="admin-panel-header">Добавить папку или файл</div>
            <el-form label-position="top" @submit.prevent="submit" class="admin-form">
                <el-form-item label="Подразделение">
                    <el-select
                        v-model="form.department_id"
                        placeholder="Выберите подразделение (очистите — показать все)"
                        class="w-100"
                        :disabled="!isAdmin || departmentLoading"
                        clearable
                        @change="changeDepartment"
                    >
                        <el-option v-for="dept in departments" :key="dept.id" :label="dept.name" :value="dept.id" />
                    </el-select>
                    <div v-if="isAdmin" class="form-hint">Администратор может выбрать любое подразделение для добавления файла или папки.</div>
                </el-form-item>
                <el-form-item label="Папка">
                    <el-tree-select
                        v-model="form.parent_id"
                        :data="folderTree"
                        :props="{ label: 'label', children: 'children', value: 'id' }"
                        clearable
                        class="w-100"
                        placeholder="Корень"
                    />
                </el-form-item>
                <el-form-item label="Тип">
                    <el-radio-group v-model="form.type">
                        <el-radio-button label="folder">Папка</el-radio-button>
                        <el-radio-button label="file">Файл</el-radio-button>
                    </el-radio-group>
                </el-form-item>
                <el-form-item label="Название">
                    <el-input v-model="form.name" placeholder="Название" />
                </el-form-item>
                <el-form-item v-if="form.type === 'file'" label="Файл">
                    <el-upload
                        drag
                        :auto-upload="false"
                        :show-file-list="true"
                        :limit="1"
                        :on-change="handleFile"
                        :on-remove="handleFileRemove"
                    >
                        <div class="el-upload__text">Перетащите файл сюда или нажмите для выбора</div>
                    </el-upload>
                </el-form-item>
                <el-button type="primary" class="submit-button" :loading="form.processing" :disabled="!form.department_id" @click="submit">
                    Добавить
                </el-button>
            </el-form>
        </div>

        <div class="admin-panel">
            <div class="admin-panel-header">
                <div class="panel-title">Список документов</div>
                <div class="panel-actions">
                    <el-input v-model="searchTerm" placeholder="Поиск..." size="small" class="search-input" />
                    <Link v-if="parentId" :href="`/admin/documents?department=${selectedDepartmentId}`" class="btn-outline">
                        ← В корень
                    </Link>
                </div>
            </div>
            <div class="documents-grid">
                <div v-if="departmentLoading" class="documents-grid-loading">
                    <i class="bi bi-arrow-repeat documents-grid-spinner"></i>
                    <span>Загрузка документов…</span>
                </div>
                <template v-else>
                    <div v-for="doc in filteredDocuments" :key="doc.id" class="document-card">
                        <div class="document-icon">
                            <i :class="`bi ${getFileIcon(doc)}`"></i>
                        </div>
                        <div class="document-info">
                            <div class="document-name">{{ doc.name }}</div>
                            <div class="document-meta">
                                {{ doc.type === 'folder' ? 'Папка' : (doc.file?.extension || 'Файл') }}
                                <span v-if="doc.department_name" class="document-department"> · {{ doc.department_name }}</span>
                            </div>
                        </div>
                        <div class="document-actions">
                            <Link
                                v-if="doc.type === 'folder'"
                                :href="`/admin/documents?department=${resolveDepartmentId(doc)}&parent=${doc.id}`"
                                class="btn-outline"
                            >
                                Открыть
                            </Link>
                            <a v-else-if="doc.file?.url" :href="doc.file.url" class="btn-outline" target="_blank">
                                Скачать
                            </a>
                            <button class="btn-outline danger" type="button" @click="confirmRemove(doc)">
                                Удалить
                            </button>
                        </div>
                    </div>
                    <div v-if="filteredDocuments.length === 0" class="admin-empty">Документов пока нет</div>
                </template>
            </div>
        </div>
    </AdminLayout>
</template>

<style scoped>
.admin-panel {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    margin-bottom: 16px;
}

.admin-panel-header {
    padding: 16px;
    border-bottom: 1px solid #e5e7eb;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.admin-form {
    padding: 16px;
    display: grid;
    gap: 12px;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    align-items: start;
}

.admin-form .submit-button {
    justify-self: end;
    margin-top: 22px;
}

@media (max-width: 1280px) {
    .admin-form {
        grid-template-columns: repeat(2, minmax(220px, 1fr));
    }

    .admin-form .submit-button {
        grid-column: 1 / -1;
        justify-self: flex-start;
        margin-top: 0;
    }
}

@media (max-width: 900px) {
    .admin-form {
        grid-template-columns: 1fr;
    }
}

.form-control {
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 10px 12px;
}

.btn-primary {
    background: #7c2d36;
    color: #fff;
    border-radius: 8px;
    padding: 10px 16px;
    border: none;
}

.w-100 {
    width: 100%;
}

.btn-outline {
    border: 1px solid #e5e7eb;
    padding: 6px 12px;
    border-radius: 8px;
    text-decoration: none;
    color: #374151;
    font-size: 0.8rem;
}

.btn-outline.danger {
    color: #dc2626;
    border-color: rgba(220, 38, 38, 0.3);
    background: rgba(220, 38, 38, 0.06);
}

.documents-grid {
    padding: 16px;
    display: grid;
    gap: 12px;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
}

.document-card {
    display: flex;
    align-items: center;
    gap: 12px;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    padding: 12px;
    background: #f9fafb;
}

.document-icon {
    width: 34px;
    height: 34px;
    border-radius: 8px;
    background: transparent;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #b45309;
    font-size: 1.1rem;
}

.document-info {
    flex: 1;
}

.document-name {
    font-weight: 600;
}

.document-meta {
    font-size: 0.8rem;
    color: #9ca3af;
}

.document-department {
    color: #6b7280;
    font-weight: 500;
}

.document-actions {
    display: flex;
    gap: 8px;
    align-items: center;
}

.admin-empty {
    padding: 16px;
    color: #9ca3af;
}

.search-input {
    max-width: 220px;
}

.form-hint {
    font-size: 0.8rem;
    color: #6b7280;
    margin-top: 4px;
}

.documents-grid-loading {
    grid-column: 1 / -1;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    padding: 48px 16px;
    color: #6b7280;
    font-size: 0.95rem;
}

.documents-grid-spinner {
    font-size: 1.5rem;
    animation: documents-grid-spin 0.8s linear infinite;
}

@keyframes documents-grid-spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

.panel-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
}
</style>
