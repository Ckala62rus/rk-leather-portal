<script setup>
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';

const props = defineProps({
    images: { type: Array, default: () => [] },
    initialIndex: { type: Number, default: 0 },
    modelValue: { type: Boolean, default: false }
});

const emit = defineEmits(['update:modelValue']);

const activeIndex = ref(props.initialIndex);
const zoomLevel = ref(1);
const slideshowActive = ref(false);
const slideshowDelay = ref(5);
const slideshowInterval = ref(null);

const currentImage = computed(() => props.images[activeIndex.value] || null);

const visible = computed({
    get: () => props.modelValue,
    set: (v) => emit('update:modelValue', v)
});

const open = () => {
    activeIndex.value = props.initialIndex;
    zoomLevel.value = 1;
    visible.value = true;
    document.body.style.overflow = 'hidden';
};

const close = () => {
    visible.value = false;
    zoomLevel.value = 1;
    stopSlideshow();
    document.body.style.overflow = '';
};

const nextImage = () => {
    if (!props.images.length) return;
    activeIndex.value = (activeIndex.value + 1) % props.images.length;
    zoomLevel.value = 1;
};

const prevImage = () => {
    if (!props.images.length) return;
    activeIndex.value = (activeIndex.value - 1 + props.images.length) % props.images.length;
    zoomLevel.value = 1;
};

const zoomIn = () => {
    zoomLevel.value = Math.min(4, Number((zoomLevel.value + 0.25).toFixed(2)));
};

const zoomOut = () => {
    zoomLevel.value = Math.max(0.5, Number((zoomLevel.value - 0.25).toFixed(2)));
};

const resetZoom = () => {
    zoomLevel.value = 1;
};

const onWheel = (e) => {
    if (!visible.value) return;
    e.preventDefault();
    if (e.deltaY < 0) zoomIn();
    else if (e.deltaY > 0) zoomOut();
};

const startSlideshow = () => {
    stopSlideshow();
    slideshowActive.value = true;
    const delayMs = slideshowDelay.value * 1000;
    slideshowInterval.value = setInterval(() => {
        nextImage();
    }, delayMs);
};

const stopSlideshow = () => {
    slideshowActive.value = false;
    if (slideshowInterval.value) {
        clearInterval(slideshowInterval.value);
        slideshowInterval.value = null;
    }
};

const handleKey = (e) => {
    if (!visible.value) return;
    if (e.key === 'Escape') close();
    if (e.key === 'ArrowRight') nextImage();
    if (e.key === 'ArrowLeft') prevImage();
};

watch(() => props.initialIndex, (v) => {
    activeIndex.value = v;
});

onMounted(() => {
    window.addEventListener('keydown', handleKey);
});

onBeforeUnmount(() => {
    window.removeEventListener('keydown', handleKey);
    stopSlideshow();
    document.body.style.overflow = '';
});

defineExpose({ open, close });
</script>

<template>
    <div
        v-if="visible && currentImage"
        class="image-lightbox"
        @click.self="close"
        @wheel.prevent="onWheel"
    >
        <button class="lightbox-close" type="button" @click="close">
            <i class="bi bi-x-lg"></i>
        </button>
        <button class="lightbox-nav prev" type="button" @click.stop="prevImage">
            <i class="bi bi-chevron-left"></i>
        </button>
        <div class="lightbox-content">
            <img
                :src="currentImage.url"
                :alt="currentImage.name"
                :style="{ transform: `scale(${zoomLevel})` }"
            />
        </div>
        <button class="lightbox-nav next" type="button" @click.stop="nextImage">
            <i class="bi bi-chevron-right"></i>
        </button>
        <div class="lightbox-toolbar">
            <button type="button" @click.stop="zoomOut">
                <i class="bi bi-zoom-out"></i>
            </button>
            <span>{{ Math.round(zoomLevel * 100) }}%</span>
            <button type="button" @click.stop="zoomIn">
                <i class="bi bi-zoom-in"></i>
            </button>
            <button type="button" @click.stop="resetZoom">Сброс</button>

            <span class="toolbar-divider" />
            <template v-if="!slideshowActive">
                <select v-model.number="slideshowDelay" class="slideshow-delay">
                    <option :value="3">3 сек</option>
                    <option :value="5">5 сек</option>
                    <option :value="10">10 сек</option>
                </select>
                <button type="button" class="btn-slideshow" @click.stop="startSlideshow">
                    <i class="bi bi-play-circle"></i> Слайд-шоу
                </button>
            </template>
            <template v-else>
                <button type="button" class="btn-slideshow stop" @click.stop="stopSlideshow">
                    <i class="bi bi-stop-circle"></i> Стоп
                </button>
            </template>
        </div>
    </div>
</template>

<style scoped>
.image-lightbox {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.9);
    z-index: 2000;
    display: flex;
    align-items: center;
    justify-content: center;
}
.lightbox-content {
    max-width: 90vw;
    max-height: 85vh;
    display: flex;
    align-items: center;
    justify-content: center;
}
.lightbox-content img {
    max-width: 90vw;
    max-height: 85vh;
    object-fit: contain;
    transition: transform 0.15s ease;
}
.lightbox-close {
    position: absolute;
    top: 16px;
    right: 16px;
    border: none;
    background: rgba(255, 255, 255, 0.15);
    color: #fff;
    width: 44px;
    height: 44px;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
}
.lightbox-nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    border: none;
    background: rgba(255, 255, 255, 0.15);
    color: #fff;
    width: 48px;
    height: 48px;
    border-radius: 50%;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
}
.lightbox-nav.prev { left: 20px; }
.lightbox-nav.next { right: 20px; }
.lightbox-toolbar {
    position: absolute;
    bottom: 24px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    align-items: center;
    gap: 10px;
    background: rgba(0, 0, 0, 0.5);
    padding: 10px 16px;
    border-radius: 999px;
    color: #fff;
    font-size: 0.9rem;
}
.lightbox-toolbar button {
    border: none;
    background: transparent;
    color: #fff;
    cursor: pointer;
    padding: 0 4px;
}
.toolbar-divider {
    width: 1px;
    height: 20px;
    background: rgba(255, 255, 255, 0.4);
    margin: 0 4px;
}
.slideshow-delay {
    background: rgba(255, 255, 255, 0.2);
    border: 1px solid rgba(255, 255, 255, 0.3);
    color: #fff;
    padding: 4px 8px;
    border-radius: 6px;
    font-size: 0.85rem;
}
.btn-slideshow {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.btn-slideshow.stop { color: #f87171; }
</style>
