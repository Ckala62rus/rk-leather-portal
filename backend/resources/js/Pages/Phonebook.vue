<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '../components/Layout/AppLayout.vue';
import { computed, ref } from 'vue';

const props = defineProps({
    items: {
        type: Array,
        default: () => []
    }
});

const searchTerm = ref('');

const filteredItems = computed(() => {
    const q = searchTerm.value.trim().toLowerCase();
    if (!q) return props.items;
    return props.items.filter((row) => {
        const haystack = [
            row.full_name,
            row.position,
            row.company_name,
            row.phone,
            row.mobile,
            row.email
        ]
            .filter(Boolean)
            .join(' ')
            .toLowerCase();
        return haystack.includes(q);
    });
});
</script>

<template>
    <Head title="Телефонный справочник" />
    <AppLayout>
        <div class="container">
            <div class="content-wrapper">
                <div class="content-inner">
                    <div class="section-header">
                        <h2 class="section-title">
                            <span class="section-title-icon">
                                <i class="bi bi-telephone"></i>
                            </span>
                            Телефонный справочник
                        </h2>
                        <div class="section-actions">
                            <Link href="/phonebook-group" class="btn-outline">
                                Групповые номера
                            </Link>
                        </div>
                    </div>

                    <div class="search-bar">
                        <label class="search-label" for="phonebook-search">Поиск:</label>
                        <input
                            id="phonebook-search"
                            v-model="searchTerm"
                            type="text"
                            placeholder="ФИО, телефон, email, компания..."
                        />
                    </div>

                    <div v-if="filteredItems.length === 0" class="empty-state">
                        {{ searchTerm.trim() ? 'Ничего не найдено.' : 'Пока нет записей в телефонной книге.' }}
                    </div>
                    <div v-else class="phonebook-table-wrapper">
                        <table class="phonebook-table">
                            <thead>
                                <tr>
                                    <th>ФИО</th>
                                    <th>Должность</th>
                                    <th>Компания</th>
                                    <th>Телефон</th>
                                    <th>Моб. телефон</th>
                                    <th>Email</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="row in filteredItems" :key="row.id">
                                    <td class="cell-name">{{ row.full_name || '—' }}</td>
                                    <td class="cell-muted">{{ row.position || '—' }}</td>
                                    <td class="cell-muted">{{ row.company_name || '—' }}</td>
                                    <td class="cell-muted">{{ row.phone || '—' }}</td>
                                    <td class="cell-muted">{{ row.mobile || '—' }}</td>
                                    <td class="cell-muted">{{ row.email || '—' }}</td>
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
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.search-label {
    font-size: 0.9rem;
    color: var(--text-medium);
}

.search-bar input {
    width: 100%;
    max-width: 400px;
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

.phonebook-table-wrapper {
    overflow-x: auto;
}

.phonebook-table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    border: 1px solid var(--border-color);
    border-radius: 12px;
    overflow: hidden;
}

.phonebook-table thead {
    background: #f9fafb;
}

.phonebook-table th,
.phonebook-table td {
    padding: 12px 16px;
    text-align: left;
    border-bottom: 1px solid var(--border-color);
    vertical-align: top;
}

.phonebook-table th {
    font-size: 0.8rem;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--text-muted);
}

.phonebook-table tbody tr:last-child td {
    border-bottom: none;
}

.cell-name {
    font-weight: 600;
}

.cell-muted {
    color: var(--text-muted);
    font-size: 0.88rem;
}

.empty-state {
    color: var(--text-muted);
    font-size: 0.9rem;
}
</style>
