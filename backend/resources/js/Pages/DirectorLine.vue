<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '../components/Layout/AppLayout.vue';
import { ref } from 'vue';

const form = useForm({
    topic: '',
    message: '',
    name: '',
    phone: '',
    email: '',
});

const loading = ref(false);

const handleSubmit = () => {
    loading.value = true;
    form.post('/director-line', {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
            loading.value = false;
        },
        onError: () => {
            loading.value = false;
        },
    });
};
</script>

<template>
    <Head title="Прямая линия с Генеральным директором" />
    <AppLayout>
        <div class="container">
            <div class="content-wrapper">
                <div class="content-inner">
                    <div class="form-section">
                        <div class="form-header">
                            <div class="form-header-icon">
                                <i class="bi bi-chat-dots-fill"></i>
                            </div>
                            <h1>Прямая линия с Генеральным директором</h1>
                            <p>Отправьте ваше сообщение анонимно. Ваше мнение важно для нас.</p>
                        </div>
                        
                        <div class="anonymous-note">
                            <i class="bi bi-shield-check-fill anonymous-note-icon"></i>
                            <div class="anonymous-note-text">
                                <strong>Анонимность гарантирована:</strong> Ваше сообщение будет обработано конфиденциально. 
                                Вы можете указать свои контактные данные по желанию, но это необязательно.
                            </div>
                        </div>
                        
                        <el-form class="form-card" label-position="top" @submit.prevent="handleSubmit">
                            <el-form-item label="Тема сообщения *">
                                <el-select v-model="form.topic" placeholder="Выберите тему" class="w-100">
                                    <el-option label="Предложение" value="suggestion" />
                                    <el-option label="Жалоба" value="complaint" />
                                    <el-option label="Вопрос" value="question" />
                                    <el-option label="Благодарность" value="thanks" />
                                    <el-option label="Другое" value="other" />
                                </el-select>
                                <div v-if="form.errors.topic" class="error-message">{{ form.errors.topic }}</div>
                            </el-form-item>
                            
                            <el-form-item label="Ваше сообщение *">
                                <el-input
                                    v-model="form.message"
                                    type="textarea"
                                    :rows="6"
                                    placeholder="Опишите ваше сообщение подробно..."
                                    maxlength="2000"
                                    show-word-limit
                                />
                                <div v-if="form.errors.message" class="error-message">{{ form.errors.message }}</div>
                            </el-form-item>
                            
                            <el-form-item label="Ваше имя (необязательно)">
                                <el-input v-model="form.name" placeholder="Оставьте пустым для полной анонимности" />
                            </el-form-item>
                            
                            <el-form-item label="Контактный телефон (необязательно)">
                                <el-input v-model="form.phone" placeholder="+7 (___) ___-__-__" />
                            </el-form-item>
                            
                            <el-form-item label="Электронная почта (необязательно)">
                                <el-input v-model="form.email" placeholder="example@company.ru" />
                                <div v-if="form.errors.email" class="error-message">{{ form.errors.email }}</div>
                            </el-form-item>
                            
                            <el-button type="primary" native-type="submit" :loading="loading || form.processing" class="btn-submit">
                                <i class="bi bi-send-fill"></i>
                                {{ loading || form.processing ? 'Отправка...' : 'Отправить сообщение' }}
                            </el-button>
                        </el-form>
                        
                        <Link href="/" class="btn-back">
                            <i class="bi bi-arrow-left"></i>
                            Вернуться на главную
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
.form-section {
    max-width: 800px;
    margin: 0 auto;
}

.form-header {
    text-align: center;
    margin-bottom: 32px;
}

.form-header-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #7c2d36, #9a3a45);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    color: white;
    font-size: 2rem;
}

.form-header h1 {
    color: #7c2d36;
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 12px;
}

.form-header p {
    color: #6b7280;
    font-size: 1rem;
}

.form-card {
    background: white;
    border-radius: 12px;
    padding: 32px;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
    border: 1px solid rgba(0, 0, 0, 0.08);
}

.w-100 {
    width: 100%;
}

.anonymous-note {
    background: rgba(124, 45, 54, 0.05);
    border-left: 4px solid #7c2d36;
    padding: 16px;
    border-radius: 8px;
    margin-bottom: 24px;
    display: flex;
    align-items: flex-start;
    gap: 12px;
}

.anonymous-note-icon {
    color: #7c2d36;
    font-size: 1.5rem;
    flex-shrink: 0;
}

.anonymous-note-text {
    color: #4a4a4a;
    font-size: 0.9rem;
    line-height: 1.6;
}

.form-group {
    margin-bottom: 24px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #1a1a1a;
    font-size: 0.9rem;
}

.required {
    color: #ef4444;
}

.form-control {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid rgba(0, 0, 0, 0.15);
    border-radius: 8px;
    font-size: 0.9rem;
    transition: all 0.15s ease;
    font-family: inherit;
}

.form-control:focus {
    outline: none;
    border-color: #7c2d36;
    box-shadow: 0 0 0 3px rgba(124, 45, 54, 0.1);
}

textarea.form-control {
    resize: vertical;
    min-height: 120px;
}

.char-count {
    text-align: right;
    font-size: 0.75rem;
    color: #6b7280;
    margin-top: 4px;
}

.error-message {
    color: #ef4444;
    font-size: 0.8rem;
    margin-top: 4px;
}

.btn-submit {
    width: 100%;
    padding: 16px;
    background: linear-gradient(135deg, #7c2d36, #9a3a45);
    border: none;
    border-radius: 10px;
    color: white;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.15s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.btn-submit:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(124, 45, 54, 0.3);
}

.btn-submit:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.btn-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    background: transparent;
    border: 2px solid rgba(0, 0, 0, 0.08);
    color: #4a4a4a;
    font-weight: 500;
    font-size: 0.9rem;
    border-radius: 8px;
    text-decoration: none;
    transition: all 0.15s ease;
    margin-top: 20px;
}

.btn-back:hover {
    border-color: #7c2d36;
    color: #7c2d36;
}
</style>
