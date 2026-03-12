<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '../components/Layout/AppLayout.vue';
import { computed, ref } from 'vue';

const props = defineProps({
    groups: {
        type: Array,
        default: () => []
    }
});

const searchTerm = ref('');

const formatMembers = (members) => {
    if (!members || !members.length) return [];
    return members.map((m) => `${m.position || '—'}(${m.phone || '—'})`);
};

const filteredGroups = computed(() => {
    const query = searchTerm.value.trim().toLowerCase();
    if (!query) return props.groups;

    return props.groups.filter((group) => {
        const membersStr = (group.members || []).map((m) => `${m.position || ''} ${m.phone || ''}`).join(' ');
        const haystack = [
            group.name,
            group.phone,
            group.description,
            group.company?.name,
            membersStr
        ]
            .filter(Boolean)
            .join(' ')
            .toLowerCase();
        return haystack.includes(query);
    });
});
</script>

<template>
    <Head title="Групповые номера" />
    <AppLayout>
        <div class="container">
            <div class="content-wrapper">
                <div class="content-inner">
                    <div class="section-header">
                        <h2 class="section-title">
                            <span class="section-title-icon">
                                <i class="bi bi-people"></i>
                            </span>
                            Групповые номера
                        </h2>
                        <div class="section-actions">
                            <Link href="/phonebook" class="btn-outline">
                                Индивидуальные номера
                            </Link>
                        </div>
                    </div>

                    <div class="search-bar">
                        <input v-model="searchTerm" type="text" placeholder="Поиск по групповым номерам..." />
                    </div>

                    <div v-if="filteredGroups.length === 0" class="empty-state">
                        Пока нет групповых номеров.
                    </div>
                    <div v-else class="group-table-wrapper">
                        <table class="group-table">
                            <thead>
                                <tr>
                                    <th>Номер телефона</th>
                                    <th>Название</th>
                                    <th>Организация</th>
                                    <th>Участники</th>
                                    <th>Описание</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="group in filteredGroups" :key="group.id">
                                    <td class="cell-phone">{{ group.phone || '—' }}</td>
                                    <td class="cell-title">{{ group.name }}</td>
                                    <td class="cell-company">{{ group.company?.name || '—' }}</td>
                                    <td class="cell-members">
                                        <span v-if="!formatMembers(group.members).length">—</span>
                                        <div v-else class="members-list">
                                            <span v-for="(m, i) in formatMembers(group.members)" :key="i" class="member-line">{{ m }}</span>
                                        </div>
                                    </td>
                                    <td class="cell-desc">{{ group.description || '—' }}</td>
                                </tr>
                            </tbody>
                        </table>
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

.section-actions {
    display: flex;
    align-items: center;
    gap: 10px;
}

.btn-outline {
    border: 1px solid var(--border-color);
    padding: 8px 12px;
    border-radius: 8px;
    text-decoration: none;
    color: var(--text-medium);
    font-size: 0.85rem;
    transition: all var(--transition-fast);
}

.btn-outline:hover {
    border-color: var(--primary-color);
    color: var(--primary-color);
}

.search-bar {
    margin-bottom: 16px;
}

.search-bar input {
    width: 100%;
    border: 1px solid var(--border-color);
    border-radius: 10px;
    padding: 10px 14px;
    font-size: 0.9rem;
    transition: border-color var(--transition-fast), box-shadow var(--transition-fast);
}

.search-bar input:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(124, 45, 54, 0.12);
}

.group-table-wrapper {
    overflow-x: auto;
}

.group-table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    border: 1px solid var(--border-color);
    border-radius: 12px;
    overflow: hidden;
}

.group-table thead {
    background: #f9fafb;
}

.group-table th,
.group-table td {
    padding: 12px 16px;
    text-align: left;
    border-bottom: 1px solid var(--border-color);
    vertical-align: top;
}

.group-table th {
    font-size: 0.8rem;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--text-muted);
}

.group-table tr:last-child td {
    border-bottom: none;
}

.cell-title {
    font-weight: 600;
}

.cell-phone {
    color: var(--text-medium);
    white-space: nowrap;
}

.cell-company {
    color: var(--text-medium);
}

.cell-members {
    color: var(--text-medium);
    font-size: 0.9rem;
}
.cell-members .members-list {
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.cell-members .member-line {
    display: block;
}

.cell-desc {
    color: var(--text-muted);
}

.empty-state {
    color: var(--text-muted);
    font-size: 0.9rem;
}
</style>
