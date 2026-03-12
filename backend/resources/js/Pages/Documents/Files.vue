<script setup>
import { Head } from '@inertiajs/vue3';
import AppLayout from '../../components/Layout/AppLayout.vue';
</script>

<template>
    <Head title="Файлы" />
    <AppLayout>
        <div class="container">
            <div class="content-wrapper">
                <div class="content-inner">
                    <div class="section-header">
                        <h2 class="section-title">
                            <span class="section-title-icon">
                                <i class="bi bi-folder2-open"></i>
                            </span>
                            Файлы
                        </h2>
                    </div>
                    <div class="empty-state">
                        Раздел файлов пока пуст. Здесь будут документы отдела.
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

.empty-state {
    color: var(--text-muted);
    font-size: 0.9rem;
}
</style>
