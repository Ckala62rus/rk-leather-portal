<template>
    <AppLayout>
        <div class="container">
            <div class="content-wrapper">
                <div class="content-inner">
                    <div class="news-detail">
                        <div class="news-header">
                            <div class="news-badges">
                                <span v-if="isNew" class="news-badge">NEW</span>
                                <span v-if="news.category" class="news-badge category">
                                    {{ news.category.name }}
                                </span>
                            </div>
                            <h1 class="news-title">{{ news.title }}</h1>
                            <div class="news-meta">
                                <span><i class="bi bi-calendar3 me-1"></i>{{ formatDate(news.created_at) }}</span>
                                <span><i class="bi bi-clock me-1"></i>{{ formatTime(news.created_at) }}</span>
                                <span v-if="news.views_count"><i class="bi bi-eye me-1"></i>{{ news.views_count }} просмотров</span>
                                <span v-if="news.author"><i class="bi bi-person me-1"></i>{{ news.author.name }}</span>
                            </div>
                        </div>
                        
                        <div class="news-content" v-html="news.content"></div>
                        
                        <div class="news-footer">
                            <Link href="/news" class="btn-back">
                                <i class="bi bi-arrow-left"></i>
                                Вернуться к списку новостей
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import AppLayout from '@/components/Layout/AppLayout.vue';

defineProps({
    news: {
        type: Object,
        required: true
    },
    isNew: {
        type: Boolean,
        default: false
    }
});

const formatDate = (date) => {
    return new Date(date).toLocaleDateString('ru-RU', {
        day: 'numeric',
        month: 'long',
        year: 'numeric'
    });
};

const formatTime = (date) => {
    return new Date(date).toLocaleTimeString('ru-RU', {
        hour: '2-digit',
        minute: '2-digit'
    });
};
</script>

<style scoped>
.news-detail {
    max-width: 900px;
    margin: 0 auto;
}

.news-header {
    margin-bottom: 32px;
    padding-bottom: 24px;
    border-bottom: 2px solid var(--border-color);
}

.news-badges {
    display: flex;
    gap: 8px;
    margin-bottom: 16px;
}

.news-badge {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: white;
    font-size: 0.65rem;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 4px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.news-badge.category {
    background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
}

.news-title {
    color: var(--primary-color);
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 16px;
    line-height: 1.3;
}

.news-meta {
    display: flex;
    align-items: center;
    gap: 20px;
    font-size: 0.875rem;
    color: var(--text-muted);
}

.news-content {
    font-size: 1rem;
    line-height: 1.8;
    color: var(--text-dark);
    margin-bottom: 40px;
}

.news-footer {
    padding-top: 24px;
    border-top: 1px solid var(--border-color);
}

.btn-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    background: transparent;
    border: 2px solid var(--border-color);
    color: var(--text-medium);
    font-weight: 500;
    font-size: 0.9rem;
    border-radius: 8px;
    text-decoration: none;
    transition: all 0.15s ease;
}

.btn-back:hover {
    border-color: var(--primary-color);
    color: var(--primary-color);
}
</style>
