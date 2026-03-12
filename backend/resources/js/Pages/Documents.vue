<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '../components/Layout/AppLayout.vue';

defineProps({
    departments: {
        type: Array,
        default: () => []
    },
    documents: {
        type: Array,
        default: () => []
    },
    selectedDepartmentId: {
        type: [String, Number],
        default: null
    }
});
</script>

<template>
    <Head title="Документы" />
    <AppLayout>
        <div class="container">
            <div class="content-wrapper">
                <div class="content-inner">
                    <div class="section-header">
                        <h2 class="section-title">
                            <span class="section-title-icon">
                                <i class="bi bi-folder2-open"></i>
                            </span>
                            Документы
                        </h2>
                    </div>

                    <div class="row">
                        <div class="col-lg-4">
                            <div class="panel">
                                <div class="panel-title">Отделы</div>
                                <div class="list-group">
                                    <Link
                                        v-for="dept in departments"
                                        :key="dept.id"
                                        class="list-group-item list-group-item-action"
                                        :class="{ active: Number(selectedDepartmentId) === dept.id }"
                                        :href="`/documents?department=${dept.id}`"
                                    >
                                        {{ dept.name }}
                                    </Link>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-8">
                            <div class="panel">
                                <div class="panel-title">Файлы и папки</div>
                                <div v-if="documents.length === 0" class="empty-state">
                                    Пока нет документов.
                                </div>
                                <div v-else class="doc-list">
                                    <div v-for="doc in documents" :key="doc.id" class="doc-card">
                                        <div class="doc-name">
                                            <i :class="doc.type === 'folder' ? 'bi bi-folder-fill' : 'bi bi-file-earmark-text'"></i>
                                            {{ doc.name }}
                                        </div>
                                        <div class="doc-meta">{{ doc.description }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="doc-actions">
                                <Link href="/documents/files" class="btn-link">
                                    Перейти к файлам <i class="bi bi-arrow-right"></i>
                                </Link>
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

.section-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 24px;
    padding-bottom: 16px;
    border-bottom: 1px solid var(--border-color);
}

.section-title {
    color: var(--primary-color);
    font-size: 1.5rem;
    font-weight: 700;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.section-title-icon {
    width: 36px;
    height: 36px;
    background: rgba(124, 45, 54, 0.1);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--primary-color);
}

.panel {
    background: #fff;
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 16px;
    box-shadow: var(--shadow-sm);
}

.panel-title {
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 12px;
}

.list-group-item {
    border: none;
    border-radius: 8px;
    margin-bottom: 6px;
    color: var(--text-medium);
    font-size: 0.9rem;
}

.list-group-item.active {
    background: rgba(124, 45, 54, 0.1);
    color: var(--primary-color);
    border: none;
}

.doc-list {
    display: grid;
    gap: 12px;
}

.doc-card {
    padding: 12px;
    border-radius: 10px;
    background: #fafafa;
    border: 1px solid var(--border-color);
}

.doc-name {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
}

.doc-meta {
    font-size: 0.85rem;
    color: var(--text-muted);
    margin-top: 4px;
}

.empty-state {
    color: var(--text-muted);
    font-size: 0.9rem;
}

.doc-actions {
    margin-top: 12px;
}

.btn-link {
    color: var(--primary-color);
    text-decoration: none;
    font-weight: 500;
}
</style>
