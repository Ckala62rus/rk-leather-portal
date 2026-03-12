<template>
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
                        
                        <el-form 
                            ref="formRef" 
                            :model="form" 
                            :rules="rules" 
                            class="form-card"
                            @submit.prevent="handleSubmit"
                        >
                            <el-form-item label="Тема сообщения" prop="topic" required>
                                <el-select v-model="form.topic" placeholder="Выберите тему">
                                    <el-option label="Предложение" value="suggestion" />
                                    <el-option label="Жалоба" value="complaint" />
                                    <el-option label="Вопрос" value="question" />
                                    <el-option label="Благодарность" value="thanks" />
                                    <el-option label="Другое" value="other" />
                                </el-select>
                            </el-form-item>
                            
                            <el-form-item label="Ваше сообщение" prop="message" required>
                                <el-input
                                    v-model="form.message"
                                    type="textarea"
                                    :rows="6"
                                    placeholder="Опишите ваше сообщение подробно..."
                                    maxlength="2000"
                                    show-word-limit
                                />
                            </el-form-item>
                            
                            <el-form-item label="Ваше имя (необязательно)">
                                <el-input 
                                    v-model="form.name" 
                                    placeholder="Оставьте пустым для полной анонимности"
                                />
                            </el-form-item>
                            
                            <el-form-item label="Контактный телефон (необязательно)">
                                <el-input 
                                    v-model="form.phone" 
                                    placeholder="+7 (___) ___-__-__"
                                />
                            </el-form-item>
                            
                            <el-form-item label="Электронная почта (необязательно)">
                                <el-input 
                                    v-model="form.email" 
                                    type="email"
                                    placeholder="example@company.ru"
                                />
                            </el-form-item>
                            
                            <el-button 
                                type="primary" 
                                :loading="loading"
                                @click="handleSubmit"
                                class="btn-submit"
                            >
                                <i class="bi bi-send-fill"></i>
                                Отправить сообщение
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

<script setup>
import { ref, reactive } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { ElMessage } from 'element-plus';
import AppLayout from '@/components/Layout/AppLayout.vue';
import axios from '@/api/axios';
import urls from '@/api/urls';

const formRef = ref(null);
const loading = ref(false);

const form = reactive({
    topic: '',
    message: '',
    name: '',
    phone: '',
    email: '',
});

const rules = {
    topic: [
        { required: true, message: 'Необходимо выбрать тему сообщения', trigger: 'change' }
    ],
    message: [
        { required: true, message: 'Текст сообщения обязателен для заполнения', trigger: 'blur' },
        { min: 10, message: 'Текст сообщения должен содержать минимум 10 символов', trigger: 'blur' },
        { max: 2000, message: 'Текст сообщения не может быть длиннее 2000 символов', trigger: 'blur' }
    ],
    email: [
        { type: 'email', message: 'Некорректный формат email адреса', trigger: 'blur' }
    ]
};

const handleSubmit = async () => {
    if (!formRef.value) return;
    
    await formRef.value.validate(async (valid) => {
        if (valid) {
            loading.value = true;
            try {
                const response = await axios.post(urls.directorMessages, form);
                
                if (response.data.status) {
                    ElMessage.success(response.data.message || 'Ваше сообщение успешно отправлено!');
                    // Очищаем форму
                    Object.assign(form, {
                        topic: '',
                        message: '',
                        name: '',
                        phone: '',
                        email: '',
                    });
                    formRef.value.resetFields();
                } else {
                    ElMessage.error(response.data.message || 'Произошла ошибка при отправке сообщения');
                }
            } catch (error) {
                ElMessage.error(error.response?.data?.message || 'Произошла ошибка при отправке сообщения');
            } finally {
                loading.value = false;
            }
        }
    });
};
</script>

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
    background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 20px;
    color: white;
    font-size: 2rem;
}

.form-header h1 {
    color: var(--primary-color);
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 12px;
}

.form-header p {
    color: var(--text-muted);
    font-size: 1rem;
}

.form-card {
    background: white;
    border-radius: 12px;
    padding: 32px;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
    border: 1px solid var(--border-color);
}

.anonymous-note {
    background: rgba(124, 45, 54, 0.05);
    border-left: 4px solid var(--primary-color);
    padding: 16px;
    border-radius: 8px;
    margin-bottom: 24px;
    display: flex;
    align-items: flex-start;
    gap: 12px;
}

.anonymous-note-icon {
    color: var(--primary-color);
    font-size: 1.5rem;
    flex-shrink: 0;
}

.anonymous-note-text {
    color: var(--text-medium);
    font-size: 0.9rem;
    line-height: 1.6;
}

.btn-submit {
    width: 100%;
    padding: 16px;
    background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
    border: none;
    border-radius: 10px;
    color: white;
    font-weight: 600;
    font-size: 1rem;
}

.btn-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    background: transparent;
    border: 2px solid var(--border-color);
    color: var(--text-medium);
    font-weight: 500;
    font-size: 0.9rem;
    border-radius: 8px;
    text-decoration: none;
    transition: all 0.15s ease;
    margin-top: 20px;
}

.btn-back:hover {
    border-color: var(--primary-color);
    color: var(--primary-color);
}
</style>
