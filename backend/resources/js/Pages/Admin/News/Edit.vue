<script setup>
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import { computed, getCurrentInstance, ref } from 'vue';
import Editor from '@tinymce/tinymce-vue';
import uploadsApi from '@/api/modules/uploads';
import urls from '@/api/urls';
import 'tinymce/tinymce';
import 'tinymce/icons/default';
import 'tinymce/themes/silver';
import 'tinymce/models/dom';
import 'tinymce/plugins/image';
import 'tinymce/plugins/link';
import 'tinymce/plugins/table';
import 'tinymce/plugins/code';
import 'tinymce/plugins/lists';
import 'tinymce/plugins/fullscreen';
import 'tinymce/plugins/charmap';
import 'tinymce/plugins/advlist';
import 'tinymce/plugins/wordcount';
import 'tinymce/plugins/searchreplace';
import 'tinymce/plugins/visualblocks';
import 'tinymce/plugins/directionality';
import 'tinymce/plugins/insertdatetime';
import 'tinymce/plugins/preview';
import 'tinymce/plugins/media';
import 'tinymce/plugins/nonbreaking';
import 'tinymce/skins/ui/oxide/content';
import AdminLayout from '../../../components/Layout/AdminLayout.vue';
import toastr from 'toastr';

const props = defineProps({
    categories: {
        type: Array,
        default: () => []
    },
    news: {
        type: Object,
        required: true
    }
});

const normalizePublished = (value) => value === true || value === 1 || value === '1';

const form = useForm({
    title: props.news.title || '',
    content: props.news.content || '',
    preview_text: props.news.preview_text || '',
    category_id: props.news.category_id || '',
    slug: props.news.slug || '',
    is_published: normalizePublished(props.news.is_published),
    published_at: props.news.published_at || new Date().toISOString().slice(0, 19).replace('T', ' '),
    is_important: !!props.news.is_important,
    is_pinned: !!props.news.is_pinned,
    allow_comments: !!props.news.allow_comments,
    preview: null,
    remove_preview: false,
    images: [],
    attachments: [],
    videos: [],
    existing_images: (props.news.images || []).map((img) => img.id),
    existing_attachments: (props.news.attachments || []).map((file) => file.id),
    existing_videos: (props.news.videos || []).map((v) => v.id),
    video_order: (props.news.videos || []).map((v) => v.id)
});

const previewList = ref(props.news.preview ? [{ name: 'preview', url: props.news.preview }] : []);
const imageList = ref((props.news.images || []).map((img) => ({ id: img.id, name: img.name, url: img.url })));
const videoList = ref((props.news.videos || []).map((v) => ({ id: v.id, name: v.name, url: v.url })));
const attachmentList = ref((props.news.attachments || []).map((file) => ({ id: file.id, name: file.name, url: file.url })));
const previewDialogVisible = ref(false);
const previewDialogImage = ref('');
const videoPreviewVisible = ref(false);
const videoPreviewUrl = ref('');
const swal = getCurrentInstance().appContext.config.globalProperties.$swal;

const allowedImageTypes = ['image/jpeg', 'image/png', 'image/gif'];
const allowedImageExtensions = ['jpeg', 'jpg', 'png', 'gif'];

const page = usePage();
const lfmEnabled = computed(() => !!page.props.lfmEnabled);

const uploadFileForEditor = async (file) => {
    try {
        return await uploadsApi.uploadFile(file);
    } catch (e) {
        toastr.error(e?.response?.data?.message || 'Ошибка загрузки файла');
        throw e;
    }
};

function ensureVideoDimensions(ed) {
    const body = ed?.getBody?.();
    if (!body) return;
    body.querySelectorAll('video, iframe').forEach((el) => {
        const w = el.getAttribute('width');
        const he = el.getAttribute('height');
        if (!w || !he || String(w) === 'NaN' || String(he) === 'NaN') {
            el.setAttribute('width', w && String(w) !== 'NaN' ? w : '640');
            el.setAttribute('height', he && String(he) !== 'NaN' ? he : '360');
            el.style.width = el.getAttribute('width') + 'px';
            el.style.height = el.getAttribute('height') + 'px';
        }
    });
}

const tinyInit = {
    height: 420,
    menubar: false,
    statusbar: true,
    license_key: 'gpl',
    plugins: 'lists link image table code fullscreen charmap advlist wordcount searchreplace visualblocks directionality insertdatetime preview media nonbreaking',
    toolbar: 'undo redo | blocks | bold italic underline strikethrough | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image media table | searchreplace | charmap insertdatetime nonbreaking | ltr rtl | visualblocks | code preview fullscreen',
    file_picker_types: 'image file',
    relative_urls: false,
    remove_script_host: false,
    convert_urls: true,
    object_resizing: 'img, video, iframe',
    resize_img_proportional: true,
    video_template_callback: (data) => {
        const w = String(data.width || 640);
        const h = String(data.height || 360);
        const poster = data.poster ? ` poster="${data.poster}"` : '';
        const src = ` src="${data.source}"${data.sourcemime ? ` type="${data.sourcemime}"` : ''}`;
        return `<video width="${w}" height="${h}"${poster} controls="controls">\n<source${src} />\n</video>`;
    },
    media_live_embeds: true,
    skin: false,
    content_css: 'ui/oxide/content.css',
    content_style: 'body { margin: 12px; font-family: Inter, -apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, sans-serif; font-size: 14px; } '
        + 'div.mce-resizehandle { background:#4099ff; border:1px solid #4099ff; box-sizing:border-box; height:10px; width:10px; position:absolute; z-index:1298; } '
        + 'div.mce-resizehandle:nth-of-type(1){cursor:nwse-resize} div.mce-resizehandle:nth-of-type(2){cursor:nesw-resize} '
        + 'div.mce-resizehandle:nth-of-type(3){cursor:nwse-resize} div.mce-resizehandle:nth-of-type(4){cursor:nesw-resize} '
        + '.mce-resize-backdrop{z-index:10000} .mce-resize-helper{background:#555;color:#fff;font-size:12px;padding:4px 8px;border-radius:3px;position:absolute;z-index:10002;display:none} '
        + '.mce-offscreen-selection{position:absolute!important;left:-9999px!important;width:1px!important;height:1px!important;overflow:hidden!important;opacity:0!important;pointer-events:none!important}',
    images_upload_handler: async (blobInfo) => {
        const result = await uploadFileForEditor(blobInfo.blob());
        return result.url;
    },
    setup: (ed) => {
        const ensureMediaDimensions = () => ensureVideoDimensions(ed);
        ed.on('init', () => setTimeout(ensureMediaDimensions, 0));
        ed.on('SetContent', ensureMediaDimensions);
        ed.on('NodeChange', (e) => {
            const node = e.element;
            if (node && (node.nodeName === 'VIDEO' || node.nodeName === 'IFRAME')) ensureMediaDimensions();
        });
        ed.on('GetContent', (e) => {
            if (!e.content || typeof e.content !== 'string') return;
            const doc = new DOMParser().parseFromString('<body>' + e.content + '</body>', 'text/html');
            const root = doc.body;
            if (!root) return;
            root.querySelectorAll('.mce-offscreen-selection').forEach((el) => el.remove());
            const seen = new Set();
            const toRemove = [];
            root.querySelectorAll('video').forEach((v) => {
                const s = v.querySelector('source[src]');
                const src = (s?.getAttribute('src') || '').trim();
                if (!src) return;
                if (seen.has(src)) {
                    toRemove.push(v.closest('p') || v.closest('span[data-mce-object]') || v);
                } else {
                    seen.add(src);
                }
            });
            toRemove.forEach((el) => el?.remove());
            e.content = root.innerHTML;
        });
    },
    file_picker_callback: (callback, _value, meta) => {
        const ed = typeof tinymce !== 'undefined' ? tinymce.activeEditor : null;
        if (lfmEnabled.value) {
            const type = meta.filetype === 'image' ? 'Images' : 'Files';
            const cmsURL = `${window.location.origin}${urls.lfm}?editor=lfm&type=${type}`;
            const w = Math.min(1200, window.innerWidth * 0.9);
            const h = Math.min(800, window.innerHeight * 0.9);
            if (ed?.windowManager?.openUrl) {
                let picked = false;
                ed.windowManager.openUrl({
                    url: cmsURL,
                    title: 'Файловый менеджер',
                    width: w,
                    height: h,
                    resizable: 'yes',
                    close_previous: 'no',
                    onMessage: (api, message) => {
                        if (picked) return;
                        if (!message?.content) { api.close(); return; }
                        picked = true;
                        const metaExtra = meta.filetype === 'image' ? { alt: message.text || '' } : {};
                        callback(message.content, metaExtra);
                        api.close();
                    },
                });
            } else {
                toastr.warning('Файловый менеджер недоступен.');
            }
            return;
        }
        const input = document.createElement('input');
        input.type = 'file';
        if (meta.filetype === 'image') {
            input.accept = 'image/*';
        } else {
            input.accept = '*/*';
        }
        let picked = false;
        input.onchange = async () => {
            const file = input.files?.[0];
            if (!file || picked) return;
            picked = true;
            input.value = '';
            try {
                const result = await uploadFileForEditor(file);
                const metaExtra = meta.filetype === 'image' ? { alt: file.name } : {};
                callback(result.url, metaExtra);
            } catch {
                picked = false;
            }
        };
        input.click();
    },
};

const handlePreviewChange = (file, fileList) => {
    const list = fileList.slice(-1);
    previewList.value = list;
    form.preview = list[0]?.raw || null;
    form.remove_preview = false;
    form.clearErrors('preview');
};

const handlePreviewRemove = () => {
    previewList.value = [];
    form.preview = null;
    form.remove_preview = true;
};

const handleImagesChange = (file, fileList) => {
    imageList.value = fileList;
    form.images = fileList.map((item) => item.raw).filter(Boolean);
    form.existing_images = fileList.filter((item) => item.id).map((item) => item.id);
    form.clearErrors('images');
};

const handleImagesRemove = (file, fileList) => {
    imageList.value = fileList;
    form.images = fileList.map((item) => item.raw).filter(Boolean);
    form.existing_images = fileList.filter((item) => item.id).map((item) => item.id);
    form.clearErrors('images');
};

const handleAttachmentsChange = (file, fileList) => {
    attachmentList.value = fileList;
    form.attachments = fileList.map((item) => item.raw).filter(Boolean);
    form.existing_attachments = fileList.filter((item) => item.id).map((item) => item.id);
    form.clearErrors('attachments');
};

const handleAttachmentsRemove = (file, fileList) => {
    attachmentList.value = fileList;
    form.attachments = fileList.map((item) => item.raw).filter(Boolean);
    form.existing_attachments = fileList.filter((item) => item.id).map((item) => item.id);
    form.clearErrors('attachments');
};

const videoDisplayList = ref((props.news.videos || []).map((v) => ({ id: v.id, name: v.name, url: v.url, isExisting: true })));
const newVideoFiles = ref([]);

const handleVideosChange = (file, fileList) => {
    newVideoFiles.value = fileList.filter((f) => f.raw).map((f) => f.raw);
    const newItems = newVideoFiles.value.map((f, i) => ({
        id: `new-${i}`,
        name: f.name,
        url: URL.createObjectURL(f),
        isExisting: false,
        file: f
    }));
    videoDisplayList.value = [
        ...videoDisplayList.value.filter((v) => v.isExisting),
        ...newItems
    ];
    form.videos = newVideoFiles.value;
    syncVideoForm();
};
const syncVideoForm = () => {
    form.existing_videos = videoDisplayList.value.filter((v) => v.isExisting).map((v) => v.id);
    form.video_order = form.existing_videos;
};
const moveVideoUp = (idx) => {
    if (idx <= 0) return;
    const list = [...videoDisplayList.value];
    [list[idx - 1], list[idx]] = [list[idx], list[idx - 1]];
    videoDisplayList.value = list;
    syncVideoForm();
    form.videos = videoDisplayList.value.filter((v) => !v.isExisting && v.file).map((v) => v.file);
};
const moveVideoDown = (idx) => {
    if (idx >= videoDisplayList.value.length - 1) return;
    const list = [...videoDisplayList.value];
    [list[idx], list[idx + 1]] = [list[idx + 1], list[idx]];
    videoDisplayList.value = list;
    syncVideoForm();
    form.videos = videoDisplayList.value.filter((v) => !v.isExisting && v.file).map((v) => v.file);
};
const removeVideo = (idx) => {
    videoDisplayList.value = videoDisplayList.value.filter((_, i) => i !== idx);
    syncVideoForm();
    form.videos = videoDisplayList.value.filter((v) => !v.isExisting && v.file).map((v) => v.file);
    newVideoFiles.value = form.videos;
};

const validateImageUpload = (file) => {
    const extension = file.name?.split('.').pop()?.toLowerCase();
    const isAllowed = allowedImageTypes.includes(file.type) || allowedImageExtensions.includes(extension);
    if (!isAllowed) {
        swal.fire({
            icon: 'error',
            title: 'Недопустимый формат',
            text: `Разрешены: ${allowedImageExtensions.join(', ').toUpperCase()}`
        });
    }
    return isAllowed;
};

const openPreview = (file) => {
    previewDialogImage.value = file.url || (file.raw ? URL.createObjectURL(file.raw) : '');
    previewDialogVisible.value = true;
};

const openVideoPreview = (video) => {
    const url = video?.url || video?.video_url;
    if (!url) return;
    videoPreviewUrl.value = url;
    videoPreviewVisible.value = true;
};

const closeVideoPreview = () => {
    videoPreviewVisible.value = false;
    videoPreviewUrl.value = '';
};

const getFileIcon = (file) => {
    const ext = file?.name?.split('.').pop()?.toLowerCase() || '';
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

const submit = () => {
    if (!form.is_published) {
        form.published_at = null;
    }
    form.transform((data) => ({
        ...data,
        _method: 'put',
        remove_preview: form.remove_preview ? 1 : 0,
        existing_images: JSON.stringify(form.existing_images || []),
        existing_attachments: JSON.stringify(form.existing_attachments || []),
        existing_videos: JSON.stringify(form.existing_videos || []),
        video_order: JSON.stringify(form.video_order || [])
    })).post(`/admin/news/${props.news.id}`, {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            const message = form.is_published ? 'Новость обновлена' : 'Черновик сохранен';
            toastr.success(message);
        },
        onError: (errors) => {
            const messages = Object.values(errors || {}).flat();
            if (!messages.length) {
                toastr.error('Не удалось сохранить новость');
                return;
            }
            messages.forEach((message) => toastr.error(message));
        }
    });
};

</script>

<template>
    <Head title="Редактировать новость" />
    <AdminLayout>
        <template #title>Редактировать новость</template>

        <form class="editor-layout" @submit.prevent="submit">
            <div class="editor-left">
                <el-card class="card info-card">
                    <template #header>
                        <div class="info-title">
                            <span class="info-icon">
                                <i class="bi bi-info-circle"></i>
                            </span>
                            Основная информация
                        </div>
                    </template>
                    <el-form label-position="top" class="info-form">
                        <el-form-item label="Заголовок новости *">
                            <el-input v-model="form.title" placeholder="Введите заголовок новости" @input="form.clearErrors('title')" />
                            <div class="form-hint">Рекомендуемая длина: 50-100 символов</div>
                            <div v-if="form.errors.title" class="form-error">{{ form.errors.title }}</div>
                        </el-form-item>
                        <el-form-item label="Краткое описание (превью)">
                            <el-input
                                v-model="form.preview_text"
                                type="textarea"
                                :rows="3"
                                placeholder="Краткое описание для отображения в списке новостей"
                                maxlength="250"
                                show-word-limit
                                @input="form.clearErrors('preview_text')"
                            />
                            <div class="form-hint">
                                Отображается на главной странице и в списке новостей. Максимум 250 символов.
                            </div>
                            <div v-if="form.errors.preview_text" class="form-error">{{ form.errors.preview_text }}</div>
                        </el-form-item>
                        <el-row :gutter="12">
                            <el-col :xs="24" :sm="12">
                                <el-form-item label="Категория">
                                    <el-select v-model="form.category_id" placeholder="Выберите категорию" class="w-100">
                                        <el-option v-for="cat in categories" :key="cat.id" :label="cat.name" :value="cat.id" />
                                    </el-select>
                                </el-form-item>
                            </el-col>
                        </el-row>
                    </el-form>
                </el-card>

                <el-card class="card">
                    <template #header>
                        <div class="card-title">
                            <i class="bi bi-card-text"></i>
                            Содержание новости
                        </div>
                    </template>
                    <Editor
                        v-model="form.content"
                        :init="tinyInit"
                        license-key="gpl"
                        @update:modelValue="form.clearErrors('content')"
                    />
                    <div v-if="form.errors.content" class="form-error">{{ form.errors.content }}</div>
                </el-card>

                <el-card class="card">
                    <template #header>
                        <div class="card-title">
                            <i class="bi bi-images"></i>
                            Изображения и медиа
                        </div>
                    </template>
                    <el-form label-position="top">
                        <el-form-item label="Превью новости">
                            <el-upload
                                v-model:file-list="previewList"
                                class="preview-upload"
                                :class="{ 'is-hidden': previewList.length }"
                                list-type="picture-card"
                                :limit="1"
                                :multiple="false"
                                :auto-upload="false"
                                accept="image/jpeg,image/png,image/gif"
                                :on-change="handlePreviewChange"
                                :on-remove="handlePreviewRemove"
                                :on-preview="openPreview"
                                :before-upload="validateImageUpload"
                            >
                                <i class="bi bi-plus-lg"></i>
                            </el-upload>
                            <div v-if="form.errors.preview" class="form-error">{{ form.errors.preview }}</div>
                        </el-form-item>
                        <el-form-item label="Фотоальбом (несколько изображений)">
                            <el-upload
                                v-model:file-list="imageList"
                                list-type="picture-card"
                                :auto-upload="false"
                                multiple
                                accept="image/jpeg,image/png,image/gif"
                                :on-change="handleImagesChange"
                                :on-remove="handleImagesRemove"
                                :on-preview="openPreview"
                                :before-upload="validateImageUpload"
                            >
                                <i class="bi bi-plus-lg"></i>
                            </el-upload>
                        </el-form-item>
                        <el-form-item label="Видео">
                            <div class="form-hint mb-1">
                                Видео отобразятся в плеере на странице новости. MP4, WebM, OGG.
                            </div>
                            <el-upload
                                class="video-upload"
                                drag
                                multiple
                                :auto-upload="false"
                                :show-file-list="false"
                                accept="video/mp4,video/webm,video/ogg"
                                :on-change="handleVideosChange"
                            >
                                <div class="el-upload__text">Перетащите видео или нажмите для выбора</div>
                            </el-upload>
                            <ul v-if="videoDisplayList.length" class="video-list">
                                <li v-for="(v, idx) in videoDisplayList" :key="v.id || idx" class="video-list-item">
                                    <div class="video-preview-thumb">
                                        <video v-if="v.url || v.video_url" :src="v.url || v.video_url" preload="metadata" muted />
                                        <i v-else class="bi bi-camera-video"></i>
                                    </div>
                                    <span class="video-name">{{ v.name }}</span>
                                    <div class="video-actions">
                                        <el-button size="small" title="Просмотр" @click="openVideoPreview(v)"><i class="bi bi-play-circle"></i></el-button>
                                        <el-button size="small" :disabled="idx === 0" @click="moveVideoUp(idx)"><i class="bi bi-arrow-up"></i></el-button>
                                        <el-button size="small" :disabled="idx === videoDisplayList.length - 1" @click="moveVideoDown(idx)"><i class="bi bi-arrow-down"></i></el-button>
                                        <el-button size="small" type="danger" @click="removeVideo(idx)"><i class="bi bi-trash"></i></el-button>
                                    </div>
                                </li>
                            </ul>
                        </el-form-item>
                        <el-form-item label="Прикрепленные файлы">
                            <div class="form-hint mb-1">
                                Документы, архивы — как ссылки для скачивания. Не видео.
                            </div>
                            <el-upload
                                v-model:file-list="attachmentList"
                                class="attachment-upload"
                                drag
                                multiple
                                :auto-upload="false"
                                :show-file-list="true"
                                accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.zip,.rar"
                                :on-change="handleAttachmentsChange"
                                :on-remove="handleAttachmentsRemove"
                            >
                                <div class="el-upload__text">Перетащите файлы или нажмите для выбора</div>
                            </el-upload>
                        </el-form-item>
                    </el-form>
                </el-card>
            </div>

            <div class="editor-right">
                <el-card class="card">
                    <template #header>
                        <div class="card-title">
                            <i class="bi bi-send"></i>
                            Публикация
                        </div>
                    </template>
                    <el-form label-position="top">
                        <el-form-item label="Статус публикации">
                            <el-radio-group v-model="form.is_published" class="publish-group">
                                <el-radio-button :label="false">
                                    <span class="publish-option">
                                        <i class="bi bi-file-earmark"></i>
                                        Черновик
                                    </span>
                                </el-radio-button>
                                <el-radio-button :label="true">
                                    <span class="publish-option">
                                        <i class="bi bi-check-circle"></i>
                                        Опубликовать
                                    </span>
                                </el-radio-button>
                            </el-radio-group>
                        </el-form-item>
                        <el-form-item label="Дата публикации">
                            <el-date-picker
                                v-model="form.published_at"
                                type="datetime"
                                value-format="YYYY-MM-DD HH:mm:ss"
                                placeholder="Выберите дату и время"
                                class="w-100"
                            />
                        </el-form-item>
                        <el-switch v-model="form.is_pinned" active-text="Закрепить в начале списка" />
                        <div class="publish-actions">
                            <el-button type="primary" class="w-100" :loading="form.processing" @click="submit">
                                Обновить
                            </el-button>
                        </div>
                    </el-form>
                </el-card>

                <el-card class="card">
                    <template #header>
                        <div class="card-title">
                            <i class="bi bi-gear"></i>
                            Настройки
                        </div>
                    </template>
                    <el-form label-position="top">
                        <el-form-item label="URL-адрес (slug)">
                            <el-input v-model="form.slug" placeholder="slug-novosti" />
                            <div class="form-hint">Оставьте пустым для автогенерации</div>
                        </el-form-item>
                        <el-form-item label="Автор">
                            <el-input :model-value="$page.props.auth.user?.name" readonly />
                        </el-form-item>
                    </el-form>
                </el-card>

                <Link href="/admin/news" class="btn-outline">
                    ← Назад
                </Link>
            </div>
        </form>

        <el-dialog v-model="previewDialogVisible" width="80%" top="5vh">
            <img :src="previewDialogImage" alt="preview" class="preview-image" />
        </el-dialog>

        <el-dialog
            v-model="videoPreviewVisible"
            title="Просмотр видео"
            width="720px"
            destroy-on-close
            @close="closeVideoPreview"
        >
            <video
                v-if="videoPreviewUrl"
                :src="videoPreviewUrl"
                controls
                playsinline
                autoplay
                class="video-preview-player"
            />
        </el-dialog>
    </AdminLayout>
</template>

<style scoped>
.editor-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 320px;
    gap: 20px;
}

.card {
    margin-bottom: 16px;
}

.card :deep(.el-card__body) {
    padding: 16px;
}

.info-card :deep(.el-card__header) {
    padding: 12px 16px;
    border-bottom: 1px solid #e5e7eb;
}

.info-title {
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 600;
    color: #111827;
}

.info-icon {
    width: 20px;
    height: 20px;
    border-radius: 999px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: rgba(124, 45, 54, 0.08);
    color: #7c2d36;
    border: 1px solid rgba(124, 45, 54, 0.25);
    font-size: 0.8rem;
}

.publish-actions {
    display: grid;
    gap: 10px;
}

.publish-actions :deep(.el-button) {
    width: 100%;
    margin-left: 0;
}

.publish-group {
    width: 100%;
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
}

.publish-group :deep(.el-radio-button__inner) {
    width: 100%;
    padding: 14px 10px;
    display: flex;
    justify-content: center;
    border-radius: 10px !important;
}

.publish-option {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 6px;
    font-weight: 500;
    font-size: 0.85rem;
}

.publish-option i {
    font-size: 1.15rem;
}

.card-title {
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
}

.form-error {
    color: #dc2626;
    font-size: 0.85rem;
    margin-top: 6px;
}

.mb-1 { margin-bottom: 4px; }
.form-hint {
    font-size: 0.75rem;
    color: #9ca3af;
    margin-top: 4px;
}

.btn-outline {
    border: 1px solid #e5e7eb;
    padding: 8px 14px;
    border-radius: 8px;
    text-decoration: none;
    color: #374151;
    display: inline-flex;
}

.attachment-item {
    display: flex;
    align-items: center;
    gap: 8px;
}

.video-preview-player {
    width: 100%;
    display: block;
    border-radius: 8px;
}
.preview-image {
    width: 100%;
    display: block;
    max-height: 80vh;
    object-fit: contain;
}

.w-100 {
    width: 100%;
}

:deep(.el-upload--picture-card) {
    border: 1px dashed #e5e7eb;
    border-radius: 12px;
    background: #f9fafb;
}

:deep(.el-upload--picture-card:hover) {
    border-color: #7c2d36;
}

:deep(.el-upload-dragger) {
    border-radius: 12px;
    border: 1px dashed #e5e7eb;
    background: #f9fafb;
}

:deep(.el-upload-list--picture-card .el-upload-list__item) {
    border-radius: 12px;
}

.preview-upload.is-hidden :deep(.el-upload--picture-card) {
    display: none;
}

.video-upload { width: 100%; }
.video-upload :deep(.el-upload-dragger) {
    width: 100%;
    min-height: 100px;
    padding: 20px;
}
.video-list { list-style: none; padding: 0; margin: 12px 0 0; }
.video-preview-thumb {
    width: 120px;
    height: 68px;
    flex-shrink: 0;
    border-radius: 6px;
    overflow: hidden;
    background: #111;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #666;
    font-size: 1.5rem;
}
.video-preview-thumb video {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.video-list-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 8px 12px;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    margin-bottom: 6px;
}
.video-name { font-size: 0.9rem; }
.video-actions { display: flex; gap: 4px; }

.attachment-upload {
    width: 100%;
}

.attachment-upload :deep(.el-upload-dragger) {
    width: 100%;
    min-height: 120px;
    display: flex;
    align-items: center;
    justify-content: center;
}

@media (max-width: 1200px) {
    .editor-layout {
        grid-template-columns: 1fr;
    }
}
</style>
