<script setup>
import { Head, router, useForm } from '@inertiajs/vue3';
import { getCurrentInstance, ref } from 'vue';
import AdminLayout from '../../components/Layout/AdminLayout.vue';

const props = defineProps({
    logo: {
        type: String,
        default: null
    },
    background: {
        type: String,
        default: null
    }
});

const form = useForm({
    logo: null,
    background: null
});

const swal = getCurrentInstance().appContext.config.globalProperties.$swal;
const logoPreview = ref(null);
const backgroundPreview = ref(null);

const handleFile = (file, field) => {
    form[field] = file.raw || null;
    if (file.raw) {
        const url = URL.createObjectURL(file.raw);
        if (field === 'logo') {
            logoPreview.value = url;
        } else {
            backgroundPreview.value = url;
        }
    }
};

const showToast = (title) => {
    swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title,
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true
    });
};

const submit = () => {
    form.post('/admin/settings', {
        forceFormData: true,
        onSuccess: () => {
            swal.fire({
                icon: 'success',
                title: 'Настройки сохранены',
                timer: 1500,
                showConfirmButton: false
            });
            showToast('Настройки портала обновлены');
        }
    });
};

const deleteLogo = () => {
    swal.fire({
        title: 'Удалить логотип?',
        text: 'Будет отображаться логотип по умолчанию.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Удалить',
        cancelButtonText: 'Отмена'
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete('/admin/settings/logo', {
                onSuccess: () => showToast('Логотип удалён')
            });
        }
    });
};

const deleteBackground = () => {
    swal.fire({
        title: 'Удалить фон?',
        text: 'Будет отображаться фон по умолчанию.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Удалить',
        cancelButtonText: 'Отмена'
    }).then((result) => {
        if (result.isConfirmed) {
            router.delete('/admin/settings/background', {
                onSuccess: () => showToast('Фон удалён')
            });
        }
    });
};
</script>

<template>
    <Head title="Настройки портала" />
    <AdminLayout>
        <template #title>Настройки портала</template>

        <div class="settings-grid">
            <el-card class="card">
                <template #header>Логотип компании</template>
                <div class="preview">
                    <img v-if="logoPreview || logo" :src="logoPreview || logo" alt="Логотип" />
                    <div v-else class="placeholder">Логотип не загружен</div>
                </div>
                <el-upload
                    drag
                    :auto-upload="false"
                    :show-file-list="false"
                    accept="image/*"
                    :on-change="(file) => handleFile(file, 'logo')"
                >
                    <div class="el-upload__text">Перетащите изображение или нажмите для выбора</div>
                </el-upload>
                <el-button v-if="logo" type="danger" plain size="small" class="mt-2" @click="deleteLogo">
                    Удалить логотип
                </el-button>
            </el-card>

            <el-card class="card">
                <template #header>Фоновое изображение сайта</template>
                <div class="preview">
                    <img v-if="backgroundPreview || background" :src="backgroundPreview || background" alt="Фон" />
                    <div v-else class="placeholder">Фон не загружен</div>
                </div>
                <el-upload
                    drag
                    :auto-upload="false"
                    :show-file-list="false"
                    accept="image/*"
                    :on-change="(file) => handleFile(file, 'background')"
                >
                    <div class="el-upload__text">Перетащите изображение или нажмите для выбора</div>
                </el-upload>
                <el-button v-if="background" type="danger" plain size="small" class="mt-2" @click="deleteBackground">
                    Удалить фон
                </el-button>
            </el-card>
        </div>

        <el-button type="primary" :loading="form.processing" @click="submit">
            Сохранить настройки
        </el-button>
    </AdminLayout>
</template>

<style scoped>
.settings-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    gap: 16px;
    margin-bottom: 16px;
}

.card {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 16px;
}

.card-title {
    font-weight: 600;
    margin-bottom: 12px;
}

.preview {
    border: 1px dashed #e5e7eb;
    border-radius: 12px;
    min-height: 160px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 12px;
    background: #f9fafb;
    overflow: hidden;
}

.preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.placeholder {
    color: #9ca3af;
    font-size: 0.85rem;
}

.card :deep(.el-upload) {
    width: 100%;
}
</style>
