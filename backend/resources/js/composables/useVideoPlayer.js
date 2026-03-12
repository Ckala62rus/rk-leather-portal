import { nextTick, onBeforeUnmount, ref } from 'vue';
import videojs from 'video.js';
import 'video.js/dist/video-js.css';

/**
 * Опции по умолчанию для VideoJS.
 * Включает скорость воспроизведения (0.5x, 1x, 1.25x, 1.5x, 2x).
 */
const defaultOptions = {
    controls: true,
    autoplay: false,
    preload: 'auto',
    fluid: true,
    aspectRatio: '16:9',
    playbackRates: [0.5, 1, 1.25, 1.5, 2],
};

/**
 * Composable для инициализации VideoJS плеера с расширенными возможностями.
 *
 * @param {import('vue').Ref} elementRef - ref на video element
 * @param {import('vue').ComputedRef|import('vue').Ref} videosSource - список видео [{url, mime_type, video_url, sources}]
 * @param {Object} options - дополнительные опции VideoJS (сливаются с defaultOptions)
 * @returns {{ player: import('vue').Ref, currentVideo: import('vue').Ref, playVideo: Function, initPlayer: Function }}
 */
export function useVideoPlayer(elementRef, videosSource, options = {}) {
    const currentVideo = ref(null);
    let playerInstance = null;

    const getUrl = (video) => video?.video_url || video?.url;
    const getType = (video) => video?.sources?.[0]?.type || video?.mime_type || 'video/mp4';

    const initPlayer = () => {
        const el = elementRef?.value;
        const videos = typeof videosSource?.value !== 'undefined' ? videosSource.value : videosSource;
        const list = Array.isArray(videos) ? videos : [];

        if (!el || list.length === 0) return;

        if (playerInstance) {
            try {
                playerInstance.dispose();
            } catch (_) {}
            playerInstance = null;
        }

        playerInstance = videojs(el, {
            ...defaultOptions,
            ...options
        });

        const first = list[0];
        if (first) {
            const url = getUrl(first);
            if (url) {
                currentVideo.value = first;
                playerInstance.src({
                    src: url,
                    type: getType(first)
                });
            }
        }
    };

    const playVideo = (video) => {
        if (!playerInstance || !video) return;
        const url = getUrl(video);
        if (!url) return;
        currentVideo.value = video;
        playerInstance.src({
            src: url,
            type: getType(video)
        });
        playerInstance.play();
    };

    const dispose = () => {
        if (playerInstance) {
            try {
                playerInstance.dispose();
            } catch (_) {}
            playerInstance = null;
        }
        currentVideo.value = null;
    };

    onBeforeUnmount(dispose);

    return {
        player: elementRef,
        currentVideo,
        playVideo,
        initPlayer: () => nextTick(initPlayer),
        dispose
    };
}
