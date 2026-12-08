import { Picker } from 'emoji-mart';
import emojiData from '@emoji-mart/data/sets/15/facebook.json';
import {
    STORY_FILTERS,
    effectLayerHtml,
    storyOverlayHtml,
    slideImageCss,
    initStoryCountdowns,
} from './story-presets';

const STORY_SEGMENT_SECONDS = 15;
const MAX_SLIDES_PER_CREATOR = 6;

const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

const QUICK_REPLY_EMOJIS = ['❤️', '👍', '😂', '😮', '😢', '🔥', '👏', '🙌'];

const EMOJI_IMG_BASE = 'https://cdn.jsdelivr.net/npm/emoji-datasource-facebook@16.0.0/img/facebook/64';

let _replyEmojiMap = null;
const getReplyEmojiMap = () => {
    if (!_replyEmojiMap) {
        const map = {};
        for (const emoji of Object.values(emojiData?.emojis || {})) {
            for (const skin of emoji.skins || []) {
                if (skin.native && skin.unified) map[skin.native] = skin.unified;
            }
        }
        _replyEmojiMap = map;
    }
    return _replyEmojiMap;
};

const replyEmojiImage = (native, className = 'h-6 w-6 object-contain') => {
    const unified = getReplyEmojiMap()[native];
    if (!unified) return null;
    const img = document.createElement('img');
    img.src = `${EMOJI_IMG_BASE}/${unified}.png`;
    img.alt = native;
    img.loading = 'lazy';
    img.draggable = false;
    img.className = className;
    return img;
};

const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (char) => ({
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#39;',
}[char]));

const formatCount = (value) => {
    const number = Number(value) || 0;
    return number >= 1000 ? `${(number / 1000).toFixed(1)}k` : String(number);
};

const relativeTime = (value) => {
    const time = Date.parse(value);
    if (!time) return '';
    const diff = Math.max(0, Date.now() - time);
    const minutes = Math.floor(diff / 60000);
    if (minutes < 1) return 'Adesso';
    if (minutes < 60) return `${minutes} min`;
    const hours = Math.floor(minutes / 60);
    if (hours < 24) return `${hours} ${hours === 1 ? 'ora' : 'ore'} fa`;
    const days = Math.floor(hours / 24);
    if (days < 7) return `${days} ${days === 1 ? 'giorno' : 'giorni'} fa`;
    return new Date(time).toLocaleDateString('it-IT', { day: 'numeric', month: 'short' });
};

const avatarHtml = (creator) => {
    if (creator?.avatar_url) {
        return `<img src="${escapeHtml(creator.avatar_url)}" alt="" class="h-full w-full object-cover" />`;
    }

    return `<span class="flex h-full w-full items-center justify-center text-xs font-bold text-white">${escapeHtml(creator?.initials || '')}</span>`;
};

const storyRingBackground = (viewed) => (viewed
    ? 'rgba(255,255,255,0.14)'
    : 'linear-gradient(135deg, var(--accent), #d946ef, #fbbf24)');

export const initStories = ({ applyVolumeToVideo, saveVolumeState } = {}) => {
    const viewer = document.querySelector('[data-stories-viewer]');
    if (!viewer) {
        return;
    }

    const strip = document.querySelector('[data-stories-strip]');
    const list = strip?.querySelector('[data-stories-list]');
    const storiesUrl = strip?.dataset.storiesUrl || viewer.dataset.storiesUrl || '/stories';

    const state = {
        stories: [],
        creatorIndex: 0,
        slideIndex: 0,
    };

    let slideTimer = null;
    let mediaTimer = null;
    let currentAudioStoryId = null;

    const video = viewer.querySelector('[data-story-video]');
    const storyAudio = viewer.querySelector('[data-story-audio]');
    const frame = viewer.querySelector('[data-story-frame]');
    const mediaBox = viewer.querySelector('[data-story-media]');
    const image = viewer.querySelector('[data-story-image]');
    const canvasBg = viewer.querySelector('[data-story-canvas-bg]');
    const overlayLayer = viewer.querySelector('[data-story-overlay]');
    const effectLayer = viewer.querySelector('[data-story-effect]');
    const segmentsBox = viewer.querySelector('[data-story-segments]');
    const creatorName = viewer.querySelector('[data-story-creator-name]');
    const creatorAvatar = viewer.querySelector('[data-story-creator-avatar]');
    const storyTime = viewer.querySelector('[data-story-time]');
    const soundTitle = viewer.querySelector('[data-story-sound-title]');
    const likeButton = viewer.querySelector('[data-story-like]');
    const likeCount = likeButton?.querySelector('[data-story-like-count]');
    const replyBar = viewer.querySelector('[data-story-reply-bar]');
    const replyInput = viewer.querySelector('[data-story-reply-input]');
    const replySend = viewer.querySelector('[data-story-reply-send]');
    const replyEmoji = viewer.querySelector('[data-story-reply-emoji]');
    const replyEmojiBtn = viewer.querySelector('[data-story-reply-emoji-btn]');
    const replyStatus = viewer.querySelector('[data-story-reply-status]');
    const replyStatusText = viewer.querySelector('[data-story-reply-status-text]');
    const replyStatusSpinner = viewer.querySelector('[data-story-reply-status-spinner]');
    const replyStatusCheck = viewer.querySelector('[data-story-reply-status-check]');
    const replyGifBtn = viewer.querySelector('[data-story-reply-gif-btn]');
    const replyEmojiPicker = viewer.querySelector('[data-story-reply-emoji-picker]');
    const replyGifPanel = viewer.querySelector('[data-story-reply-gif-panel]');
    const replyGifSearch = viewer.querySelector('[data-story-reply-gif-search]');
    const replyGifSearchBtn = viewer.querySelector('[data-story-reply-gif-search-btn]');
    const replyGifResults = viewer.querySelector('[data-story-reply-gif-results]');
    const toggleButton = viewer.querySelector('[data-story-toggle]');
    const muteButton = viewer.querySelector('[data-story-mute]');
    const prevButton = viewer.querySelector('[data-story-prev]');
    const nextButton = viewer.querySelector('[data-story-next]');
    const closeButton = viewer.querySelector('[data-story-close]');

    const getStory = () => state.stories[state.creatorIndex] || null;
    const getSlide = () => getStory()?.slides[state.slideIndex] || null;

    const segmentSeconds = () => {
        const slide = getSlide();
        if (!slide) return STORY_SEGMENT_SECONDS;
        const duration = Number(slide.duration) || STORY_SEGMENT_SECONDS;
        return Math.max(2, Math.min(duration, STORY_SEGMENT_SECONDS));
    };

    const showViewer = (open) => {
        viewer.classList.toggle('hidden', !open);
        viewer.classList.toggle('flex', open);
        document.body.style.overflow = open ? 'hidden' : '';
        window.dispatchEvent(new CustomEvent('stories-viewer-toggle', { detail: { open } }));
    };

    const renderStrip = () => {
        if (!strip || !list) {
            return;
        }

        const createTile = strip?.querySelector('[data-story-create]');
        const hasStories = state.stories.length > 0;

        if (!hasStories && !createTile) {
            strip.style.display = 'none';
            return;
        }

        strip.style.display = '';
        list.innerHTML = state.stories.map((story) => `
            <button type="button" data-story-open="${escapeHtml(story.id)}"
                class="group flex w-16 shrink-0 flex-col items-center gap-1.5"
                aria-label="Storie di ${escapeHtml(story.creator.username)}">
                <span data-story-ring class="rounded-full p-[2px] transition group-hover:scale-105"
                    style="${story.viewed ? 'background: rgba(255,255,255,0.14);' : 'background: linear-gradient(135deg, var(--accent), #d946ef, #fbbf24);'}">
                    <span class="flex h-14 w-14 items-center justify-center overflow-hidden rounded-full bg-[#1a1a1a] ring-2 ring-[#0f0f0f]">
                        ${avatarHtml(story.creator)}
                    </span>
                </span>
                <span class="w-full truncate text-center text-[10px] font-medium text-zinc-300">${escapeHtml(story.creator.username)}</span>
            </button>
        `).join('');

        if (createTile) {
            list.prepend(createTile);
        }

        list.querySelectorAll('[data-story-open]').forEach((button) => {
            button.addEventListener('click', () => {
                const index = state.stories.findIndex((story) => story.id === button.dataset.storyOpen);
                if (index >= 0) {
                    openStory(index);
                }
            });
        });
    };

    const decorateAvatars = () => {
        if (!state.stories.length) {
            return;
        }

        document.querySelectorAll('[data-story-avatar]').forEach((avatar) => {
            if (avatar.dataset.staticAvatar !== undefined) {
                return;
            }
            const creatorId = Number(avatar.dataset.storyAvatar);
            const story = state.stories.find((s) => Number(s.creator.id) === creatorId);
            if (!story || avatar.dataset.storyAvatarApplied) {
                return;
            }

            const wrapper = document.createElement('span');
            wrapper.className = 'inline-flex shrink-0 rounded-full p-[2px] transition hover:scale-105';
            wrapper.dataset.storyAvatarRing = String(creatorId);
            wrapper.style.background = storyRingBackground(story.viewed);
            wrapper.setAttribute('aria-label', `Storie di ${escapeHtml(story.creator.username)}`);

            avatar.parentNode?.insertBefore(wrapper, avatar);
            wrapper.appendChild(avatar);
            avatar.dataset.storyAvatarApplied = '1';

            wrapper.addEventListener('click', (event) => {
                event.preventDefault();
                event.stopPropagation();
                openStoryByCreatorId(creatorId);
            });
        });
    };

    const updateAvatarRings = (creatorId) => {
        document.querySelectorAll(`[data-story-avatar-ring="${creatorId}"]`).forEach((ring) => {
            ring.style.background = storyRingBackground(true);
        });
    };

    const buildSegments = () => {
        const story = getStory();
        segmentsBox.innerHTML = '';
        if (!story) return;

        story.slides.slice(0, MAX_SLIDES_PER_CREATOR).forEach(() => {
            const segment = document.createElement('div');
            segment.className = 'h-1 flex-1 overflow-hidden rounded-full bg-white/25';
            const fill = document.createElement('div');
            fill.className = 'h-full w-0 rounded-full bg-white';
            segment.appendChild(fill);
            segmentsBox.appendChild(segment);
        });
    };

    const setSegmentWidths = () => {
        [...segmentsBox.children].forEach((segment, index) => {
            const fill = segment.firstElementChild;
            if (!fill) return;
            if (index < state.slideIndex) {
                fill.style.width = '100%';
            } else {
                fill.style.width = '0%';
            }
        });
    };

    const updateLikeButton = () => {
        const slide = getSlide();
        if (!slide || !likeButton) return;

        const liked = Boolean(slide.is_liked);
        likeButton.setAttribute('aria-pressed', String(liked));
        likeButton.style.color = liked ? 'var(--accent)' : '';
        likeButton.style.background = liked ? 'color-mix(in srgb, var(--accent) 15%, transparent)' : '';
        const heart = likeButton.querySelector('svg');
        if (heart) {
            heart.setAttribute('fill', liked ? 'currentColor' : 'none');
        }
        if (likeCount) {
            likeCount.textContent = formatCount(slide.likes_count);
        }
    };

    const updateControls = () => {
        const slide = getSlide();
        const paused = slide && slide.type === 'video' ? video.paused : !state.timerRunning;
        const playIcon = toggleButton?.querySelector('[data-story-icon-playing]');
        const pauseIcon = toggleButton?.querySelector('[data-story-icon-paused]');
        if (playIcon) playIcon.classList.toggle('hidden', paused);
        if (pauseIcon) pauseIcon.classList.toggle('hidden', !paused);
    };

    const isMuted = () => {
        if (storyAudio?.getAttribute('src')) {
            return storyAudio.muted;
        }
        return video.muted;
    };

    const updateMuteIcon = () => {
        const muted = isMuted();
        const offIcon = muteButton?.querySelector('[data-mute-off]');
        const onIcon = muteButton?.querySelector('[data-mute-on]');
        if (offIcon) offIcon.classList.toggle('hidden', muted);
        if (onIcon) onIcon.classList.toggle('hidden', !muted);
        muteButton?.setAttribute('aria-label', muted ? 'Attiva audio' : 'Disattiva audio');
    };

    const setVisibility = () => {
        const story = getStory();
        const slide = getSlide();
        const hasSound = Boolean(story?.sound_title || slide?.sound_title);

        if (soundTitle) {
            soundTitle.closest('.flex')?.classList.toggle('hidden', !hasSound);
        }
    };

    const setMediaLayer = () => {
        const slide = getSlide();
        if (!slide) return;

        const filterCss = slideImageCss(slide.filter);

        if (slide.type === 'image' && slide.image_url) {
            video.classList.add('hidden');
            frame.classList.remove('hidden');
            image.classList.remove('hidden');
            image.src = slide.image_url;
            image.style.filter = filterCss;
            canvasBg.style.background = '';
            frame.style.background = '';
            image.removeAttribute('poster');
        } else if (slide.type === 'text') {
            video.classList.add('hidden');
            frame.classList.remove('hidden');
            image.classList.add('hidden');
            image.removeAttribute('src');
            canvasBg.style.background = slide.background || 'linear-gradient(160deg, #0f172a, #312e81)';
            frame.style.background = slide.background || 'linear-gradient(160deg, #0f172a, #312e81)';
        } else {
            // video slide
            frame.classList.add('hidden');
            video.classList.remove('hidden');
            if (slide.thumbnail_url) {
                video.poster = slide.thumbnail_url;
            }
        }

        renderOverlay();
        effectLayer.innerHTML = effectLayerHtml(slide.effect);
    };

    const renderOverlay = () => {
        const slide = getSlide();
        if (!slide) return;
        overlayLayer.innerHTML = storyOverlayHtml(slide.overlay, true, slide.interactions, slide.results);
        bindWidgetInteractions(slide);
        initStoryCountdowns();
    };

    const recordInteraction = async (slide, item, kind, value) => {
        if (!csrfToken) return;
        try {
            const response = await fetch(`/stories/slides/${encodeURIComponent(slide.id)}/interact`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                },
                body: JSON.stringify({ item_key: String(item.id), kind, value }),
            });
            if (!response.ok) return;
            const payload = await response.json();
            if (!payload.ok || !payload.interaction) return;
            const key = payload.interaction.item_key;
            slide.interactions = slide.interactions || {};
            slide.results = slide.results || {};
            slide.interactions[key] = { kind: payload.interaction.kind, value: payload.interaction.value };
            if (payload.results) {
                slide.results[key] = payload.results;
            }
            renderOverlay();
        } catch {
            // Errore di rete, ignora
        }
    };

    const bindWidgetInteractions = (slide) => {
        overlayLayer.querySelectorAll('[data-story-vote]').forEach((button) => {
            button.addEventListener('click', (event) => {
                event.preventDefault();
                event.stopPropagation();
                const item = (slide.overlay || []).find((o) => String(o.id) === String(button.dataset.widgetItem));
                if (!item) return;
                recordInteraction(slide, item, item.type === 'quiz' ? 'quiz' : 'poll', { option: Number(button.dataset.option) });
            });
        });

        overlayLayer.querySelectorAll('[data-story-slider-input]').forEach((input) => {
            const applyFill = () => {
                const min = Number(input.min) || 0;
                const max = Number(input.max) || 100;
                const pct = max > min ? ((Number(input.value) - min) / (max - min)) * 100 : 0;
                input.style.setProperty('--story-fill', `${Math.max(0, Math.min(100, pct))}%`);
                const out = input.closest('[data-story-slider-widget]')?.querySelector('[data-slider-value-out]');
                if (out) out.textContent = input.value;
            };
            applyFill();
            input.addEventListener('input', applyFill);
            input.addEventListener('change', () => {
                const item = (slide.overlay || []).find((o) => String(o.id) === String(input.dataset.widgetItem));
                if (!item) return;
                recordInteraction(slide, item, 'slider', { value: Number(input.value) });
            });
        });

        overlayLayer.querySelectorAll('[data-story-question-form]').forEach((form) => {
            form.addEventListener('submit', (event) => {
                event.preventDefault();
                event.stopPropagation();
                const text = (form.querySelector('[data-story-question-input]')?.value || '').trim();
                if (!text) return;
                const item = (slide.overlay || []).find((o) => String(o.id) === String(form.dataset.widgetItem));
                if (!item) return;
                recordInteraction(slide, item, 'question', { text });
            });
        });
    };

    const onProgress = () => {
        const slide = getSlide();
        if (!slide || slide.type !== 'video' || !video.duration) return;

        const fills = [...segmentsBox.children].map((segment) => segment.firstElementChild);
        const fill = fills[state.slideIndex];
        if (!fill) return;

        const duration = segmentSeconds();
        const fraction = Math.max(0, Math.min(1, video.currentTime / duration));
        fill.style.width = `${fraction * 100}%`;

        if (video.currentTime >= duration) {
            next();
        }
    };

    const startSlideTimer = () => {
        stopSlideTimer();
        const slide = getSlide();
        if (!slide || slide.type === 'video') return;

        state.timerRunning = true;
        updateControls();

        const duration = segmentSeconds();
        const fills = [...segmentsBox.children].map((segment) => segment.firstElementChild);
        const fill = fills[state.slideIndex];
        const start = performance.now();

        const tick = () => {
            const elapsed = performance.now() - start;
            if (fill) {
                fill.style.width = `${Math.max(0, Math.min(1, elapsed / (duration * 1000))) * 100}%`;
            }
            if (elapsed >= duration * 1000) {
                next();
                return;
            }
            slideTimer = window.setTimeout(tick, 100);
        };

        slideTimer = window.setTimeout(tick, 100);
    };

    const stopSlideTimer = () => {
        if (slideTimer) {
            window.clearTimeout(slideTimer);
            slideTimer = null;
        }
        state.timerRunning = false;
    };

    const playSlide = async () => {
        const story = getStory();
        const slide = getSlide();
        if (!story || !slide) {
            closeViewer();
            return;
        }

        creatorName.textContent = story.creator.username;
        creatorAvatar.innerHTML = avatarHtml(story.creator);
        if (storyTime) {
            storyTime.textContent = relativeTime(story.created_at);
        }
        soundTitle.textContent = story.sound_title || slide.sound_title || 'Original sound';
        updateLikeButton();
        setVisibility();
        setReplyBarVisibility();
        if (likeButton) {
            likeButton.classList.toggle('hidden', Boolean(story.is_own));
        }
        setMediaLayer();

        const storyUrl = story.sound_url || '';
        if (storyUrl) {
            if (currentAudioStoryId !== story.id) {
                currentAudioStoryId = story.id;
                storyAudio.src = storyUrl;
                storyAudio.loop = true;
                if (typeof applyVolumeToVideo === 'function') {
                    applyVolumeToVideo(storyAudio);
                }
            }
            storyAudio.play().catch(() => {
                // Autoplay bloccato, ignora
            });
        } else if (currentAudioStoryId !== null) {
            currentAudioStoryId = null;
            storyAudio.pause();
            storyAudio.removeAttribute('src');
            storyAudio.load();
        }

        setSegmentWidths();
        const fills = [...segmentsBox.children].map((segment) => segment.firstElementChild);
        if (fills[state.slideIndex]) {
            fills[state.slideIndex].style.width = '0%';
        }

        stopSlideTimer();

        if (slide.type === 'video' || (!slide.type && slide.video_url)) {
            video.pause();
            video.removeAttribute('src');
            video.load();

            video.src = slide.video_url || slide.image_url || '';
            if (storyUrl) {
                video.muted = true;
            } else if (typeof applyVolumeToVideo === 'function') {
                applyVolumeToVideo(video);
            }
            updateMuteIcon();

            try {
                await video.play();
            } catch {
                // Autoplay bloccato: resta in pausa finché l'utente non preme play
            }
            state.timerRunning = false;
        } else {
            video.pause();
            video.removeAttribute('src');
            video.load();
            state.timerRunning = true;
            updateMuteIcon();
            startSlideTimer();
        }
        updateControls();
    };

    const transition = (direction, change) => {
        if (!mediaBox) {
            change();
            return;
        }

        window.clearTimeout(mediaTimer);
        mediaBox.classList.remove('story-media-enter', 'story-media-exit');
        void mediaBox.offsetWidth;
        mediaBox.classList.add('story-media-exit');

        mediaTimer = window.setTimeout(() => {
            mediaBox.style.setProperty('--story-slide-dir', direction === 'next' ? '1' : '-1');
            change();
            mediaBox.classList.remove('story-media-exit');
            void mediaBox.offsetWidth;
            mediaBox.classList.add('story-media-enter');
        }, 160);
    };

    const next = () => {
        const story = getStory();
        if (!story) return;

        if (state.slideIndex + 1 < story.slides.length) {
            transition('next', () => {
                state.slideIndex += 1;
                playSlide();
            });
        } else if (state.creatorIndex + 1 < state.stories.length) {
            transition('next', () => {
                state.creatorIndex += 1;
                state.slideIndex = 0;
                buildSegments();
                playSlide();
            });
        } else {
            closeViewer();
        }
    };

    const prev = () => {
        const story = getStory();
        if (!story) return;

        if (state.slideIndex - 1 >= 0) {
            transition('prev', () => {
                state.slideIndex -= 1;
                playSlide();
            });
        } else if (state.creatorIndex - 1 >= 0) {
            transition('prev', () => {
                state.creatorIndex -= 1;
                state.slideIndex = getStory().slides.length - 1;
                buildSegments();
                playSlide();
            });
        }
    };

    const openStory = (index) => {
        state.creatorIndex = index;
        state.slideIndex = 0;
        buildSegments();
        showViewer(true);
        playSlide();
        markViewed(index);
    };

    const openStoryByCreatorId = async (creatorId, opts = {}) => {
        creatorId = Number(creatorId);
        const videoStory = opts?.videoStory === true;

        if (!videoStory) {
            const index = state.stories.findIndex((story) => Number(story.creator.id) === creatorId);
            if (index >= 0) {
                openStory(index);
                return;
            }
        }

        try {
            const suffix = videoStory ? '?type=video' : '';
            const response = await fetch(`/stories/${creatorId}${suffix}`, { headers: { Accept: 'application/json' } });
            if (!response.ok) {
                return;
            }
            const data = await response.json();
            const story = Array.isArray(data.stories) ? data.stories[0] : null;
            if (!story) {
                return;
            }
            pushAndOpenStory(story);
        } catch {
            // Errore di rete, ignora
        }
    };

    // Open the exact story a chat reply refers to (not the creator's latest one).
    const openStoryById = async (storyId, opts = {}) => {
        const creatorId = Number(opts?.creatorId);
        if (!creatorId || !storyId) return;

        const index = state.stories.findIndex((story) => story.story_id === storyId);
        if (index >= 0) {
            openStory(index);
            return;
        }

        try {
            const response = await fetch(`/stories/${creatorId}?story_id=${storyId}`, { headers: { Accept: 'application/json' } });
            if (!response.ok) return;
            const data = await response.json();
            const story = Array.isArray(data.stories) ? data.stories[0] : null;
            if (!story) return;
            story.story_id = storyId;
            pushAndOpenStory(story);
        } catch {
            // Errore di rete, ignora
        }
    };

    // Open the exact video a chat video-story reply refers to.
    const openVideoStoryById = async (videoId, opts = {}) => {
        const creatorId = Number(opts?.creatorId);
        if (!creatorId || !videoId) return;

        const index = state.stories.findIndex((story) => story.video_id === videoId);
        if (index >= 0) {
            openStory(index);
            return;
        }

        try {
            const response = await fetch(`/stories/${creatorId}?video_id=${videoId}`, { headers: { Accept: 'application/json' } });
            if (!response.ok) return;
            const data = await response.json();
            const story = Array.isArray(data.stories) ? data.stories[0] : null;
            if (!story) return;
            story.video_id = videoId;
            pushAndOpenStory(story);
        } catch {
            // Errore di rete, ignora
        }
    };

    const pushAndOpenStory = (story) => {
        const creatorId = Number(story.creator.id);
        state.stories = state.stories.filter((item) => Number(item.creator.id) !== creatorId);
        state.stories = [...state.stories, story];
        openStory(state.stories.length - 1);
    };

    const markViewed = async (index) => {
        const story = state.stories[index];
        if (!story || story.viewed || !csrfToken) {
            return;
        }

        story.viewed = true;

        const button = list?.querySelector(`[data-story-open="${CSS.escape(story.id)}"]`);
        const ring = button?.querySelector('[data-story-ring]');
        if (ring) {
            ring.style.background = 'rgba(255,255,255,0.14)';
        }
        updateAvatarRings(story.creator.id);

        try {
            await fetch(`/stories/${story.creator.id}/view`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    Accept: 'application/json',
                },
            });
        } catch {
            // Errore di rete, ignora
        }
    };

    const closeViewer = () => {
        stopSlideTimer();
        window.clearTimeout(mediaTimer);
        mediaBox?.classList.remove('story-media-enter', 'story-media-exit');
        video.pause();
        video.removeAttribute('src');
        video.load();
        if (storyAudio) {
            storyAudio.pause();
            storyAudio.removeAttribute('src');
            storyAudio.load();
            currentAudioStoryId = null;
        }
        image.removeAttribute('src');
        hideReplyPickers();
        if (replyInput) {
            replyInput.value = '';
        }
        showViewer(false);
    };

    const togglePlay = async () => {
        const slide = getSlide();
        if (!slide) return;

        if (slide.type === 'video' || (!slide.type && slide.video_url)) {
            if (video.paused) {
                try {
                    await video.play();
                } catch {
                    // Autoplay bloccato, ignora
                }
                if (storyAudio?.getAttribute('src')) {
                    storyAudio.play().catch(() => {});
                }
            } else {
                video.pause();
                storyAudio?.pause();
            }
        } else if (state.timerRunning) {
            stopSlideTimer();
            storyAudio?.pause();
        } else {
            startSlideTimer();
            if (storyAudio?.getAttribute('src')) {
                storyAudio.play().catch(() => {});
            }
        }
        updateControls();
    };

    const toggleMute = () => {
        const nextMuted = !isMuted();
        video.muted = nextMuted;
        if (storyAudio) {
            storyAudio.muted = nextMuted;
        }
        if (typeof saveVolumeState === 'function') {
            saveVolumeState(video.volume, nextMuted);
        }
        updateMuteIcon();
    };

    const toggleLike = async () => {
        const slide = getSlide();
        if (!slide || !csrfToken || slide.likeable === false) return;

        const endpoint = String(slide.id).startsWith('slide-')
            ? `/stories/slides/${slide.id}/like`
            : `/videos/${slide.id}/like`;

        try {
            const response = await fetch(endpoint, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    Accept: 'application/json',
                },
            });

            if (response.ok) {
                const payload = await response.json();
                slide.is_liked = Boolean(payload.liked);
                if (typeof payload.count !== 'undefined') {
                    slide.likes_count = payload.count;
                }
                updateLikeButton();
            }
        } catch {
            // Errore di rete, ignora
        }
    };

    const initReplyEmojis = () => {
        if (!replyEmoji) return;
        QUICK_REPLY_EMOJIS.forEach((emoji) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.dataset.storyReplyQuick = emoji;
            button.className = 'flex h-8 w-8 items-center justify-center rounded-full bg-white/10 transition hover:scale-110 hover:bg-white/20 active:scale-95';
            const img = replyEmojiImage(emoji);
            if (img) {
                img.addEventListener('error', () => {
                    img.remove();
                    button.textContent = emoji;
                });
                button.appendChild(img);
            } else {
                button.textContent = emoji;
            }
            button.addEventListener('click', () => sendReply(emoji));
            replyEmoji.appendChild(button);
        });
    };

    const setReplyBarVisibility = () => {
        const story = getStory();
        if (!replyBar) return;
        hideReplyPickers();
        hideReplyStatus();
        replyBar.classList.toggle('hidden', !story || story.is_own);
    };

    const hideReplyPickers = () => {
        if (replyEmojiPicker) replyEmojiPicker.classList.add('hidden');
        if (replyGifPanel) replyGifPanel.classList.add('hidden');
    };

    let replyStatusTimer = null;
    const hideReplyStatus = () => {
        if (!replyStatus) return;
        replyStatus.classList.add('hidden');
        replyStatus.classList.remove('flex');
    };

    const setReplyStatus = (text, state) => {
        if (!replyStatus) return;
        replyStatus.classList.remove('hidden');
        replyStatus.classList.add('flex');
        if (replyStatusText) replyStatusText.textContent = text;
        if (replyStatusSpinner) replyStatusSpinner.classList.toggle('hidden', state !== 'sending');
        if (replyStatusCheck) replyStatusCheck.classList.toggle('hidden', state !== 'ok');
        replyStatus.classList.toggle('text-white/90', state === 'sending');
        replyStatus.classList.toggle('text-emerald-400', state === 'ok');
        replyStatus.classList.toggle('text-rose-400', state === 'error');
        window.clearTimeout(replyStatusTimer);
        if (state !== 'sending') {
            replyStatusTimer = window.setTimeout(hideReplyStatus, 2200);
        }
    };

    const toggleReplyPicker = (target, others) => {
        if (!target) return;
        const willOpen = target.classList.contains('hidden');
        [target, ...others].forEach((panel) => panel?.classList.add('hidden'));
        if (willOpen) target.classList.remove('hidden');
    };

    if (replyEmojiPicker && !replyEmojiPicker.dataset.pickerBound) {
        replyEmojiPicker.dataset.pickerBound = '1';
        const picker = new Picker({
            data: emojiData,
            set: 'facebook',
            theme: 'dark',
            perLine: 10,
            maxFrequentRows: 1,
            emojiButtonSize: 30,
            emojiSize: 20,
            previewPosition: 'none',
            navPosition: 'top',
            onEmojiSelect: (emoji) => sendReply(emoji.native || ''),
        });
        picker.style.height = '100%';
        picker.style.width = '100%';
        replyEmojiPicker.appendChild(picker);
    }

    const searchReplyGifs = (query, sticker) => {
        if (!query) return;
        const apiKey = window.GIPHY_KEY || 'GlVGYHkr3Vhn6E3M3G6cYw2lTzBm3Yx2';
        const endpoint = sticker ? 'stickers' : 'gifs';
        fetch(`https://api.giphy.com/v1/${endpoint}/search?api_key=${apiKey}&q=${encodeURIComponent(query)}&limit=12&rating=g`)
            .then((r) => r.json())
            .then((data) => {
                if (!replyGifResults) return;
                replyGifResults.innerHTML = '';
                (data.data || []).forEach((gif) => {
                    const url = gif.images.fixed_height_small?.url || gif.images.fixed_height?.url;
                    if (!url) return;
                    const wrapper = document.createElement('button');
                    wrapper.type = 'button';
                    wrapper.className = 'group relative overflow-hidden rounded-lg border border-white/10 transition-colors hover:border-(--accent)/50';
                    wrapper.innerHTML = `<img src="${url}" alt="GIF" class="h-16 w-full object-cover">`;
                    wrapper.addEventListener('click', () => sendReplyGif(url));
                    replyGifResults.appendChild(wrapper);
                });
                if (!(data.data || []).length) {
                    replyGifResults.innerHTML = '<p class="col-span-4 py-6 text-center text-xs text-zinc-500">Nessun risultato.</p>';
                }
            })
            .catch(() => {
                if (replyGifResults) replyGifResults.innerHTML = '<p class="col-span-4 py-6 text-center text-xs text-zinc-500">Errore di caricamento.</p>';
            });
    };

    const sendReplyGif = (gifUrl) => {
        const story = getStory();
        const slide = getSlide();
        if (!slide || !csrfToken || story?.is_own || !gifUrl) return;

        setReplyStatus('Invio risposta...', 'sending');
        fetch(`/stories/slides/${slide.id}/reply`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Content-Type': 'application/json',
                Accept: 'application/json',
            },
            body: JSON.stringify({ body: '', gif_url: gifUrl }),
        })
            .then((response) => {
                setReplyStatus(response.ok ? 'Risposta inviata' : 'Errore, riprova', response.ok ? 'ok' : 'error');
            })
            .catch(() => setReplyStatus('Errore di rete', 'error'))
            .finally(() => {
                hideReplyPickers();
            });
    };

    replyEmojiBtn?.addEventListener('click', (e) => {
        e.stopPropagation();
        toggleReplyPicker(replyEmojiPicker, [replyGifPanel]);
    });
    replyGifBtn?.addEventListener('click', (e) => {
        e.stopPropagation();
        toggleReplyPicker(replyGifPanel, [replyEmojiPicker]);
        if (!replyGifPanel.classList.contains('hidden')) {
            searchReplyGifs(replyGifSearch?.value || 'ciao', replyMediaTab === 'sticker');
        }
    });
    // GIF / Stickers tab
    let replyMediaTab = 'gif';
    replyGifPanel?.querySelectorAll('[data-reply-media-tab]').forEach((tab) => {
        tab.addEventListener('click', () => {
            replyMediaTab = tab.dataset.replyMediaTab || 'gif';
            replyGifPanel.querySelectorAll('[data-reply-media-tab]').forEach((t) => {
                const active = t === tab;
                t.classList.toggle('text-white', active);
                t.classList.toggle('bg-white/10', active);
                t.classList.toggle('text-zinc-400', !active);
            });
            if (replyGifSearch?.value) {
                searchReplyGifs(replyGifSearch.value, replyMediaTab === 'sticker');
            }
        });
    });

    replyGifSearchBtn?.addEventListener('click', () => searchReplyGifs(replyGifSearch?.value || '', replyMediaTab === 'sticker'));
    replyGifSearch?.addEventListener('keydown', (event) => {
        if (event.key === 'Enter') {
            event.preventDefault();
            searchReplyGifs(replyGifSearch.value, replyMediaTab === 'sticker');
        }
    });

    const sendReply = async (body) => {
        const story = getStory();
        const slide = getSlide();
        if (!slide || !csrfToken || story?.is_own) return;
        const text = String(body || '').trim();
        if (!text) return;

        if (replyInput) replyInput.disabled = true;
        if (replySend) replySend.disabled = true;
        setReplyStatus('Invio risposta...', 'sending');

        try {
            const response = await fetch(`/stories/slides/${slide.id}/reply`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                },
                body: JSON.stringify({ body: text }),
            });

            if (response.ok) {
                if (replyInput) replyInput.value = '';
                setReplyStatus('Risposta inviata', 'ok');
            } else {
                setReplyStatus('Errore, riprova', 'error');
            }
        } catch {
            setReplyStatus('Errore di rete', 'error');
        } finally {
            if (replyInput) replyInput.disabled = false;
            if (replySend) replySend.disabled = false;
        }
    };

    video.addEventListener('timeupdate', onProgress);
    video.addEventListener('ended', () => next());
    video.addEventListener('play', updateControls);
    video.addEventListener('pause', updateControls);
    video.addEventListener('mutedchange', updateMuteIcon);

    closeButton?.addEventListener('click', closeViewer);
    nextButton?.addEventListener('click', next);
    prevButton?.addEventListener('click', prev);
    toggleButton?.addEventListener('click', togglePlay);
    muteButton?.addEventListener('click', toggleMute);
    likeButton?.addEventListener('click', toggleLike);
    replySend?.addEventListener('click', () => sendReply(replyInput?.value || ''));
    replyInput?.addEventListener('keydown', (event) => {
        if (event.key === 'Enter') {
            event.preventDefault();
            sendReply(replyInput.value);
        }
    });
    initReplyEmojis();

    document.addEventListener('keydown', (event) => {
        if (viewer.classList.contains('hidden')) return;
        if (event.key === 'Escape') closeViewer();
        else if (event.key === 'ArrowRight') next();
        else if (event.key === 'ArrowLeft') prev();
    });

    const loadStories = async () => {
        try {
            const response = await fetch(storiesUrl, { headers: { Accept: 'application/json' } });
            if (!response.ok) throw new Error('stories');
            const data = await response.json();
            state.stories = Array.isArray(data.stories) ? data.stories : [];
        } catch {
            state.stories = [];
        }

        strip?.querySelector('[data-stories-loading]')?.remove();
        renderStrip();
        decorateAvatars();
    };

    const refreshObserver = new MutationObserver(() => {
        clearTimeout(refreshObserver._timer);
        refreshObserver._timer = setTimeout(decorateAvatars, 150);
    });
    refreshObserver.observe(document.body, { childList: true, subtree: true });

    window.storiesViewer = {
        openByCreatorId: openStoryByCreatorId,
        openStoryById: openStoryById,
        openVideoStoryById: openVideoStoryById,
    };

    loadStories();
};
