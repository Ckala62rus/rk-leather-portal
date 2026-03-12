<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '../components/Layout/AppLayout.vue';
import { computed, getCurrentInstance } from 'vue';

const props = defineProps({
    departments: {
        type: Array,
        default: () => []
    },
    selectedDepartment: {
        type: Object,
        default: null
    },
    contacts: {
        type: Array,
        default: () => []
    },
    documents: {
        type: Array,
        default: () => []
    },
    activeTab: {
        type: String,
        default: 'contacts'
    },
    parentId: {
        type: [String, Number],
        default: null
    }
});

const getFileIcon = (document) => {
    if (document.type === 'folder') {
        return 'bi-folder2';
    }

    const ext = document.file?.extension?.toLowerCase() || '';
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

const contactColumns = ['full_name', 'position', 'email', 'phone'];
const contactOptions = computed(() => ({
    headings: {
        full_name: 'Фамилия Имя',
        position: 'Должность',
        email: 'Электронная почта',
        phone: 'Телефон'
    },
    sortable: ['full_name'],
    filterable: false,
    perPage: 10,
    texts: {
        count: 'Показано {from} - {to} из {count}',
        noResults: 'Пока нет контактов',
        loading: 'Загрузка...'
    }
}));

const swal = getCurrentInstance().appContext.config.globalProperties.$swal;

const openDocument = (doc) => {
    if (!doc) return;
    if (doc.type === 'folder') {
        router.get('/contacts', {
            department: props.selectedDepartment?.id || null,
            tab: 'documents',
            parent: doc.id
        }, {
            preserveScroll: true,
            preserveState: true
        });
        return;
    }

    if (!doc.file?.url) {
        swal.fire({
            icon: 'error',
            title: 'Файл недоступен',
            text: 'Ссылка на файл не найдена.'
        });
        return;
    }

    swal.fire({
        title: 'Скачать файл?',
        text: doc.file?.name || doc.name,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Скачать',
        cancelButtonText: 'Отмена'
    }).then((result) => {
        if (result.isConfirmed) {
            window.open(doc.file.url, '_blank');
        }
    });
};
</script>

<template>
    <Head title="Контакты" />
    <AppLayout>
        <div class="container">
            <div class="content-wrapper">
                <div class="content-inner">
                    <div class="row">
                        <div class="col-lg-3 sidebar-left">
                            <div class="department-panel">
                                <div class="department-title">
                                    {{ selectedDepartment ? selectedDepartment.name : 'Отдел не выбран' }}
                                </div>
                                <Link href="/" class="btn-home">
                                    <i class="bi bi-house"></i>
                                    Вернуться на главную
                                </Link>
                                <div class="department-tabs">
                                    <Link
                                        class="department-tab"
                                        :class="{ active: activeTab === 'contacts' }"
                                        :href="`/contacts?department=${selectedDepartment?.id || ''}&tab=contacts`"
                                    >
                                        Контакты
                                    </Link>
                                    <Link
                                        class="department-tab"
                                        :class="{ active: activeTab === 'documents' }"
                                        :href="`/contacts?department=${selectedDepartment?.id || ''}&tab=documents`"
                                    >
                                        Документы
                                    </Link>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-9 content-right">
                            <div v-if="activeTab === 'contacts'" class="panel">
                                <div class="panel-title">
                                    Уважаемые коллеги! По возникающим у Вас вопросам просим обращаться по следующим контактам:
                                </div>

                                <div v-if="contacts.length === 0" class="empty-state">
                                    Пока нет контактов.
                                </div>
                                <v-client-table v-else :data="contacts" :columns="contactColumns" :options="contactOptions">
                                    <template #full_name="{ row }">
                                        <span class="contact-name">{{ row.full_name }}</span>
                                    </template>
                                </v-client-table>
                            </div>

                            <div v-else class="panel">
                                <div class="panel-header">
                                    <div class="panel-title">Документы подразделения</div>
                                    <Link
                                        v-if="parentId"
                                        :href="`/contacts?department=${selectedDepartment?.id}&tab=documents`"
                                        class="panel-back"
                                    >
                                        ← В корень
                                    </Link>
                                </div>
                                <div v-if="documents.length === 0" class="empty-state">
                                    Пока нет документов.
                                </div>
                                <div v-else class="documents-grid">
                                    <div
                                        v-for="doc in documents"
                                        :key="doc.id"
                                        class="document-card"
                                        :class="{ 'is-file': doc.type !== 'folder' }"
                                        role="button"
                                        tabindex="0"
                                        @click="openDocument(doc)"
                                        @keyup.enter="openDocument(doc)"
                                    >
                                        <div class="document-icon">
                                            <i :class="`bi ${getFileIcon(doc)}`"></i>
                                        </div>
                                        <div class="document-info">
                                            <div class="document-name">{{ doc.name }}</div>
                                            <div class="document-meta">
                                                {{ doc.type === 'folder' ? 'Папка' : (doc.file?.extension || 'Файл') }}
                                            </div>
                                        </div>
                                        <div class="document-action">
                                            <i :class="doc.type === 'folder' ? 'bi bi-folder2-open' : 'bi bi-download'"></i>
                                            {{ doc.type === 'folder' ? 'Открыть' : 'Скачать' }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
.content-wrapper {
    background: var(--bg-light);
    border-radius: 16px;
    box-shadow: var(--shadow-lg);
    overflow: hidden;
}

.content-inner {
    padding: 24px;
}

.sidebar-left {
    border-right: 1px solid var(--border-color);
    padding-right: 16px;
}

.department-panel {
    background: #fff;
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 14px;
    box-shadow: var(--shadow-sm);
}

.department-title {
    font-weight: 600;
    color: var(--primary-color);
    margin-bottom: 12px;
}

.btn-home {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 12px;
    font-size: 0.8rem;
    color: var(--primary-color);
    text-decoration: none;
}

.department-tabs {
    display: grid;
    gap: 6px;
}

.department-tab {
    padding: 10px 12px;
    border-radius: 8px;
    text-decoration: none;
    color: var(--text-medium);
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    gap: 8px;
}

.department-tab.active {
    background: rgba(124, 45, 54, 0.1);
    color: var(--primary-color);
}

:deep(.VueTables__search-field),
:deep(.VueTables__search) {
    display: none !important;
}

.content-right {
    padding-left: 16px;
}

.panel {
    background: #fff;
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 16px;
    box-shadow: var(--shadow-sm);
}

.panel-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 12px;
}

.panel-title {
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 12px;
    font-size: 0.95rem;
}

.panel-back {
    font-size: 0.8rem;
    color: var(--primary-color);
    text-decoration: none;
}

.contact-name {
    font-weight: 600;
    color: var(--text-dark);
}

.documents-grid {
    display: grid;
    gap: 12px;
}

.document-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 12px;
    border: 1px solid var(--border-color);
    border-radius: 10px;
    background: #fafafa;
    cursor: pointer;
    transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
}

.document-card:hover {
    border-color: rgba(124, 45, 54, 0.35);
    box-shadow: 0 10px 18px rgba(0, 0, 0, 0.08);
    transform: translateY(-1px);
}

.document-card:focus-visible {
    outline: 2px solid rgba(124, 45, 54, 0.4);
    outline-offset: 2px;
}

.document-icon {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    background: rgba(124, 45, 54, 0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--primary-color);
}

.document-info {
    flex: 1;
}

.document-name {
    font-weight: 600;
}

.document-meta {
    font-size: 0.8rem;
    color: var(--text-muted);
}

.document-action {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: var(--primary-color);
    font-size: 0.85rem;
}

.empty-state {
    color: var(--text-muted);
    font-size: 0.9rem;
}
</style>
