import { Picker } from 'emoji-mart'
import data from '@emoji-mart/data/sets/15/facebook.json'
import { initStories } from './stories'
import { initStoryEditor } from './story-editor'
import { initMessages } from './messages'

const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

const formatVideoTime = (seconds) => {
    const safeSeconds = Math.max(0, Math.floor(seconds || 0));
    const minutes = String(Math.floor(safeSeconds / 60)).padStart(2, '0');
    const remainder = String(safeSeconds % 60).padStart(2, '0');

    return `${minutes}:${remainder}`;
};

const trackShare = async (source) => {
    const shareEndpoint = source.dataset.shareEndpoint;
    const countTarget = source.dataset.shareCountTarget ? document.querySelector(source.dataset.shareCountTarget) : null;
    if (!shareEndpoint) {
        return;
    }

    try {
        const response = await fetch(shareEndpoint, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                Accept: 'application/json',
            },
        });

        if (response.ok) {
            const payload = await response.json();

            if (countTarget && typeof payload.count !== 'undefined') {
                countTarget.textContent = payload.count;
            }
        }
    } catch {}
};

const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (char) => ({
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#39;',
}[char]));

const buildSocialUrl = (network, absoluteUrl) => {
    const encoded = encodeURIComponent(absoluteUrl);
    switch (network) {
        case 'whatsapp': return `https://wa.me/?text=${encoded}`;
        case 'telegram': return `https://t.me/share/url?url=${encoded}`;
        case 'x': return `https://twitter.com/intent/tweet?url=${encoded}`;
        case 'facebook': return `https://www.facebook.com/sharer/sharer.php?u=${encoded}`;
        default: return absoluteUrl;
    }
};

const showToast = (message, type = 'success', duration = 3200) => {
    const container = document.getElementById('toast-container');
    if (!container) {
        return;
    }

    const toast = document.createElement('div');
    toast.className = [
        'toast-item',
        'pointer-events-auto',
        'flex',
        'max-w-xs',
        'items-center',
        'gap-2.5',
        'rounded-xl',
        'border',
        'px-4',
        'py-3',
        'text-[13px]',
        'font-medium',
        'shadow-2xl',
        'backdrop-blur-xl',
        'transition-all',
        'duration-300',
        'translate-y-2',
        'opacity-0',
        type === 'error'
            ? 'border-red-500/30 bg-red-950/90 text-red-100'
            : 'border-emerald-500/30 bg-emerald-950/90 text-emerald-100',
    ].join(' ');

    const icon = document.createElement('span');
    icon.className = 'shrink-0';
    icon.innerHTML = type === 'error'
        ? '<svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/></svg>'
        : '<svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>';
    toast.appendChild(icon);

    const text = document.createElement('span');
    text.textContent = message;
    toast.appendChild(text);

    container.appendChild(toast);

    requestAnimationFrame(() => {
        toast.classList.remove('translate-y-2', 'opacity-0');
        toast.classList.add('translate-y-0', 'opacity-100');
    });

    window.setTimeout(() => {
        toast.classList.add('translate-y-2', 'opacity-0');
        toast.classList.remove('translate-y-0', 'opacity-100');
        window.setTimeout(() => toast.remove(), 320);
    }, duration);
};

const getOverlayPlayButton = (article) => article?.querySelector('[data-feed-overlay-play]');
const getContextMenu = (article) => article?.querySelector('[data-context-menu]');

const hideContextMenus = () => {
    document.querySelectorAll('[data-context-menu]').forEach((menu) => {
        menu.classList.add('hidden');
        if (menu._restoreParent) {
            menu._restoreParent.appendChild(menu);
        }
    });
};


const spawnLikeParticle = (article, xRatio = 0.5, yRatio = 0.5) => {
    const burstLayer = article?.querySelector('[data-feed-like-burst]');
    const template = article?.querySelector('[data-like-particle-template]');

    if (!burstLayer || !template) {
        return;
    }

    burstLayer.innerHTML = '';

    const xPct = Math.max(10, Math.min(90, xRatio * 100));
    const yPct = Math.max(12, Math.min(88, yRatio * 100));

    // Central big heart
    const central = template.content.firstElementChild.cloneNode(true);
    central.style.left = `${xPct}%`;
    central.style.top = `${yPct}%`;
    central.style.transform = 'translate(-50%, -50%) scale(1)';
    central.classList.add('clipzy-like-central');
    central.querySelector('svg').classList.add('h-20', 'w-20');
    burstLayer.appendChild(central);

    // Burst of smaller hearts flying outward
    const colors = ['text-pink-400', 'text-rose-400', 'text-fuchsia-400', 'text-pink-300', 'text-rose-300'];
    const count = 6;
    for (let i = 0; i < count; i++) {
        const particle = template.content.firstElementChild.cloneNode(true);
        const angle = (i / count) * Math.PI * 2 + (Math.random() - 0.5) * 0.8;
        const distance = 50 + Math.random() * 80;
        const dx = Math.cos(angle) * distance;
        const dy = Math.sin(angle) * distance;

        particle.style.left = `calc(${xPct}% + ${dx}px)`;
        particle.style.top = `calc(${yPct}% + ${dy}px)`;
        particle.style.transform = 'translate(-50%, -50%)';
        particle.style.setProperty('--tx', `${dx}px`);
        particle.style.setProperty('--ty', `${dy}px`);
        particle.classList.add('clipzy-like-particle');
        particle.classList.add(colors[i % colors.length]);
        particle.querySelector('svg').classList.add('h-8', 'w-8');
        burstLayer.appendChild(particle);
    }

    window.setTimeout(() => { burstLayer.innerHTML = ''; }, 1000);
};

const setRangeFill = (input, value, color = 'var(--accent)') => {
    if (!input) return;
    const vertical = input.hasAttribute('data-feed-volume');
    const v = Math.max(0, Math.min(100, Number(value) || 0));
    const dir = vertical ? 'to top' : 'to right';
    const empty = 'rgba(255,255,255,0.22)';
    input.style.background = `linear-gradient(${dir}, ${color} 0%, ${color} ${v}%, ${empty} ${v}%, ${empty} 100%)`;
};

const VOLUME_LEVELS = {
    muted: 0,
    low: 0.3,
    medium: 0.65,
    high: 1,
};

const VOLUME_STORAGE_KEY = 'feedVolume';

const getSavedVolumeState = () => {
    let state = null;
    try {
        state = JSON.parse(localStorage.getItem(VOLUME_STORAGE_KEY));
    } catch {
        state = null;
    }
    const volume = Number(state?.volume);
    return {
        volume: Number.isFinite(volume) && volume >= 0 && volume <= 1 ? volume : 0.65,
        muted: typeof state?.muted === 'boolean' ? state.muted : true,
    };
};

const saveVolumeState = (volume, muted) => {
    const v = Math.max(0, Math.min(1, Number(volume)));
    try {
        localStorage.setItem(VOLUME_STORAGE_KEY, JSON.stringify({ volume: v, muted: !!muted }));
    } catch {
        // localStorage non disponibile, ignora
    }
};

const applyVolumeToVideo = (video) => {
    if (!video) return;
    const { volume, muted } = getSavedVolumeState();
    video.volume = volume;
    video.muted = muted;
};

const VOLUME_LEVEL_LABELS = {
    muted: 'Muto',
    low: 'Basso',
    medium: 'Medio',
    high: 'Alto',
};

const getVolumeLevel = (video) => {
    if (video.muted || video.volume === 0) return 'muted';
    if (video.volume < 0.45) return 'low';
    if (video.volume < 0.85) return 'medium';
    return 'high';
};

const cycleVolume = (video, article) => {
    if (!video) return;
    const levels = ['muted', 'low', 'medium', 'high'];
    const next = levels[(levels.indexOf(getVolumeLevel(video)) + 1) % levels.length];
    video.muted = next === 'muted';
    if (next !== 'muted') video.volume = VOLUME_LEVELS[next];
    saveVolumeState(video.volume, video.muted);
    syncVideoUi(article, video);
};

const averageColorFromCanvas = (canvas) => {
    try {
        const ctx = canvas.getContext('2d', { willReadFrequently: true });
        if (!ctx) return null;
        const data = ctx.getImageData(0, 0, canvas.width, canvas.height).data;
        let r = 0, g = 0, b = 0, count = 0;
        for (let i = 0; i < data.length; i += 4) {
            if (data[i + 3] < 128) continue;
            const br = 0.2126 * data[i] + 0.7152 * data[i + 1] + 0.0722 * data[i + 2];
            if (br < 14 || br > 242) continue; // skippa le barre nere/bianche (letterbox)
            r += data[i]; g += data[i + 1]; b += data[i + 2]; count++;
        }
        return count ? { r: Math.round(r / count), g: Math.round(g / count), b: Math.round(b / count) } : null;
    } catch {
        return null;
    }
};

const rgbToHsl = (r, g, b) => {
    r /= 255; g /= 255; b /= 255;
    const max = Math.max(r, g, b), min = Math.min(r, g, b);
    const l = (max + min) / 2;
    let h = 0, s = 0;
    const d = max - min;
    if (d) {
        s = l > 0.5 ? d / (2 - max - min) : d / (max + min);
        if (max === r) h = ((g - b) / d + (g < b ? 6 : 0)) / 6;
        else if (max === g) h = ((b - r) / d + 2) / 6;
        else h = ((r - g) / d + 4) / 6;
    }
    return { h: h * 360, s, l };
};

const hslToRgb = (h, s, l) => {
    h = ((h % 360) + 360) % 360 / 360;
    let r, g, b;
    if (!s) { r = g = b = l; }
    else {
        const hue2rgb = (p, q, t) => {
            if (t < 0) t += 1;
            if (t > 1) t -= 1;
            if (t < 1 / 6) return p + (q - p) * 6 * t;
            if (t < 1 / 2) return q;
            if (t < 2 / 3) return p + (q - p) * (2 / 3 - t) * 6;
            return p;
        };
        const q = l < 0.5 ? l * (1 + s) : l + s - l * s;
        const p = 2 * l - q;
        r = hue2rgb(p, q, h + 1 / 3);
        g = hue2rgb(p, q, h);
        b = hue2rgb(p, q, h - 1 / 3);
    }
    return [Math.round(r * 255), Math.round(g * 255), Math.round(b * 255)];
};

const sampleImageColor = (src) => {
    return new Promise((resolve) => {
        if (!src) { resolve(null); return; }
        const img = new Image();
        img.crossOrigin = 'anonymous';
        img.onload = () => {
            try {
                const canvas = document.createElement('canvas');
                canvas.width = 16;
                canvas.height = 16;
                canvas.getContext('2d').drawImage(img, 0, 0, 16, 16);
                resolve(averageColorFromCanvas(canvas));
            } catch { resolve(null); }
        };
        img.onerror = () => resolve(null);
        img.src = src;
    });
};

const sampleVideoColor = (video) => {
    return new Promise((resolve) => {
        if (!video || video.readyState < 2) { resolve(null); return; }
        try {
            const canvas = document.createElement('canvas');
            canvas.width = 16;
            canvas.height = 16;
            canvas.getContext('2d', { willReadFrequently: true }).drawImage(video, 0, 0, 16, 16);
            resolve(averageColorFromCanvas(canvas));
        } catch { resolve(null); }
    });
};

const applyAmbientGlow = (glow, color) => {
    if (!glow || !color) return;
    const { h, s, l } = rgbToHsl(color.r, color.g, color.b);
    const [r2, g2, b2] = hslToRgb(h + 32, Math.min(1, s * 1.25), Math.max(0, l - 0.22));
    const c1 = `rgba(${color.r},${color.g},${color.b},0.55)`;
    const c2 = `rgba(${r2},${g2},${b2},0.3)`;
    glow.style.background = `radial-gradient(ellipse at center, ${c1} 0%, ${c2} 42%, transparent 72%)`;
};

const initAmbientGlow = (scope = document) => {
    scope.querySelectorAll('[data-ambient-glow]').forEach((glow) => {
        if (glow.dataset.glowBound === '1') return;
        glow.dataset.glowBound = '1';

        const article = glow.closest('[data-feed-row]');
        const video = article?.querySelector('[data-feed-video]');

        if (!video) {
            const carousel = article?.querySelector('[data-photo-carousel]');
            const sampleCarousel = () => {
                const img = carousel?.querySelector('[data-carousel-slide]:not(.opacity-0) img')
                    ?? article?.querySelector('[data-carousel-slide="0"] img');
                if (img) sampleImageColor(img.currentSrc || img.src).then((c) => applyAmbientGlow(glow, c));
            };
            sampleCarousel();
            carousel?.addEventListener('click', () => setTimeout(sampleCarousel, 700), true);
            return;
        }

        let lastSample = 0;
        const sample = () => {
            sampleVideoColor(video).then((color) => {
                if (color) return applyAmbientGlow(glow, color);
                const poster = video.getAttribute('poster');
                if (poster) return sampleImageColor(poster).then((c) => applyAmbientGlow(glow, c));
            });
        };

        if (video.readyState >= 2) {
            sample();
        } else {
            video.addEventListener('loadeddata', sample, { once: true });
        }
        video.addEventListener('seeked', sample);
        video.addEventListener('timeupdate', () => {
            if (video.paused) return;
            const now = performance.now();
            if (now - lastSample < 2000) return;
            lastSample = now;
            sample();
        });
    });
};

const syncVideoUi = (article, video) => {
    if (!article || !video) {
        return;
    }

    const progress = article.querySelector('[data-feed-progress]');
    const time = article.querySelector('[data-feed-time]');
    const duration = article.querySelector('[data-feed-duration]');
    const volume = article.querySelector('[data-feed-volume]');
    const playIcon = article.querySelector('[data-play-icon=\"play\"]');
    const pauseIcon = article.querySelector('[data-play-icon=\"pause\"]');
    const muteButton = article.querySelector('[data-feed-control="mute"]');
    const playButtons = article.querySelectorAll('[data-feed-control="play"]');
    const audioLabels = article.querySelectorAll('[data-audio-label]');
    const overlayButton = getOverlayPlayButton(article);
    const overlayPlay = overlayButton?.querySelector('[data-overlay-icon="play"]');
    const overlayPause = overlayButton?.querySelector('[data-overlay-icon="pause"]');

    if (progress && Number.isFinite(video.duration) && video.duration > 0) {
        progress.value = String((video.currentTime / video.duration) * 100);
        setRangeFill(progress, progress.value);
    }

    if (time) {
        time.textContent = formatVideoTime(video.currentTime);
    }

    if (duration && Number.isFinite(video.duration) && video.duration > 0) {
        duration.textContent = formatVideoTime(video.duration);
    }

    if (volume) {
        volume.value = String(Math.round((video.muted ? 0 : video.volume) * 100));
        setRangeFill(volume, volume.value);
    }

    playIcon?.classList.toggle('hidden', !video.paused);
    pauseIcon?.classList.toggle('hidden', video.paused);
    playButtons.forEach((button) => {
        const isPaused = video.paused;
        button.setAttribute('aria-pressed', isPaused ? 'false' : 'true');
        button.setAttribute('aria-label', isPaused ? 'Riproduci reel' : 'Metti in pausa');
        if (!button.querySelector('svg')) {
            button.textContent = isPaused ? 'Play' : 'Pausa';
        }
    });

    if (overlayButton) {
        const isPaused = video.paused;
        overlayButton.classList.toggle('hidden', !isPaused);
        overlayButton.classList.toggle('flex', isPaused);
        overlayPlay?.classList.toggle('hidden', !isPaused);
        overlayPause?.classList.toggle('hidden', isPaused);
        overlayButton.setAttribute('aria-label', isPaused ? 'Riproduci reel' : 'Metti in pausa');
    }

    if (muteButton) {
        const level = getVolumeLevel(video);
        const isMuted = level === 'muted';
        muteButton.dataset.muted = isMuted ? '1' : '0';
        muteButton.querySelectorAll('[data-volume-icon]').forEach((icon) => {
            icon.classList.toggle('hidden', icon.dataset.volumeIcon !== level);
        });
        const volumeLabel = muteButton.querySelector('[data-volume-icon-label]');
        if (volumeLabel) {
            volumeLabel.textContent = VOLUME_LEVEL_LABELS[level];
        }
        muteButton.setAttribute('aria-label', `Volume: ${VOLUME_LEVEL_LABELS[level]}`);
        muteButton.setAttribute('aria-pressed', isMuted ? 'false' : 'true');
        muteButton.querySelector('[data-audio-icon="muted"]')?.classList.toggle('hidden', !isMuted);
        muteButton.querySelector('[data-audio-icon="volume"]')?.classList.toggle('hidden', isMuted);
        const contextMenu = getContextMenu(article);
        contextMenu?.querySelector('[data-context-audio-icon="muted"]')?.classList.toggle('hidden', !isMuted);
        contextMenu?.querySelector('[data-context-audio-icon="volume"]')?.classList.toggle('hidden', isMuted);
        audioLabels.forEach((button) => {
            const label = button.querySelector('span');
            if (label) {
                label.textContent = isMuted ? 'Audio Off' : 'Audio On';
            } else if (!button.querySelector('svg')) {
                button.textContent = isMuted ? 'Audio Off' : 'Audio On';
            }
            button.setAttribute('aria-pressed', isMuted ? 'false' : 'true');
        });
    }
};

const trackView = (wrapper) => {
    const viewUrl = wrapper?.dataset.videoId ? `/videos/${wrapper.dataset.videoId}/view` : null;

    if (!viewUrl || wrapper.dataset.viewTracked) {
        return;
    }

    wrapper.dataset.viewTracked = '1';

    fetch(viewUrl, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            Accept: 'application/json',
        },
    }).catch(() => {});
};

let feedVideoObserver = null;

const playVisibleVideos = () => {
    const items = document.querySelectorAll('[data-feed-video]:not([data-observed])');

    if (!items.length) {
        return;
    }

    if (!feedVideoObserver) {
        feedVideoObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                const video = entry.target;
                const wrapper = video.closest('[data-video-id]');

                if (entry.isIntersecting) {
                    const tryPlay = () => {
                        video.play().catch(() => {
                            if (video.paused && !video.dataset.retryPending) {
                                video.dataset.retryPending = '1';
                                const onReady = () => {
                                    delete video.dataset.retryPending;
                                    video.removeEventListener('canplay', onReady);
                                    video.removeEventListener('loadeddata', onReady);
                                    if (!video.paused) return;
                                    video.play().catch(() => {});
                                };
                                video.addEventListener('canplay', onReady, { once: true });
                                video.addEventListener('loadeddata', onReady, { once: true });
                                setTimeout(() => {
                                    video.removeEventListener('canplay', onReady);
                                    video.removeEventListener('loadeddata', onReady);
                                    delete video.dataset.retryPending;
                                }, 8000);
                            }
                        });
                    };
                    tryPlay();
                    trackView(wrapper);
                } else {
                    video.pause();
                    delete video.dataset.retryPending;
                }

                syncVideoUi(wrapper, video);
            });
        }, { threshold: 0.7 });
    }

    items.forEach((video) => {
        video.dataset.observed = '1';
        feedVideoObserver.observe(video);
    });
};

const revealPhotoItems = () => {
    const items = document.querySelectorAll('[data-photo-reveal]');

    if (!items.length) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.target.querySelector('[data-photo-carousel]')) return;

            if (entry.isIntersecting) {
                entry.target.classList.add('in-view');
            } else {
                entry.target.classList.remove('in-view');
            }
        });
    }, { threshold: 0.3 });

    items.forEach((el) => observer.observe(el));
};

const rebuildRepostOverlay = (overlay, data) => {
    const avatarsBox = overlay.querySelector('[data-repost-avatars]');
    const labelBox = overlay.querySelector('[data-repost-label]');

    if (avatarsBox) {
        avatarsBox.innerHTML = '';
        (data.avatars || []).slice(0, 4).forEach((avatar) => {
            const item = document.createElement('span');
            item.className = 'h-6 w-6 overflow-hidden rounded-full ring-2 ring-black/70';
            if (avatar && avatar.url) {
                const img = document.createElement('img');
                img.src = avatar.url;
                img.alt = '';
                img.className = 'h-full w-full object-cover';
                item.appendChild(img);
            } else {
                const initials = document.createElement('span');
                initials.className = 'flex h-full w-full items-center justify-center bg-gradient-to-br from-cyan-400 to-rose-500 text-[8px] font-bold text-white';
                initials.textContent = (avatar && avatar.initials) || '';
                item.appendChild(initials);
            }
            avatarsBox.appendChild(item);
        });
    }

    if (labelBox) {
        labelBox.textContent = data.label || '';
    }
};

const ACTION_VARIANTS = {
    like: {
        grid: { on: ['text-rose-500'], off: ['text-white', 'hover:text-rose-400'] },
        pill: { on: ['bg-(--accent)/15', 'text-(--accent)'], off: ['bg-white/[0.06]', 'text-white', 'hover:bg-white/[0.1]'] },
        card: { on: ['border-rose-500/30', 'bg-rose-500/20', 'text-rose-400'], off: [] },
    },
    save: {
        grid: { on: ['text-yellow-400'], off: ['text-white', 'hover:text-yellow-400'] },
        pill: { on: ['bg-yellow-500/15', 'text-yellow-400'], off: ['bg-white/[0.06]', 'text-white', 'hover:bg-white/[0.1]'] },
        card: { on: ['border-yellow-500/30', 'bg-yellow-500/20', 'text-yellow-400'], off: [] },
    },
    repost: {
        grid: { on: ['text-(--accent)'], off: ['text-white', 'hover:text-(--accent)'] },
        pill: { on: ['bg-(--accent)/15', 'text-(--accent)'], off: ['bg-white/[0.06]', 'text-white', 'hover:bg-white/[0.1]'] },
        card: { on: ['border-(--accent)/30', 'bg-(--accent)/20', 'text-(--accent)'], off: [] },
    },
};

const setActionState = (button, kind, on) => {
    if (!button) return;

    const table = ACTION_VARIANTS[kind];
    if (!table) return;

    const remove = new Set();
    Object.values(table).forEach((variant) => {
        variant.on.forEach((cls) => remove.add(cls));
        variant.off.forEach((cls) => remove.add(cls));
    });
    remove.forEach((cls) => button.classList.remove(cls));

    const variant = button.dataset.variant
        || (button.classList.contains('flex-col') ? 'grid' : 'pill');
    const target = (table[variant] || table.pill);
    (on ? target.on : target.off).forEach((cls) => button.classList.add(cls));

    button.setAttribute('aria-pressed', on ? 'true' : 'false');
};

const bindAsyncForms = () => {
    document.querySelectorAll('[data-async-form]').forEach((form) => {
        if (form.dataset.bound === '1') {
            return;
        }

        form.dataset.bound = '1';

        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            const payload = await submitAsyncForm(form);

            if (payload === false) {
                return;
            }

            if (!payload) {
                return;
            }
            const countTarget = form.dataset.countTarget ? document.querySelector(form.dataset.countTarget) : null;

            if (countTarget && typeof payload.count !== 'undefined') {
                countTarget.textContent = payload.count;
            }

            if (typeof payload.liked !== 'undefined') {
                const videoLikeButton = form.querySelector('[data-like-button]');
                const commentLikeButton = form.querySelector('[data-comment-like-button]');

                if (videoLikeButton) {
                    setActionState(videoLikeButton, 'like', payload.liked);

                    const svg = videoLikeButton.querySelector('svg');
                    if (svg) {
                        svg.setAttribute('fill', payload.liked ? 'currentColor' : 'none');
                        const g = svg.querySelector('g');
                        if (g) {
                            g.setAttribute('fill', payload.liked ? 'currentColor' : 'none');
                        }
                    }
                }

                if (commentLikeButton) {
                    commentLikeButton.classList.toggle('text-rose-500', payload.liked);
                    commentLikeButton.classList.toggle('dark:text-rose-300', payload.liked);
                    commentLikeButton.classList.toggle('text-zinc-500', !payload.liked);
                    commentLikeButton.classList.toggle('dark:text-zinc-400', !payload.liked);
                    commentLikeButton.setAttribute('aria-pressed', payload.liked ? 'true' : 'false');
                }
            }

            if (typeof payload.saved !== 'undefined') {
                const saveButton = form.querySelector('[data-save-button]');

                if (saveButton) {
                    setActionState(saveButton, 'save', payload.saved);

                    const svg = saveButton.querySelector('svg');
                    if (svg) {
                        svg.setAttribute('fill', payload.saved ? 'currentColor' : 'none');
                        const g = svg.querySelector('g');
                        if (g) {
                            g.setAttribute('fill', payload.saved ? 'currentColor' : 'none');
                        }
                    }
                }

                if (form.dataset.saveLabelTarget) {
                    const label = document.querySelector(form.dataset.saveLabelTarget);
                    if (label) {
                        label.textContent = payload.saved ? window.i18n.remove : window.i18n.save;
                    }
                }
            }

            if (typeof payload.following !== 'undefined' && form.dataset.followLabelTarget) {
                const followLabel = document.querySelector(form.dataset.followLabelTarget);
                const followButton = form.querySelector('button[type="submit"]');

                if (followLabel) {
                    followLabel.textContent = payload.following ? 'Following' : 'Subscribe';
                }

                if (followButton) {
                    const offClasses = (form.dataset.followOff || '').split(/\s+/).filter(Boolean);
                    const onClasses = (form.dataset.followOn || '').split(/\s+/).filter(Boolean);

                    [...offClasses, ...onClasses].forEach((cls) => followButton.classList.remove(cls));
                    (payload.following ? onClasses : offClasses).forEach((cls) => followButton.classList.add(cls));
                }
            }

            if (typeof payload.reposted !== 'undefined') {
                const article = form.closest('[data-feed-row]');
                const overlay = article?.querySelector('[data-repost-overlay]');
                const tastino = article?.querySelector('[data-repost-tastino]');

                article?.querySelectorAll('[data-repost-button]').forEach((repostButton) => {
                    setActionState(repostButton, 'repost', payload.reposted);
                });

                if (tastino) {
                    tastino.classList.toggle('hidden', false);
                    const tastinoBtn = tastino.querySelector('button[type="submit"]');
                    if (tastinoBtn) {
                        tastinoBtn.classList.toggle('border-(--accent)/60', payload.reposted);
                        tastinoBtn.classList.toggle('bg-(--accent)/25', payload.reposted);
                        tastinoBtn.classList.toggle('text-(--accent)', payload.reposted);
                        tastinoBtn.classList.toggle('hover:bg-(--accent)/35', payload.reposted);
                        tastinoBtn.classList.toggle('border-white/10', !payload.reposted);
                        tastinoBtn.classList.toggle('bg-black/45', !payload.reposted);
                        tastinoBtn.classList.toggle('text-white', !payload.reposted);
                        tastinoBtn.classList.toggle('hover:bg-black/70', !payload.reposted);
                        tastinoBtn.setAttribute('aria-label',
                            payload.reposted ? 'Rimuovi ripubblicazione' : 'Ripubblica');
                        tastinoBtn.setAttribute('title',
                            payload.reposted ? 'Rimuovi ripubblicazione' : 'Ripubblica');
                    }
                }

                if (overlay) {
                    const overlayData = payload.overlay && typeof payload.overlay === 'object' ? payload.overlay : {};
                    const overlayCount = typeof overlayData.count === 'number'
                        ? overlayData.count
                        : (typeof payload.count === 'number' ? payload.count : 0);

                    if (overlayCount > 0) {
                        rebuildRepostOverlay(overlay, overlayData);
                        overlay.classList.remove('hidden');
                        overlay.classList.add('flex');
                    } else {
                        overlay.classList.add('hidden');
                        overlay.classList.remove('flex');
                    }
                }

                showToast(payload.reposted ? 'Reel ripubblicato' : 'Ripubblicazione rimossa');

                if (typeof Livewire !== 'undefined') {
                    Livewire.dispatch('repost-changed');
                }
            }

            if (payload.html && form.dataset.commentListTarget) {
                const commentList = document.querySelector(form.dataset.commentListTarget);
                const commentInput = form.querySelector('[data-comment-input]');

                commentList?.insertAdjacentHTML('afterbegin', payload.html);
                renderEmojiInElement(commentList?.firstElementChild);

                if (commentInput) {
                    commentInput.value = '';
                }

                if (form.hasAttribute('data-reply-form')) {
                    form.classList.add('hidden');
                    form.classList.remove('flex');
                }

                bindAsyncForms();
            }

            if (typeof payload.success !== 'undefined') {
                if (payload.message) {
                    showToast(payload.message, payload.success ? undefined : 'error');
                }

                if (payload.success) {
                    const reportModal = form.closest('[data-report-modal]');
                    reportModal?.classList.add('hidden');
                    reportModal?.classList.remove('flex');
                }
            }
        });
    });
};

const submitAsyncForm = async (form) => {
    const response = await fetch(form.action, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            Accept: 'application/json',
        },
        body: new FormData(form),
        redirect: 'follow',
    });

    if (response.redirected && response.url.includes('/login')) {
        window.location.href = response.url;
        return false;
    }

    if (response.status === 401 || response.status === 419) {
        window.location.href = '/login';
        return false;
    }

    if (!response.ok) {
        return null;
    }

    try {
        return await response.json();
    } catch {
        return null;
    }
};

const bindFeedPagination = () => {
    const loadMoreButton = document.querySelector('[data-load-more]');
    const feed = document.querySelector('[data-feed]');

    if (!loadMoreButton || !feed || loadMoreButton.dataset.bound === '1') {
        return;
    }

    loadMoreButton.dataset.bound = '1';

    loadMoreButton.addEventListener('click', async () => {
        const nextPage = loadMoreButton.dataset.nextPage;

        if (!nextPage) {
            return;
        }

        const response = await fetch(nextPage, {
            headers: { Accept: 'application/json' },
        });

        const payload = await response.json();
        feed.insertAdjacentHTML('beforeend', payload.html);
        loadMoreButton.dataset.nextPage = payload.next_page || '';

        if (!payload.next_page) {
            loadMoreButton.remove();
        }

        bindAsyncForms();
        bindFeedControls();
        bindShareButtons();
        bindMoreMenus();
        initShareModal();
        initRepostModal();
        bindVideoInterface();
        bindReelCardPreviews();
        bindContextMenus();
        initPhotoCarousels(feed);
        initCommentToolbar();
        initAmbientGlow();
        applyPlaybackSpeed(feed);
        playVisibleVideos();
    });
};

const bindShareButtons = () => {
    const closeShareMenus = () => {
        document.querySelectorAll('[id^="share-menu-"]').forEach((menu) => menu.classList.add('hidden'));
    };

    document.querySelectorAll('[data-share-url]').forEach((button) => {
        if (button.dataset.bound === '1' || button.hasAttribute('data-share-modal')) {
            return;
        }

        button.dataset.bound = '1';
        button.addEventListener('click', async () => {
            const shareUrl = button.dataset.shareUrl;
            if (!shareUrl) {
                return;
            }

            const absoluteUrl = new URL(shareUrl, window.location.origin).toString();
            const menuId = button.dataset.shareMenuTarget;
            const menu = menuId ? document.getElementById(menuId) : null;

            if (menu) {
                closeShareMenus();
                menu.classList.toggle('hidden');
                menu.querySelectorAll('[data-share-social]').forEach((item) => {
                    if (item.dataset.bound === '1') {
                        return;
                    }
                    item.dataset.bound = '1';
                    item.addEventListener('click', async (event) => {
                        event.preventDefault();
                        const channel = item.dataset.shareSocial;
                        if (channel === 'copy') {
                            await copyToClipboard(absoluteUrl);
                        } else {
                            window.open(buildSocialUrl(channel, absoluteUrl), '_blank', 'noopener,noreferrer');
                        }
                        await trackShare(button);
                        closeShareMenus();
                    });
                });
                return;
            }

            if (navigator.share) {
                try {
                    await navigator.share({ title: 'Clipzy', url: absoluteUrl });
                    await trackShare(button);
                    return;
                } catch {}
            }

            if (await copyToClipboard(absoluteUrl)) {
                await trackShare(button);
            }
        });
    });

    if (!document.body.dataset.shareMenusBound) {
        document.body.dataset.shareMenusBound = '1';
        document.addEventListener('click', (event) => {
            if (!event.target.closest('[data-share-menu-target]') && !event.target.closest('[id^="share-menu-"]')) {
                closeShareMenus();
            }
        });
    }
};

const PLAYBACK_PREFS_KEY = 'clipzy_playback_prefs';

const getPlaybackPrefs = () => {
    try {
        return JSON.parse(localStorage.getItem(PLAYBACK_PREFS_KEY)) || {};
    } catch {
        return {};
    }
};

const setPlaybackPref = (key, value) => {
    const prefs = getPlaybackPrefs();
    prefs[key] = value;
    try {
        localStorage.setItem(PLAYBACK_PREFS_KEY, JSON.stringify(prefs));
    } catch {}
};

const applyPlaybackSpeed = (scope = document, speed) => {
    const value = Number(speed || getPlaybackPrefs().speed || 1);
    scope.querySelectorAll('[data-feed-video]').forEach((video) => {
        video.playbackRate = value;
    });
};

const applyQualityToSource = (source, quality) => {
    if (!source) return;
    source.dataset.quality = quality;
    if (quality === 'auto') {
        source.removeAttribute('data-quality-locked');
    } else {
        source.dataset.qualityLocked = quality;
    }
};

const bindMoreMenus = () => {
    const closeMoreMenus = () => {
        document.querySelectorAll('[id^="more-menu-"]').forEach((menu) => menu.classList.add('hidden'));
    };

    const closeSubmenus = () => {
        document.querySelectorAll('[data-submenu]').forEach((sub) => {
            sub.classList.add('hidden');
            sub.parentElement?.querySelector('[data-submenu-chevron]')?.classList.remove('rotate-180');
        });
    };

    document.querySelectorAll('[data-more-menu-target]').forEach((button) => {
        if (button.dataset.bound === '1') {
            return;
        }
        button.dataset.bound = '1';
        button.addEventListener('click', (event) => {
            event.stopPropagation();
            const menuId = button.dataset.moreMenuTarget;
            const menu = menuId ? document.getElementById(menuId) : null;
            if (!menu) {
                return;
            }
            closeMoreMenus();
            closeSubmenus();
            menu.classList.toggle('hidden');
        });
    });

    document.querySelectorAll('[data-more-submenu]').forEach((toggle) => {
        if (toggle.dataset.bound === '1') {
            return;
        }
        toggle.dataset.bound = '1';
        toggle.addEventListener('click', (event) => {
            event.stopPropagation();
            const submenu = document.getElementById(toggle.dataset.moreSubmenu);
            if (!submenu) {
                return;
            }
            closeSubmenus();
            submenu.classList.toggle('hidden');
            toggle.querySelector('[data-submenu-chevron]')?.classList.toggle('rotate-180');
        });
    });

    const setOptionCheck = (check, active) => {
        if (active) {
            check.removeAttribute('hidden');
        } else {
            check.setAttribute('hidden', '');
        }
    };

    const syncQualityCheckmarks = (scope = document) => {
        const quality = getPlaybackPrefs().quality || 'auto';
        scope.querySelectorAll('[data-quality-option]').forEach((option) => {
            const check = option.querySelector('[data-option-check]');
            if (check) {
                setOptionCheck(check, option.dataset.qualityOption === quality);
            }
        });
    };

    const syncSpeedCheckmarks = (scope = document) => {
        const speed = getPlaybackPrefs().speed || 1;
        scope.querySelectorAll('[data-speed-option]').forEach((option) => {
            const check = option.querySelector('[data-option-check]');
            if (check) {
                setOptionCheck(check, String(Number(option.dataset.speedOption)) === String(Number(speed)));
            }
        });
        scope.querySelectorAll('[data-speed-current]').forEach((label) => {
            label.textContent = `${Number(speed)}x`;
        });
    };

    document.querySelectorAll('[data-quality-option]').forEach((option) => {
        if (option.dataset.bound === '1') {
            return;
        }
        option.dataset.bound = '1';
        option.addEventListener('click', (event) => {
            event.stopPropagation();
            const quality = option.dataset.qualityOption;
            setPlaybackPref('quality', quality);
            const article = option.closest('[data-feed-row]');
            applyQualityToSource(article?.querySelector('source[data-quality]'), quality);
            syncQualityCheckmarks();
            showToast(quality === 'auto' ? 'QualitÃ : automatica' : `QualitÃ : ${quality}p`);
        });
    });

    document.querySelectorAll('[data-speed-option]').forEach((option) => {
        if (option.dataset.bound === '1') {
            return;
        }
        option.dataset.bound = '1';
        option.addEventListener('click', (event) => {
            event.stopPropagation();
            const speed = Number(option.dataset.speedOption);
            setPlaybackPref('speed', speed);
            const article = option.closest('[data-feed-row]');
            applyPlaybackSpeed(article ? article : document, speed);
            syncSpeedCheckmarks();
            showToast(`VelocitÃ : ${speed}x`);
        });
    });

    document.querySelectorAll('[data-more-action="copy-link"]').forEach((button) => {
        if (button.dataset.bound === '1') {
            return;
        }
        button.dataset.bound = '1';
        button.addEventListener('click', async () => {
            const shareUrl = button.dataset.shareUrl;
            if (shareUrl) {
                const copied = await copyToClipboard(new URL(shareUrl, window.location.origin).toString());
                if (copied) {
                    showToast('Link copiato negli appunti');
                }
            }
            await trackShare(button);
            closeMoreMenus();
        });
    });

    document.querySelectorAll('[data-more-action]').forEach((button) => {
        if (button.dataset.bound === '1') {
            return;
        }
        button.dataset.bound = '1';
        button.addEventListener('click', () => {
            const action = button.dataset.moreAction;
            const article = button.closest('[data-feed-row]');
            closeMoreMenus();

            if (action === 'floating-player') {
                toggleFloatingPlayer(article);
                return;
            }

            if (action === 'report') {
                const modal = article?.querySelector('[data-report-modal]');
                if (!modal) {
                    return;
                }
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                return;
            }

            if (action === 'not-interested' || action === 'hide-type') {
                const videoId = article?.dataset.videoId;
                if (!videoId) {
                    return;
                }
                const endpoint = `/videos/${videoId}/${action === 'not-interested' ? 'hide' : 'hide-type'}`;
                fetch(endpoint, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        Accept: 'application/json',
                    },
                })
                    .then((response) => {
                        if (!response.ok) {
                            throw new Error();
                        }
                        article.classList.add('opacity-0', 'scale-95');
                        window.setTimeout(() => article.remove(), 320);
                        showToast(action === 'not-interested' ? 'Non ti mostreremo piÃ¹ questo reel.' : 'Ti mostreremo meno reel di questo tipo.');
                    })
                    .catch(() => showToast('Impossibile completare l\'operazione.', 'error'));
                return;
            }
        });
    });

    document.querySelectorAll('[data-close-report-modal]').forEach((button) => {
        if (button.dataset.bound === '1') {
            return;
        }
        button.dataset.bound = '1';
        button.addEventListener('click', () => {
            const modal = button.closest('[data-report-modal]');
            modal?.classList.add('hidden');
            modal?.classList.remove('flex');
        });
    });

    syncQualityCheckmarks();
    syncSpeedCheckmarks();

    if (!document.body.dataset.moreMenusBound) {
        document.body.dataset.moreMenusBound = '1';
        document.addEventListener('click', (event) => {
            if (!event.target.closest('[data-more-menu-target]') && !event.target.closest('[id^="more-menu-"]')) {
                closeMoreMenus();
            }
        });
    }
};

const floatingPlayer = { container: null, video: null, link: null, inited: false };

const initFloatingPlayer = () => {
    if (floatingPlayer.inited) {
        return floatingPlayer;
    }
    floatingPlayer.inited = true;
    floatingPlayer.container = document.querySelector('[data-floating-player]');
    floatingPlayer.video = floatingPlayer.container?.querySelector('[data-floating-video]');
    floatingPlayer.link = floatingPlayer.container?.querySelector('[data-floating-link]');
    floatingPlayer.container?.querySelector('[data-close-floating-player]')?.addEventListener('click', closeFloatingPlayer);
    floatingPlayer.video?.addEventListener('click', (event) => {
        event.preventDefault();
        event.stopPropagation();
        if (floatingPlayer.video.paused) {
            floatingPlayer.video.play().catch(() => {});
        } else {
            floatingPlayer.video.pause();
        }
    });
    floatingPlayer.video?.addEventListener('play', syncFloatingPlayerState);
    floatingPlayer.video?.addEventListener('pause', syncFloatingPlayerState);
    return floatingPlayer;
};

const syncFloatingPlayerState = () => {
    const state = floatingPlayer.container?.querySelector('[data-floating-play-state]');
    state?.classList.toggle('opacity-0', !floatingPlayer.video?.paused);
    state?.classList.toggle('opacity-100', !!floatingPlayer.video?.paused);
};

const closeFloatingPlayer = () => {
    floatingPlayer.video?.pause();
    if (floatingPlayer.container) {
        floatingPlayer.container.style.display = 'none';
    }
};

const toggleFloatingPlayer = (article) => {
    initFloatingPlayer();
    const sourceVideo = article?.querySelector('[data-feed-video]');
    const container = floatingPlayer.container;

    if (!container || !floatingPlayer.video) {
        return;
    }

    if (container.style.display !== 'none') {
        closeFloatingPlayer();
        return;
    }

    if (!sourceVideo) {
        return;
    }

    const currentSrc = sourceVideo.currentSrc
        || sourceVideo.querySelector('source[data-quality]')?.getAttribute('src')
        || '';

    if (!currentSrc) {
        return;
    }

    floatingPlayer.video.src = currentSrc;
    floatingPlayer.video.playbackRate = sourceVideo.playbackRate;
    floatingPlayer.video.muted = sourceVideo.muted;
    floatingPlayer.video.volume = sourceVideo.volume;
    floatingPlayer.video.currentTime = sourceVideo.currentTime || 0;
    floatingPlayer.video.poster = sourceVideo.poster || '';

    const reelUrl = article.querySelector('[data-share-url]')?.dataset.shareUrl
        || article.querySelector('[data-reel-url]')?.dataset.reelUrl;
    if (floatingPlayer.link && reelUrl) {
        floatingPlayer.link.href = reelUrl;
    }

    container.style.display = 'flex';
    floatingPlayer.video.play().catch(() => {});
    syncFloatingPlayerState();
    sourceVideo.pause();
};

const initShareModal = () => {
    const modal = document.querySelector('[data-reel-share-modal]');
    if (!modal || modal.dataset.bound === '1') {
        return;
    }
    modal.dataset.bound = '1';

    const close = () => {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    };

    modal.querySelectorAll('[data-close-reel-share]').forEach((button) => button.addEventListener('click', close));

    const list = modal.querySelector('[data-share-recipients]');
    const search = modal.querySelector('[data-share-search]');
    const previewImg = modal.querySelector('[data-share-preview-img]');
    const previewTitle = modal.querySelector('[data-share-preview-title]');

    let recipients = [];
    let recipientsLoaded = false;
    let current = { url: '', videoId: null, videoTitle: '' };

    const renderRecipients = () => {
        const query = (search?.value || '').trim().toLowerCase();
        const items = recipients.filter((user) => {
            if (!query) {
                return true;
            }
            return user.name.toLowerCase().includes(query) || user.username.toLowerCase().includes(query);
        });

        if (!items.length) {
            list.innerHTML = `<p class="py-10 text-center text-[13px] text-zinc-500">${query ? window.i18n.no_results : window.i18n.no_friends}</p>`;
            return;
        }

        list.innerHTML = items.map((user) => {
            const avatar = user.avatar_url
                ? `<img src="${escapeHtml(user.avatar_url)}" alt="" class="h-10 w-10 rounded-full object-cover ring-2 ring-white/10">`
                : `<div class="flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br from-cyan-400 to-rose-500 text-[12px] font-bold text-white">${escapeHtml(user.initials || '?')}</div>`;
            return '<button type="button" data-share-recipient data-username="' + escapeHtml(user.username) + '" class="group flex w-full items-center gap-3 rounded-xl px-3 py-2 text-left transition-colors hover:bg-white/[0.06]">' +
                avatar +
                '<span class="min-w-0 flex-1"><span class="block truncate text-[13px] font-semibold text-white">' + escapeHtml(user.name) + '</span>' +
                '<span class="block truncate text-[12px] text-zinc-500">@' + escapeHtml(user.username) + '</span></span>' +
                '<span class="text-[12px] font-bold text-(--accent) opacity-0 transition-opacity group-hover:opacity-100">Invia</span>' +
            '</button>';
        }).join('');
    };

    const loadRecipients = async () => {
        if (recipientsLoaded) {
            renderRecipients();
            return;
        }
        try {
            const response = await fetch('/share/recipients', { headers: { Accept: 'application/json' } });
            if (!response.ok) {
                throw new Error();
            }
            const payload = await response.json();
            recipients = payload.users || [];
            recipientsLoaded = true;
            renderRecipients();
        } catch {
            list.innerHTML = '<p class="py-10 text-center text-[13px] text-zinc-500">' + window.i18n.recipients_error + '</p>';
        }
    };

    document.querySelectorAll('[data-share-modal="1"]').forEach((button) => {
        if (button.dataset.shareModalBound === '1') {
            return;
        }
        button.dataset.shareModalBound = '1';
        button.addEventListener('click', () => {
            current.videoId = button.dataset.shareVideoId || null;
            current.videoTitle = button.dataset.shareTitle || '';
            current.url = new URL(button.dataset.shareUrl || window.location.href, window.location.origin).toString();
            if (previewImg) previewImg.src = button.dataset.shareThumb || '';
            if (previewTitle) previewTitle.textContent = button.dataset.shareTitle || 'Reel';
            if (search) search.value = '';
            loadRecipients();
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            window.setTimeout(() => search?.focus(), 120);
        });
    });

    search?.addEventListener('input', renderRecipients);

    list?.addEventListener('click', async (event) => {
        const recipient = event.target.closest('[data-share-recipient]');
        if (!recipient || !current.videoId) {
            return;
        }

        const username = recipient.dataset.username;
        const formData = new FormData();
        formData.append('type', 'reel');
        formData.append('reel_id', current.videoId);
        formData.append('body', '');

        try {
            const response = await fetch(`/messages/@${username}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    Accept: 'application/json',
                },
                body: formData,
                redirect: 'follow',
            });
            if (response.redirected && response.url.includes('/login')) {
                window.location.href = response.url;
                return;
            }
            if (!response.ok) {
                throw new Error();
            }
            close();
            showToast(`Reel inviato a @${username}`);
        } catch {
            showToast('Impossibile inviare il reel.', 'error');
        }
    });

    modal.querySelectorAll('[data-share-social]').forEach((item) => {
        item.addEventListener('click', async (event) => {
            event.preventDefault();
            const channel = item.dataset.shareSocial;
            if (channel === 'copy') {
                const copied = await copyToClipboard(current.url);
                if (copied) {
                    showToast('Link copiato negli appunti');
                }
            } else if (current.url) {
                window.open(buildSocialUrl(channel, current.url), '_blank', 'noopener,noreferrer');
            }
        });
    });
};

const initRepostModal = () => {
    const closeAll = () => {
        document.querySelectorAll('[data-repost-dialog]').forEach((dialog) => {
            dialog.classList.add('hidden');
            dialog.classList.remove('flex');
        });
    };

    document.querySelectorAll('[data-repost-modal]').forEach((button) => {
        if (button.dataset.bound === '1') {
            return;
        }
        button.dataset.bound = '1';
        button.addEventListener('click', () => {
            const dialog = button.dataset.repostModal ? document.getElementById(button.dataset.repostModal) : null;
            if (!dialog) {
                return;
            }
            closeAll();
            dialog.classList.remove('hidden');
            dialog.classList.add('flex');
        });
    });

    document.querySelectorAll('[data-close-repost-modal]').forEach((button) => {
        if (button.dataset.bound === '1') {
            return;
        }
        button.dataset.bound = '1';
        button.addEventListener('click', closeAll);
    });
};

const togglePlayback = (article, video) => {
    if (!article || !video) {
        return;
    }

    if (video.paused) {
        video.play().catch(() => {});
    } else {
        video.pause();
    }

    syncVideoUi(article, video);
};

const copyToClipboard = async (text) => {
    if (navigator.clipboard?.writeText) {
        try {
            await navigator.clipboard.writeText(text);
            return true;
        } catch {
            // procedi con il fallback legacy
        }
    }
    try {
        const textarea = document.createElement('textarea');
        textarea.value = text;
        textarea.setAttribute('readonly', '');
        textarea.style.position = 'fixed';
        textarea.style.opacity = '0';
        document.body.appendChild(textarea);
        textarea.select();
        const ok = document.execCommand('copy');
        textarea.remove();
        return ok;
    } catch {
        return false;
    }
};

const copyShareLink = async (article) => {
    const shareButton = article?.querySelector('[data-share-url]');
    const shareUrl = shareButton?.dataset.shareUrl;

    if (!shareUrl) {
        return;
    }

    await copyToClipboard(new URL(shareUrl, window.location.origin).toString());
};

const triggerLike = (article, event, forceLike = false) => {
    const likeForm = article?.querySelector('[data-like-form]');
    const likeButton = likeForm?.querySelector('[data-like-button]');
    const stage = article?.querySelector('[data-player-stage]');

    if (stage && event) {
        const bounds = stage.getBoundingClientRect();
        spawnLikeParticle(article, (event.clientX - bounds.left) / bounds.width, (event.clientY - bounds.top) / bounds.height);
    } else {
        spawnLikeParticle(article);
    }

    if (!likeForm || !likeButton || likeForm.dataset.likePending === '1') {
        return;
    }

    if (forceLike && likeButton.getAttribute('aria-pressed') === 'true') {
        return;
    }

        likeForm.dataset.likePending = '1';
    submitAsyncForm(likeForm)
        .then((payload) => {
            if (payload === false) {
                return;
            }

            if (!payload) {
                return;
            }

            const countTarget = likeForm.dataset.countTarget ? document.querySelector(likeForm.dataset.countTarget) : null;

            if (countTarget && typeof payload.count !== 'undefined') {
                countTarget.textContent = payload.count;
            }

            if (typeof payload.liked !== 'undefined') {
                setActionState(likeButton, 'like', payload.liked);

                const svg = likeButton.querySelector('svg');
                if (svg) {
                    svg.setAttribute('fill', payload.liked ? 'currentColor' : 'none');
                }
            }
        })
        .finally(() => {
            window.setTimeout(() => delete likeForm.dataset.likePending, 200);
        });
};

const syncFullscreenUi = () => {
    document.querySelectorAll('[data-player-stage]').forEach((el) => {
        const active = el === document.fullscreenElement;
        const overlayBtn = el.querySelector('[data-fullscreen-overlay]');
        if (overlayBtn) {
            overlayBtn.classList.toggle('hidden', active);
        }
        if (!active) {
            el.classList.remove('fs-h', 'fs-turning');
            document.documentElement.classList.remove('fs-turn-active');
        }
        el.querySelectorAll('[data-feed-control="fullscreen"] svg').forEach((icon) => {
            icon.style.transform = active ? 'rotate(180deg)' : '';
        });
    });
};

const isHorizontalVideo = (stage) => {
    const video = stage.querySelector('[data-feed-video]');
    if (!video) return false;
    return video.videoWidth > 0
        ? video.videoWidth > video.videoHeight
        : getComputedStyle(video).objectFit === 'contain';
};

const animateFsRotate = (stage) => {
    if (!isHorizontalVideo(stage)) {
        stage.classList.remove('fs-turning');
        return;
    }

    // aggiungi il settle PRIMA di rimuovere fs-turning: nessun frame a dimensione normale
    stage.classList.add('fs-h', 'fs-rotate-in');
    stage.classList.remove('fs-turning');
    document.documentElement.classList.remove('fs-turn-active');

    window.setTimeout(() => stage.classList.remove('fs-rotate-in'), 650);
};

const enterFullscreen = (stage) => {
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const request = () => {
        stage.requestFullscreen?.()
            .then(() => animateFsRotate(stage))
            .catch(() => {
                stage.classList.remove('fs-turning');
                document.documentElement.classList.remove('fs-turn-active');
            });
    };

    if (isHorizontalVideo(stage) && !prefersReduced) {
        const rect = stage.getBoundingClientRect();
        // ruotato di -90Â° l'ingombro si scambia: serve la scala che copra tutto il viewport
        const scale = Math.max(window.innerWidth / rect.height, window.innerHeight / rect.width);
        stage.style.setProperty('--turn-scale', (Math.ceil(scale * 100) / 100).toFixed(2));
        document.documentElement.classList.add('fs-turn-active');
        stage.classList.add('fs-turning');
        window.setTimeout(request, 500);
        return;
    }

    request();
};

const toggleFullscreen = (article) => {
    const stage = article?.querySelector('[data-player-stage]');

    if (!stage || stage.dataset.fsBusy === '1') {
        return;
    }

    if (document.fullscreenElement === stage) {
        document.exitFullscreen().catch(() => {});
        return;
    }

    if (document.fullscreenElement) {
        stage.dataset.fsBusy = '1';
        document.exitFullscreen()
            .catch(() => {})
            .finally(() => {
                delete stage.dataset.fsBusy;
                enterFullscreen(stage);
            });
        return;
    }

    stage.dataset.fsBusy = '1';
    enterFullscreen(stage);
    window.setTimeout(() => delete stage.dataset.fsBusy, 1200);
};

// Variabili globali per la navigazione dinamica
let currentReelIndex = 0;
let autoScrollEnabled = false;
let autoScrollTimer = null;
let progressInterval = null;
const AUTO_SCROLL_DELAY = 10000; // 10 secondi

// Esponi le variabili globali per l'accesso dal DOM
window.autoScrollEnabled = autoScrollEnabled;

const getCurrentReel = () => {
    const feed = document.querySelector('[data-feed]');
    if (!feed) return null;

    const reels = Array.from(feed.querySelectorAll('[data-feed-row]'));
    if (reels.length === 0) return null;

    // Trova il reel attualmente visibile
    const viewportCenter = window.innerHeight / 2;
    let closestReel = null;
    let minDistance = Infinity;

    reels.forEach((reel, index) => {
        const rect = reel.getBoundingClientRect();
        const reelCenter = rect.top + rect.height / 2;
        const distance = Math.abs(reelCenter - viewportCenter);

        if (distance < minDistance) {
            minDistance = distance;
            closestReel = { element: reel, index };
        }
    });

    return closestReel;
};

const navigateToReel = (targetIndex, smooth = true) => {
    const feed = document.querySelector('[data-feed]');
    if (!feed) return;

    const reels = Array.from(feed.querySelectorAll('[data-feed-row]'));
    if (targetIndex < 0 || targetIndex >= reels.length) return;

    const targetReel = reels[targetIndex];
    currentReelIndex = targetIndex;

    targetReel.scrollIntoView({
        behavior: smooth ? 'smooth' : 'instant',
        block: 'start'
    });

    // Reset auto-scroll timer quando l'utente naviga manualmente
    if (autoScrollEnabled) {
        resetAutoScroll();
    }
};

const startProgressAnimation = () => {
    const progressBar = document.getElementById('auto-scroll-progress');
    if (!progressBar) return;

    stopProgressAnimation();

    if (autoScrollEnabled) {
        let progress = 0;
        const step = 100 / (AUTO_SCROLL_DELAY / 100); // Aggiorna ogni 100ms

        progressInterval = setInterval(() => {
            progress += step;
            if (progress >= 100) {
                progress = 100;
                stopProgressAnimation();
            }
            progressBar.style.width = `${progress}%`;
        }, 100);
    }
};

const stopProgressAnimation = () => {
    if (progressInterval) {
        clearInterval(progressInterval);
        progressInterval = null;
    }

    const progressBar = document.getElementById('auto-scroll-progress');
    if (progressBar) {
        progressBar.style.width = '0%';
    }
};

const resetAutoScroll = () => {
    if (autoScrollTimer) {
        clearTimeout(autoScrollTimer);
    }

    stopProgressAnimation();

    if (autoScrollEnabled) {
        startProgressAnimation();

        autoScrollTimer = setTimeout(() => {
            const feed = document.querySelector('[data-feed]');
            if (feed) {
                const reels = Array.from(feed.querySelectorAll('[data-feed-row]'));
                const nextIndex = currentReelIndex + 1;

                if (nextIndex >= reels.length) {
                    // Raggiunto il termine del feed: ferma l'auto-scroll e mostra il messaggio
                    autoScrollEnabled = false;
                    window.autoScrollEnabled = false;
                    stopProgressAnimation();
                    const endPanel = feed.querySelector('[data-feed-end]');
                    if (endPanel) {
                        endPanel.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                    const toggleButton = document.getElementById('toggle-auto-scroll');
                    if (toggleButton) {
                        toggleButton.innerHTML = '<svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"/></svg>';
                    }
                    return;
                }

                navigateToReel(nextIndex);
            }
        }, AUTO_SCROLL_DELAY);
    }
};

const bindDynamicNavigation = () => {
    // Navigazione con frecce tastiera
    document.addEventListener('keydown', (event) => {
        // Ignora se l'utente sta scrivendo in un input/textarea/contenteditable
        const target = event.target;
        if (target) {
            const tag = target.tagName;
            if (tag === 'INPUT' || tag === 'TEXTAREA' || tag === 'SELECT' || tag === 'BUTTON' || tag === 'A'
                || target.isContentEditable || target.closest?.('[contenteditable="true"]')) {
                return;
            }
        }

        const isSingleReel = document.querySelectorAll('[data-feed] [data-feed-row]').length === 1;

        switch (event.key) {
            case 'ArrowUp':
            case 'ArrowLeft':
                event.preventDefault();
                if (isSingleReel) {
                    const prevUrl = document
                        .querySelector('[data-feed] [data-feed-row] [data-reel-nav-prev]')
                        ?.getAttribute('data-reel-nav-prev');
                    if (prevUrl && typeof window.reelNav === 'function') {
                        window.reelNav(prevUrl, 'prev');
                        break;
                    }
                }
                navigateToReel(currentReelIndex - 1);
                break;
            case 'ArrowDown':
            case 'ArrowRight':
            case ' ': // Spazio
                event.preventDefault();
                if (isSingleReel) {
                    const nextUrl = document
                        .querySelector('[data-feed] [data-feed-row] [data-reel-nav-next]')
                        ?.getAttribute('data-reel-nav-next');
                    if (nextUrl && typeof window.reelNav === 'function') {
                        window.reelNav(nextUrl, 'next');
                        break;
                    }
                }
                navigateToReel(currentReelIndex + 1);
                break;
        }
    });

    // Navigazione touch/swipe per mobile
    let touchStartY = 0;
    let touchStartX = 0;
    let isScrolling = false;

    document.addEventListener('touchstart', (event) => {
        touchStartY = event.touches[0].clientY;
        touchStartX = event.touches[0].clientX;
        isScrolling = false;
    }, { passive: true });

    document.addEventListener('touchmove', (event) => {
        if (!touchStartY) return;

        const touchY = event.touches[0].clientY;
        const touchX = event.touches[0].clientX;
        const deltaY = touchStartY - touchY;
        const deltaX = touchStartX - touchX;

        // Determina se Ã¨ uno scroll verticale (ignorando piccoli movimenti orizzontali)
        if (Math.abs(deltaY) > Math.abs(deltaX) && Math.abs(deltaY) > 50) {
            isScrolling = true;
        }
    }, { passive: true });

    document.addEventListener('touchend', (event) => {
        if (!isScrolling || !touchStartY) return;

        const touchEndY = event.changedTouches[0].clientY;
        const deltaY = touchStartY - touchEndY;

        // Swipe verso l'alto = prossimo reel
        if (deltaY > 80) {
            event.preventDefault();
            navigateToReel(currentReelIndex + 1);
        }
        // Swipe verso il basso = reel precedente
        else if (deltaY < -80) {
            event.preventDefault();
            navigateToReel(currentReelIndex - 1);
        }

        touchStartY = 0;
        isScrolling = false;
    });

    // Navigazione con la rotellina del mouse su pagina a reel singolo
    let lastWheelNav = 0;
    document.addEventListener('wheel', (event) => {
        const single = document.querySelectorAll('[data-feed] [data-feed-row]').length === 1;
        if (!single) return;

        const now = Date.now();
        if (now - lastWheelNav < 900) return;
        if (Math.abs(event.deltaY) < 24) return;

        const row = document.querySelector('[data-feed] [data-feed-row]');
        if (!row) return;

        event.preventDefault();
        lastWheelNav = now;

        const goingNext = event.deltaY > 0;
        const url = row
            .querySelector(goingNext ? '[data-reel-nav-next]' : '[data-reel-nav-prev]')
            ?.getAttribute(goingNext ? 'data-reel-nav-next' : 'data-reel-nav-prev');
        if (url && typeof window.reelNav === 'function') {
            window.reelNav(url, goingNext ? 'next' : 'prev');
        }
    }, { passive: false });

    // Migliora il comportamento snap per dispositivi mobili
    const feed = document.querySelector('[data-feed]');
    if (feed) {
        feed.style.scrollBehavior = 'smooth';
        feed.style.scrollSnapType = 'y mandatory';

        // Aggiorna l'indice corrente quando l'utente scorre manualmente
        let scrollTimeout;
        feed.addEventListener('scroll', () => {
            clearTimeout(scrollTimeout);
            scrollTimeout = setTimeout(() => {
                const current = getCurrentReel();
                if (current) {
                    currentReelIndex = current.index;
                    if (autoScrollEnabled) {
                        resetAutoScroll();
                    }
                }
            }, 150);
        });
    }

    // Toggle auto-scroll button
    const toggleButton = document.getElementById('toggle-auto-scroll');
    if (toggleButton) {
        toggleButton.addEventListener('click', () => {
            autoScrollEnabled = !autoScrollEnabled;
            window.autoScrollEnabled = autoScrollEnabled;

            if (autoScrollEnabled) {
                resetAutoScroll();
                toggleButton.innerHTML = '<svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zM7 8a1 1 0 012 0v4a1 1 0 11-2 0V8zm4-1a1 1 0 00-1 1v4a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>';
            } else {
                if (autoScrollTimer) {
                    clearTimeout(autoScrollTimer);
                }
                stopProgressAnimation();
                toggleButton.innerHTML = '<svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"/></svg>';
            }
        });
    }

    // Inizia l'auto-scroll
    resetAutoScroll();

    // Torna all'inizio quando il feed Ã¨ terminato
    document.querySelectorAll('[data-feed-end-top]').forEach((button) => {
        button.addEventListener('click', () => {
            navigateToReel(0);
        });
    });
};

const bindFeedControls = () => {
    if (!document.body.dataset.fullscreenListenerBound) {
        document.body.dataset.fullscreenListenerBound = '1';
        document.addEventListener('fullscreenchange', syncFullscreenUi);
        document.addEventListener('webkitfullscreenchange', syncFullscreenUi);
    }

    document.querySelectorAll('[data-feed-control]').forEach((button) => {
        if (button.dataset.bound === '1') {
            return;
        }

        button.dataset.bound = '1';

        button.addEventListener('click', () => {
            const article = button.closest('[data-feed-row]');
            const video = article?.querySelector('[data-feed-video]');
            const action = button.dataset.feedControl;

            if (action === 'prev') {
                const current = getCurrentReel();
                if (current) {
                    navigateToReel(current.index - 1);
                }
                return;
            }

            if (action === 'next') {
                const current = getCurrentReel();
                if (current) {
                    navigateToReel(current.index + 1);
                }
                return;
            }

            if (action === 'mute' && video) {
                cycleVolume(video, article);
                return;
            }

            if (action === 'volume' && video) {
                cycleVolume(video, article);
                return;
            }

            if (action === 'focus-comment') {
                article?.querySelector('[data-comment-input]')?.focus();
                return;
            }

            if (action === 'play' && video) {
                togglePlayback(article, video);
                return;
            }

            if (action === 'fullscreen') {
                toggleFullscreen(article);
                return;
            }

            if (action === 'panel-menu') {
                hideContextMenus();
                const menu = getContextMenu(article);
                const stage = article?.querySelector('[data-player-stage]');

                if (!menu || !stage) {
                    return;
                }

                menu.style.left = `${Math.max(12, stage.clientWidth - 248)}px`;
                menu.style.top = '18px';
                menu.classList.remove('hidden');
            }
        });
    });
};

const SPEED_OPTIONS = [0.5, 0.75, 1, 1.25, 1.5, 2];

const postToggleAction = async (url, csrfToken) => {
    return fetch(url, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
        },
    }).then((r) => r.json()).catch(() => null);
};

const syncContextMenuLabels = (menu, article) => {
    if (!menu) return;

    const video = article?.querySelector('[data-feed-video]');
    const isLiked = menu.dataset.isLiked === '1';
    const isSaved = menu.dataset.isSaved === '1';
    const isReposted = menu.dataset.isReposted === '1';
    const likesCount = parseInt(menu.dataset.likesCount, 10) || 0;
    const savesCount = parseInt(menu.dataset.savesCount, 10) || 0;
    const repostsCount = parseInt(menu.dataset.repostsCount, 10) || 0;

    const likeLabel = menu.querySelector('[data-like-label]');
    const saveLabel = menu.querySelector('[data-save-label]');
    const repostLabel = menu.querySelector('[data-repost-label]');
    const likeCount = menu.querySelector('[data-like-count-menu]');
    const saveCount = menu.querySelector('[data-save-count-menu]');
    const repostCount = menu.querySelector('[data-repost-count-menu]');
    const speedLabel = menu.querySelector('[data-speed-label]');
    const autoscrollLabel = menu.querySelector('[data-autoscroll-label]');
    const playLabel = menu.querySelector('[data-preview-label]');
    const audioLabel = menu.querySelector('[data-mute-label]');

    if (likeLabel) likeLabel.textContent = isLiked ? 'Rimuovi mi piace' : 'Mi piace';
    if (saveLabel) saveLabel.textContent = isSaved ? window.i18n.unsave_label : window.i18n.save_label;
    if (repostLabel) repostLabel.textContent = isReposted ? 'Rimuovi ripubblicazione' : 'Ripubblica';
    if (likeCount) likeCount.textContent = likesCount;
    if (saveCount) saveCount.textContent = savesCount;
    if (repostCount) repostCount.textContent = repostsCount;
    if (speedLabel) speedLabel.textContent = `${video?.playbackRate || 1}x`;
    if (autoscrollLabel) autoscrollLabel.textContent = `Scorrimento automatico: ${autoScrollEnabled ? 'On' : 'Off'}`;
    if (playLabel) playLabel.textContent = video && !video.paused ? 'Pausa' : 'Play';
    if (audioLabel) audioLabel.textContent = video?.muted ? 'Riattiva audio' : 'Disattiva audio';

    syncMenuActiveStates(menu, isLiked, isSaved, isReposted);
};

const syncMenuActiveStates = (menu, isLiked, isSaved, isReposted) => {
    if (!menu) return;
    const likeBtn = menu.querySelector('[data-context-action="toggle-like"]');
    const saveBtn = menu.querySelector('[data-context-action="toggle-save"]');
    const repostBtn = menu.querySelector('[data-context-action="toggle-repost"]');
    if (likeBtn) {
        likeBtn.classList.toggle('bg-(--accent)/15', isLiked);
        likeBtn.classList.toggle('text-(--accent)', isLiked);
    }
    if (saveBtn) {
        saveBtn.classList.toggle('bg-yellow-500/15', isSaved);
        saveBtn.classList.toggle('text-yellow-400', isSaved);
    }
    if (repostBtn) {
        repostBtn.classList.toggle('bg-(--accent)/15', isReposted);
        repostBtn.classList.toggle('text-(--accent)', isReposted);
    }
};



const bindContextMenus = () => {
    document.querySelectorAll('[data-player-stage]').forEach((stage) => {
        if (stage.dataset.contextBound === '1') {
            return;
        }

        stage.dataset.contextBound = '1';
        const article = stage.closest('[data-feed-row]');
        const video = article?.querySelector('[data-feed-video]');
        const menu = getContextMenu(article);
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        stage.addEventListener('contextmenu', (event) => {
            event.preventDefault();
            hideContextMenus();

            if (!menu) {
                return;
            }

            syncContextMenuLabels(menu, article);

            if (!menu._restoreParent) {
                menu._restoreParent = menu.parentElement;
            }
            document.body.appendChild(menu);

            const left = Math.min(event.clientX, window.innerWidth - 236);
            const top = Math.min(event.clientY, window.innerHeight - 340);

            menu.style.left = `${Math.max(12, left)}px`;
            menu.style.top = `${Math.max(12, top)}px`;
            menu.classList.remove('hidden');
        });

        menu?.querySelectorAll('[data-context-action]').forEach((actionButton) => {
            if (actionButton.dataset.bound === '1') {
                return;
            }

            actionButton.dataset.bound = '1';

            actionButton.addEventListener('click', async () => {
                const action = actionButton.dataset.contextAction;

                if (action === 'toggle-play') {
                    togglePlayback(article, video);
                    const playLabel = menu.querySelector('[data-preview-label]');
                    if (playLabel) playLabel.textContent = video && !video.paused ? 'Pausa' : 'Play';
                }

                if (action === 'toggle-mute' && video) {
                    cycleVolume(video, article);
                    const audioLabel = menu.querySelector('[data-mute-label]');
                    if (audioLabel) audioLabel.textContent = video.muted ? 'Riattiva audio' : 'Disattiva audio';
                }

                if (action === 'cycle-speed' && video) {
                    const currentIdx = SPEED_OPTIONS.indexOf(video.playbackRate);
                    const nextIdx = (currentIdx + 1) % SPEED_OPTIONS.length;
                    const newSpeed = SPEED_OPTIONS[nextIdx];
                    video.playbackRate = newSpeed;
                    const speedLabel = menu.querySelector('[data-speed-label]');
                    if (speedLabel) speedLabel.textContent = `${newSpeed}x`;
                    setPlaybackPref('speed', newSpeed);
                }

                if (action === 'toggle-like') {
                    const likeUrl = menu.dataset.likeUrl;
                    if (!likeUrl) return;
                    const data = await postToggleAction(likeUrl, csrfToken);
                    if (data && data.liked !== undefined) {
                        const newCount = data.count ?? data.likes_count ?? 0;
                        menu.dataset.isLiked = data.liked ? '1' : '0';
                        menu.dataset.likesCount = newCount;
                        const label = menu.querySelector('[data-like-label]');
                        if (label) label.textContent = data.liked ? 'Rimuovi mi piace' : 'Mi piace';
                        const menuCount = menu.querySelector('[data-like-count-menu]');
                        if (menuCount) menuCount.textContent = newCount;
                        const likeBtn = article?.querySelector('[data-like-button]');
                        if (likeBtn) {
                            likeBtn.classList.toggle('bg-(--accent)/15', data.liked);
                            likeBtn.classList.toggle('text-(--accent)', data.liked);
                            likeBtn.classList.toggle('bg-white/[0.06]', !data.liked);
                            likeBtn.setAttribute('aria-pressed', data.liked ? 'true' : 'false');
                        }
                        const videoId = article?.dataset.videoId;
                        const countEl = videoId ? article.querySelector(`[data-like-count="${videoId}"]`) : null;
                        if (countEl) {
                            countEl.textContent = newCount >= 1000
                                ? (newCount / 1000).toFixed(1) + 'k'
                                : newCount.toLocaleString();
                        }
                        syncMenuActiveStates(menu, data.liked, menu.dataset.isSaved === '1', menu.dataset.isReposted === '1');
                    }
                }

                if (action === 'toggle-save') {
                    const saveUrl = menu.dataset.saveUrl;
                    if (!saveUrl) return;
                    const data = await postToggleAction(saveUrl, csrfToken);
                    if (data && data.saved !== undefined) {
                        const newCount = data.count ?? data.saves_count ?? 0;
                        menu.dataset.isSaved = data.saved ? '1' : '0';
                        menu.dataset.savesCount = newCount;
                        const label = menu.querySelector('[data-save-label]');
                        if (label) label.textContent = data.saved ? window.i18n.unsave_label : window.i18n.save_label;
                        const menuCount = menu.querySelector('[data-save-count-menu]');
                        if (menuCount) menuCount.textContent = newCount;
                        const saveBtn = article?.querySelector('[data-save-button]');
                        if (saveBtn) {
                            saveBtn.classList.toggle('bg-yellow-500/15', data.saved);
                            saveBtn.classList.toggle('text-yellow-400', data.saved);
                            saveBtn.classList.toggle('bg-white/[0.06]', !data.saved);
                            saveBtn.setAttribute('aria-pressed', data.saved ? 'true' : 'false');
                        }
                        syncMenuActiveStates(menu, menu.dataset.isLiked === '1', data.saved, menu.dataset.isReposted === '1');
                    }
                }

                if (action === 'toggle-repost') {
                    const repostUrl = menu.dataset.repostUrl;
                    if (!repostUrl) return;
                    const data = await postToggleAction(repostUrl, csrfToken);
                    if (data && data.reposted !== undefined) {
                        const newCount = data.count ?? data.reposts_count ?? 0;
                        menu.dataset.isReposted = data.reposted ? '1' : '0';
                        menu.dataset.repostsCount = newCount;
                        const label = menu.querySelector('[data-repost-label]');
                        if (label) label.textContent = data.reposted ? 'Rimuovi ripubblicazione' : 'Ripubblica';
                        const menuCount = menu.querySelector('[data-repost-count-menu]');
                        if (menuCount) menuCount.textContent = newCount;
                        const repostBtn = article?.querySelector('[data-repost-button]');
                        if (repostBtn) {
                            repostBtn.classList.toggle('bg-(--accent)/15', data.reposted);
                            repostBtn.classList.toggle('text-(--accent)', data.reposted);
                            repostBtn.classList.toggle('bg-white/[0.06]', !data.reposted);
                            repostBtn.setAttribute('aria-pressed', data.reposted ? 'true' : 'false');
                        }
                        const videoId = article?.dataset.videoId;
                        const countEl = videoId ? article.querySelector(`[data-repost-count="${videoId}"]`) : null;
                        if (countEl) {
                            countEl.textContent = newCount >= 1000
                                ? (newCount / 1000).toFixed(1) + 'k'
                                : newCount.toLocaleString();
                        }
                        syncMenuActiveStates(menu, menu.dataset.isLiked === '1', menu.dataset.isSaved === '1', data.reposted);
                    }
                }

                if (action === 'toggle-autoscroll') {
                    autoScrollEnabled = !autoScrollEnabled;
                    window.autoScrollEnabled = autoScrollEnabled;
                    const label = menu.querySelector('[data-autoscroll-label]');
                    if (label) label.textContent = `Scorrimento automatico: ${autoScrollEnabled ? 'On' : 'Off'}`;
                    if (autoScrollEnabled) {
                        resetAutoScroll();
                    } else {
                        if (autoScrollTimer) {
                            clearTimeout(autoScrollTimer);
                            autoScrollTimer = null;
                        }
                        stopProgressAnimation();
                    }
                }

                if (action === 'view-profile') {
                    const profileUrl = menu.dataset.profileUrl;
                    if (profileUrl) window.location.href = profileUrl;
                }

                if (action === 'copy-link') {
                    const url = menu.dataset.shareUrl || menu.dataset.reelUrl || window.location.href;
                    await copyToClipboard(url);
                }

                if (action === 'fullscreen') {
                    toggleFullscreen(article);
                }

                hideContextMenus();
            });
        });
    });

    if (!document.body.dataset.contextMenusBound) {
        document.body.dataset.contextMenusBound = '1';

        document.addEventListener('click', (event) => {
            if (!event.target.closest('[data-context-menu]') && !event.target.closest('[data-share-modal]')) {
                hideContextMenus();
            }
        });

        document.addEventListener('scroll', hideContextMenus, true);
        window.addEventListener('resize', hideContextMenus);
    }

    document.querySelectorAll('[data-reel-card-stage]').forEach((stage) => {
        if (stage.dataset.reelContextBound === '1') return;
        stage.dataset.reelContextBound = '1';

        const card = stage.closest('[data-reel-card]');
        const menu = stage.querySelector('[data-context-menu]');
        const video = stage.querySelector('[data-reel-card-video]');
        const reelUrl = stage.dataset.reelUrl || card?.getAttribute('href') || '';
        const profileUrl = stage.dataset.profileUrl || '#';
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        const syncCardContextLabels = () => {
            if (!menu) return;
            const isLiked = (menu.dataset.isLiked ?? stage.dataset.isLiked) === '1';
            const isSaved = (menu.dataset.isSaved ?? stage.dataset.isSaved) === '1';
            const isReposted = (menu.dataset.isReposted ?? stage.dataset.isReposted) === '1';
            const likesCount = parseInt(menu.dataset.likesCount ?? stage.dataset.likesCount, 10) || 0;
            const savesCount = parseInt(menu.dataset.savesCount ?? stage.dataset.savesCount, 10) || 0;
            const repostsCount = parseInt(menu.dataset.repostsCount ?? stage.dataset.repostsCount, 10) || 0;

            const likeLabel = menu.querySelector('[data-like-label]');
            const saveLabel = menu.querySelector('[data-save-label]');
            const repostLabel = menu.querySelector('[data-repost-label]');
            const likeCount = menu.querySelector('[data-like-count-menu]');
            const saveCount = menu.querySelector('[data-save-count-menu]');
            const repostCount = menu.querySelector('[data-repost-count-menu]');
            const speedLabel = menu.querySelector('[data-speed-label]');
            const previewLabel = menu.querySelector('[data-preview-label]');
            const audioLabel = menu.querySelector('[data-mute-label]');

            if (likeLabel) likeLabel.textContent = isLiked ? 'Rimuovi mi piace' : 'Mi piace';
            if (saveLabel) saveLabel.textContent = isSaved ? window.i18n.unsave_label : window.i18n.save_label;
            if (repostLabel) repostLabel.textContent = isReposted ? 'Rimuovi ripubblicazione' : 'Ripubblica';
            if (likeCount) likeCount.textContent = likesCount;
            if (saveCount) saveCount.textContent = savesCount;
            if (repostCount) repostCount.textContent = repostsCount;
            if (speedLabel && video) speedLabel.textContent = `${video.playbackRate || 1}x`;
            if (previewLabel) previewLabel.textContent = video && !video.paused ? 'Pausa' : 'Anteprima';
            if (audioLabel) audioLabel.textContent = video?.muted ? 'Riattiva audio' : 'Disattiva audio';

            syncMenuActiveStates(menu, isLiked, isSaved, isReposted);
        };

        stage.addEventListener('contextmenu', (event) => {
            event.preventDefault();
            event.stopPropagation();
            hideContextMenus();

            if (!menu) return;

            syncCardContextLabels();

            if (!menu._restoreParent) {
                menu._restoreParent = menu.parentElement;
            }
            document.body.appendChild(menu);

            const left = Math.min(event.clientX, window.innerWidth - 236);
            const top = Math.min(event.clientY, window.innerHeight - 260);

            menu.style.left = `${Math.max(12, left)}px`;
            menu.style.top = `${Math.max(12, top)}px`;
            menu.classList.remove('hidden');
        });

        menu?.querySelectorAll('[data-context-action]').forEach((btn) => {
            if (btn.dataset.bound === '1') return;
            btn.dataset.bound = '1';

            btn.addEventListener('click', async (e) => {
                e.preventDefault();
                const action = btn.dataset.contextAction;

                if (action === 'toggle-play') {
                    if (video) {
                        if (video.paused) {
                            video.play().catch(() => {});
                            video.classList.remove('opacity-0');
                            video.classList.add('opacity-100');
                        } else {
                            video.pause();
                            video.classList.add('opacity-0');
                            video.classList.remove('opacity-100');
                        }
                    }
                    syncCardContextLabels();
                }

                if (action === 'toggle-mute' && video) {
                    video.muted = !video.muted;
                    video.volume = video.muted ? 0 : 0.65;
                    syncCardContextLabels();
                }

                if (action === 'cycle-speed' && video) {
                    const currentIdx = SPEED_OPTIONS.indexOf(video.playbackRate);
                    const nextIdx = (currentIdx + 1) % SPEED_OPTIONS.length;
                    const newSpeed = SPEED_OPTIONS[nextIdx];
                    video.playbackRate = newSpeed;
                    const speedLabel = menu.querySelector('[data-speed-label]');
                    if (speedLabel) speedLabel.textContent = `${newSpeed}x`;
                }

                if (action === 'toggle-like') {
                    const likeUrl = stage.dataset.likeUrl;
                    if (!likeUrl) return;
                    const data = await postToggleAction(likeUrl, csrfToken);
                    if (data && data.liked !== undefined) {
                        const newCount = data.count ?? 0;
                        menu.dataset.isLiked = data.liked ? '1' : '0';
                        menu.dataset.likesCount = newCount;
                        stage.dataset.isLiked = data.liked ? '1' : '0';
                        stage.dataset.likesCount = newCount;
                        const label = menu.querySelector('[data-like-label]');
                        if (label) label.textContent = data.liked ? 'Rimuovi mi piace' : 'Mi piace';
                        const menuCount = menu.querySelector('[data-like-count-menu]');
                        if (menuCount) menuCount.textContent = newCount;
                        syncCardContextLabels();
                    }
                }

                if (action === 'toggle-save') {
                    const saveUrl = stage.dataset.saveUrl;
                    if (!saveUrl) return;
                    const data = await postToggleAction(saveUrl, csrfToken);
                    if (data && data.saved !== undefined) {
                        const newCount = data.count ?? 0;
                        menu.dataset.isSaved = data.saved ? '1' : '0';
                        menu.dataset.savesCount = newCount;
                        stage.dataset.isSaved = data.saved ? '1' : '0';
                        stage.dataset.savesCount = newCount;
                        const label = menu.querySelector('[data-save-label]');
                        if (label) label.textContent = data.saved ? window.i18n.unsave_label : window.i18n.save_label;
                        const menuCount = menu.querySelector('[data-save-count-menu]');
                        if (menuCount) menuCount.textContent = newCount;
                        syncCardContextLabels();
                    }
                }

                if (action === 'toggle-repost') {
                    const repostUrl = stage.dataset.repostUrl;
                    if (!repostUrl) return;
                    const data = await postToggleAction(repostUrl, csrfToken);
                    if (data && data.reposted !== undefined) {
                        const newCount = data.count ?? 0;
                        menu.dataset.isReposted = data.reposted ? '1' : '0';
                        menu.dataset.repostsCount = newCount;
                        stage.dataset.isReposted = data.reposted ? '1' : '0';
                        stage.dataset.repostsCount = newCount;
                        const label = menu.querySelector('[data-repost-label]');
                        if (label) label.textContent = data.reposted ? 'Rimuovi ripubblicazione' : 'Ripubblica';
                        const menuCount = menu.querySelector('[data-repost-count-menu]');
                        if (menuCount) menuCount.textContent = newCount;
                        syncCardContextLabels();
                    }
                }

                if (action === 'open-reel') {
                    window.location.href = reelUrl;
                }

                if (action === 'view-profile') {
                    window.location.href = profileUrl;
                }

                if (action === 'copy-link') {
                    const absoluteUrl = new URL(reelUrl, window.location.origin).toString();
                    await copyToClipboard(absoluteUrl);
                }

                hideContextMenus();
            });
        });
    });
};

const bindVideoInterface = () => {
    document.querySelectorAll('[data-feed-row]').forEach((article) => {
        const video = article.querySelector('[data-feed-video]');
        const stage = article.querySelector('[data-player-stage]');
        const progress = article.querySelector('[data-feed-progress]');
        const volume = article.querySelector('[data-feed-volume]');
        const overlayButton = getOverlayPlayButton(article);

        if (!video || !stage || article.dataset.videoUiBound === '1') {
            return;
        }

        article.dataset.videoUiBound = '1';

        const sync = () => syncVideoUi(article, video);

        video.controls = false;
        video.addEventListener('timeupdate', sync);
        video.addEventListener('loadedmetadata', sync);
        video.addEventListener('play', sync);
        video.addEventListener('pause', sync);
        video.addEventListener('volumechange', sync);

        let clickCount = 0;
        let clickTimer = null;
        stage.addEventListener('click', (event) => {
            if (event.target.closest('[data-feed-control], [data-context-menu], [data-share-url], form, textarea, button, input, a')) {
                return;
            }

            clickCount += 1;
            window.clearTimeout(clickTimer);
            clickTimer = window.setTimeout(() => {
                if (clickCount === 1) {
                    togglePlayback(article, video);
                }
                clickCount = 0;
            }, 260);
        });

        stage.addEventListener('dblclick', (event) => {
            window.clearTimeout(clickTimer);
            clickCount = 0;
            triggerLike(article, event, true);
        });

        progress?.addEventListener('input', () => {
            if (Number.isFinite(video.duration) && video.duration > 0) {
                video.currentTime = (Number(progress.value) / 100) * video.duration;
                sync();
            }
        });

        volume?.addEventListener('input', () => {
            const normalized = Math.max(0, Math.min(1, Number(volume.value) / 100));
            video.volume = normalized;
            video.muted = normalized === 0;
            saveVolumeState(video.volume, video.muted);
            sync();
        });

        applyVolumeToVideo(video);

        overlayButton?.addEventListener('click', () => togglePlayback(article, video));

        sync();
    });
};

const syncReelCardUi = (card, video) => {
    if (!card || !video) {
        return;
    }

    const overlayButton = getOverlayPlayButton(card);
    const overlayPlay = overlayButton?.querySelector('[data-overlay-icon="play"]');
    const overlayPause = overlayButton?.querySelector('[data-overlay-icon="pause"]');

    overlayPlay?.classList.toggle('hidden', !video.paused);
    overlayPause?.classList.toggle('hidden', video.paused);
};

const bindReelCardPreviews = () => {
    document.querySelectorAll('[data-reel-card]').forEach((card) => {
        const video = card.querySelector('[data-reel-card-video]');

        if (!video || card.dataset.reelPreviewBound === '1') {
            return;
        }

        card.dataset.reelPreviewBound = '1';

        const sync = () => syncReelCardUi(card, video);

        video.addEventListener('play', sync);
        video.addEventListener('pause', sync);
        video.addEventListener('loadedmetadata', sync);

        card.addEventListener('mouseenter', () => {
            video.play().catch(() => {});
        });

        card.addEventListener('mouseleave', () => {
            video.pause();
            video.currentTime = 0;
        });

        getOverlayPlayButton(card)?.addEventListener('click', (event) => {
            event.preventDefault();
            event.stopPropagation();
            togglePlayback(card, video);
        });

        sync();
    });
};

const initPhotoCarousels = (scope = document) => {
    scope.querySelectorAll('[data-photo-carousel]').forEach((container) => {
        if (container.dataset.carouselInited) return;
        container.dataset.carouselInited = '1';

        const slides = container.querySelectorAll('[data-carousel-slide]');
        const dots = container.querySelectorAll('[data-carousel-dot]');
        const prevBtn = container.querySelector('.carousel-prev');
        const nextBtn = container.querySelector('.carousel-next');
        const article = container.closest('[data-feed-row]');
        if (slides.length < 2) return;

        let current = 0;
        const interval = 4000;
        let timer = null;

        const showSlide = (index) => {
            slides.forEach((s, i) => {
                if (i === index) {
                    s.classList.remove('opacity-0', 'pointer-events-none');
                    s.classList.add('opacity-100');
                } else {
                    s.classList.remove('opacity-100');
                    s.classList.add('opacity-0', 'pointer-events-none');
                }
            });
            dots.forEach((d, i) => {
                d.classList.toggle('bg-white', i === index);
                d.classList.toggle('h-2', i === index);
                d.classList.toggle('w-2', i === index);
                d.classList.toggle('bg-white/40', i !== index);
                d.classList.toggle('h-1.5', i !== index);
                d.classList.toggle('w-1.5', i !== index);
            });
            current = index;
        };

        const nextSlide = () => showSlide((current + 1) % slides.length);
        const prevSlide = () => showSlide((current - 1 + slides.length) % slides.length);

        const startTimer = () => {
            if (timer) clearInterval(timer);
            timer = setInterval(nextSlide, interval);
        };

        const resetTimer = () => {
            clearInterval(timer);
            startTimer();
        };

        startTimer();

        if (prevBtn) prevBtn.addEventListener('click', (e) => { e.stopPropagation(); prevSlide(); resetTimer(); });
        if (nextBtn) nextBtn.addEventListener('click', (e) => { e.stopPropagation(); nextSlide(); resetTimer(); });

        dots.forEach((dot) => {
            dot.addEventListener('click', (e) => {
                e.stopPropagation();
                const idx = parseInt(dot.dataset.carouselDot);
                if (!isNaN(idx)) showSlide(idx);
                resetTimer();
            });
        });

        let clickTimer = null;
        container.addEventListener('click', (e) => {
            if (e.target.closest('.carousel-prev') || e.target.closest('.carousel-next') || e.target.closest('[data-carousel-dot]')) return;
            if (clickTimer) {
                clearTimeout(clickTimer);
                clickTimer = null;
                if (article) triggerLike(article, e, true);
                return;
            }
            clickTimer = setTimeout(() => {
                clickTimer = null;
                nextSlide();
                resetTimer();
            }, 250);
        });

        container.addEventListener('dblclick', (e) => {
            e.preventDefault();
        });

        let touchStartX = 0;
        container.addEventListener('touchstart', (e) => {
            touchStartX = e.touches[0].clientX;
        }, { passive: true });
        container.addEventListener('touchend', (e) => {
            const diff = touchStartX - e.changedTouches[0].clientX;
            if (Math.abs(diff) > 50) {
                if (diff > 0) nextSlide();
                else prevSlide();
                resetTimer();
            }
        }, { passive: true });
    });
};

const initCommentToolbar = (scope = document) => {
    scope.querySelectorAll('.comment-toolbar').forEach((toolbar) => {
        if (toolbar.dataset.toolbarInited) return;
        toolbar.dataset.toolbarInited = '1';

        const form = toolbar.closest('form');
        const isLivewire = form?.hasAttribute('wire:submit.prevent');
        let inputDiv = form?.querySelector('[data-comment-input]');
        const syncTextarea = form?.querySelector('[data-comment-input-sync]');
        const typeInput = form?.querySelector('input[name="type"], [data-comment-type]');
        const gifUrlInput = form?.querySelector('input[name="gif_url"], [data-comment-gif-url]');
        const gifWidthInput = form?.querySelector('input[name="gif_width"], [data-comment-gif-width]');
        const attachmentBar = form?.querySelector('[data-media-attachment]');
        const mediaAttachmentImg = attachmentBar?.querySelector('[data-media-attachment-img]');
        const mediaAttachmentLabel = attachmentBar?.querySelector('[data-media-attachment-label]');
        const wireModelBody = form?.querySelector('[wire\\:model\\.defer="newCommentBody"], [wire\\:model="newCommentBody"], [data-comment-input-sync]');

        // Use the contenteditable div if it already exists, otherwise create from textarea
        let textarea = syncTextarea || form?.querySelector('[data-comment-input]');
        if (!textarea || !typeInput) return;

        if (!inputDiv) {
            inputDiv = document.createElement('div');
            inputDiv.contentEditable = 'plaintext-only';
            inputDiv.className = textarea.className;
            inputDiv.dataset.commentInput = '';
            const ts = getComputedStyle(textarea);
            inputDiv.style.cssText = [
                'font-family:' + ts.fontFamily,
                'font-size:' + ts.fontSize,
                'line-height:' + ts.lineHeight,
                'padding:' + ts.padding,
                'background:transparent',
                'outline:none',
                'resize:none',
                'overflow:auto',
                'white-space:pre-wrap',
                'word-break:break-word',
                'min-height:' + textarea.offsetHeight + 'px',
            ].join(';');
            if (textarea.placeholder) inputDiv.dataset.placeholder = textarea.placeholder;
            textarea.parentNode.insertBefore(inputDiv, textarea.nextSibling || null);
            if (!isLivewire) textarea.style.display = 'none';
        }
        const ceDiv = inputDiv;

        const hasRealContent = () => ceDiv.textContent.trim() !== '' || !!ceDiv.querySelector('.emoji-inline');
        const updatePlaceholder = () => ceDiv.classList.toggle('empty', !hasRealContent());

        // Enter = submit, Shift+Enter = newline
        ceDiv.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                form?.requestSubmit();
            }
        });

        ceDiv.addEventListener('input', updatePlaceholder);
        updatePlaceholder();

        // Clear media on attachment bar remove click
        if (form) {
            form.addEventListener('click', (e) => {
                const btn = e.target.closest('[data-clear-media]');
                if (btn) {
                    e.preventDefault();
                    clearMediaSelection();
                }
            });
        }

        // Sync contenteditable â†’ wire:model on form submit
        const syncWireModel = (el) => {
            if (el) { el.dispatchEvent(new Event('input', { bubbles: true })); }
        };
        if (form) {
            form.addEventListener('submit', () => {
                ceDiv.querySelectorAll('.emoji-inline').forEach(i => i.replaceWith(i.alt || ''));
                const body = (ceDiv.innerText || ceDiv.textContent || '').trim();
                if (wireModelBody) {
                    wireModelBody.value = body;
                }
                syncWireModel(wireModelBody);
                syncWireModel(typeInput);
                syncWireModel(gifUrlInput);
                syncWireModel(gifWidthInput);
            }, { capture: true });
        }

        const parent = toolbar.parentElement;
        const panels = {
            emoji: parent?.querySelector('[data-comment-emoji-panel]'),
            media: parent?.querySelector('[data-comment-media-panel]'),
        };

        const hideAllPanels = () => {
            Object.values(panels).forEach((p) => p?.classList.add('hidden'));
        };

        const insertEmoji = (emoji) => {
            const native = emoji.native || '';
            const unified = emoji.unified || '';
            if (!unified && !native) return;
            ceDiv.focus();
            const sel = window.getSelection();
            let range;
            if (sel && sel.rangeCount > 0 && ceDiv.contains(sel.anchorNode)) {
                range = sel.getRangeAt(0);
            } else {
                range = document.createRange();
                range.selectNodeContents(ceDiv);
                range.collapse(false);
            }
            const img = document.createElement('img');
            img.src = 'https://cdn.jsdelivr.net/npm/emoji-datasource-facebook@16.0.0/img/facebook/64/' + unified + '.png';
            img.alt = native;
            img.className = 'emoji-inline';
            img.draggable = false;
            img.loading = 'lazy';
            range.deleteContents();
            range.insertNode(img);
            range.setStartAfter(img);
            range.collapse(true);
            sel.removeAllRanges();
            sel.addRange(range);
            ceDiv.dispatchEvent(new Event('input', { bubbles: true }));
        };

        const clearMediaSelection = () => {
            typeInput.value = 'text';
            if (gifUrlInput) gifUrlInput.value = '';
            if (gifWidthInput) gifWidthInput.value = '';
            textarea.value = '';
            if (attachmentBar) attachmentBar.classList.add('hidden');
            if (mediaAttachmentImg) mediaAttachmentImg.src = '';
            updatePlaceholder();
        };

        // --- Emoji picker (emoji-mart Picker constructor) ---
        const emojiBtn = toolbar.querySelector('[data-comment-emoji-btn]');

        const emojiPanel = panels.emoji;
        if (emojiPanel && !emojiPanel.dataset.pickerBound) {
            emojiPanel.dataset.pickerBound = '1';
            const isDark = document.documentElement.classList.contains('dark');
            const picker = new Picker({
                data,
                set: 'facebook',
                theme: isDark ? 'dark' : 'light',
                perLine: 8,
                maxFrequentRows: 2,
                emojiButtonSize: 32,
                emojiSize: 22,
                previewPosition: 'none',
                navPosition: 'top',
                onEmojiSelect: (emoji) => insertEmoji(emoji),
            });
            picker.style.height = '100%';
            picker.style.width = '100%';
            emojiPanel.appendChild(picker);
        }

        emojiBtn?.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = !panels.emoji?.classList.contains('hidden');
            hideAllPanels();
            if (!isOpen) {
                panels.emoji?.classList.remove('hidden');
            }
        });

        // --- GIF / Stickers (Giphy) ---
        const mediaBtn = {
            gif: toolbar.querySelector('[data-comment-gif-btn]'),
            sticker: toolbar.querySelector('[data-comment-sticker-btn]'),
        };
        const mediaPanel = panels.media;
        const mediaTabs = mediaPanel?.querySelectorAll('[data-media-tab]');
        const mediaSearch = mediaPanel?.querySelector('[data-media-search]');
        const mediaResults = mediaPanel?.querySelector('.media-results');
        const mediaLoading = mediaPanel?.querySelector('.media-loading');

        const GIPHY_KEY = window.GIPHY_KEY;
        let activeMediaTab = 'gif';
        let mediaSearchTimer;
        let mediaOffset = 0;
        let hasMoreMedia = true;
        let mediaLoadingMore = false;

        const bindMediaItem = (item) => {
            if (item.dataset.bound) return;
            item.dataset.bound = '1';
            item.addEventListener('click', () => {
                const type = activeMediaTab === 'gif' ? 'gif' : 'sticker';
                typeInput.value = type;
                gifUrlInput.value = item.dataset.gifUrl;
                gifWidthInput.value = item.dataset.gifWidth || '';
                if (isLivewire) {
                    syncWireModel(typeInput);
                    syncWireModel(gifUrlInput);
                    syncWireModel(gifWidthInput);
                    // commit immediato: i render successivi (poll inclusi) nascono
                    // giÃ  con la selezione, niente risk di rollback ai valori vuoti
                    getLivewireComponentFrom(form)?.$refresh?.();
                }
                if (attachmentBar) {
                    if (mediaAttachmentImg) mediaAttachmentImg.src = item.dataset.gifUrl;
                    if (mediaAttachmentLabel) mediaAttachmentLabel.textContent = type === 'gif' ? 'GIF' : 'Sticker';
                    attachmentBar.classList.remove('hidden');
                }
                updatePlaceholder();
                hideAllPanels();
                ceDiv.focus();
            });
        };

        const renderMediaItems = (items) => {
            if (!items.length) {
                return '<p class="w-full text-xs text-zinc-500 py-8 text-center">' + (activeMediaTab === 'gif' ? window.i18n.none_gif : window.i18n.none_sticker) + '</p>';
            }
            return items.map((item) => {
                const img = item.images?.fixed_width;
                const imgUrl = img?.webp || img?.gif || '';
                return '<button type="button" class="media-item group relative w-[calc(50%-6px)] aspect-[4/3] rounded-xl overflow-hidden bg-zinc-800 ring-1 ring-white/5 hover:ring-2 hover:ring-sky-500 transition-all shadow-sm" data-gif-url="' + imgUrl + '" data-gif-width="' + (img?.width || '') + '">' +
                    '<img src="' + imgUrl + '" alt="" class="h-full w-full object-cover" loading="lazy">' +
                    '<div class="absolute inset-0 bg-black/0 group-hover:bg-black/15 transition-colors"></div>' +
                '</button>';
            }).join('');
        };

        const searchMedia = async (query, append) => {
            if (!mediaResults || !mediaLoading) return;
            if (append && (!hasMoreMedia || mediaLoadingMore)) return;

            if (!append) {
                mediaOffset = 0;
                hasMoreMedia = true;
                mediaLoading.classList.remove('hidden');
            }
            mediaLoadingMore = true;

            const endpoint = activeMediaTab === 'gif' ? 'gifs' : 'stickers';
            if (!GIPHY_KEY) {
                if (!append) mediaResults.innerHTML = '<p class="w-full text-xs text-zinc-500 py-8 text-center">' + window.i18n.giphy_missing + '</p>';
                mediaLoadingMore = false;
                return;
            }
            try {
                const url = 'https://api.giphy.com/v1/' + endpoint + '/search?api_key=' + GIPHY_KEY + '&q=' + encodeURIComponent(query) + '&limit=20&offset=' + mediaOffset + '&rating=g';
                const res = await fetch(url);
                if (!res.ok) {
                    if (!append) mediaResults.innerHTML = '<p class="w-full text-xs text-zinc-500 py-8 text-center">' + window.i18n.giphy_invalid.replace(':status', res.status) + '</p>';
                    return;
                }
                const json = await res.json();
                const items = json.data || [];
                hasMoreMedia = items.length === 20;

                const html = renderMediaItems(items);
                if (append) {
                    mediaResults.insertAdjacentHTML('beforeend', html);
                } else {
                    mediaResults.innerHTML = html;
                }

                mediaResults.querySelectorAll(append ? '.media-item:not([data-bound])' : '.media-item').forEach(bindMediaItem);
                mediaOffset += items.length;
            } catch {
                if (!append) mediaResults.innerHTML = '<p class="w-full text-xs text-zinc-500 py-8 text-center">' + (activeMediaTab === 'gif' ? window.i18n.load_err_gif : window.i18n.load_err_sticker) + '</p>';
            } finally {
                mediaLoading.classList.add('hidden');
                mediaLoadingMore = false;
            }
        };

        const openMediaPanel = (tab) => {
            const isOpen = !mediaPanel?.classList.contains('hidden');
            const sameTab = isOpen && activeMediaTab === tab;
            hideAllPanels();
            if (!sameTab) {
                activeMediaTab = tab;
                hasMoreMedia = true;
                mediaPanel?.classList.remove('hidden');
                mediaTabs?.forEach((t) => {
                    t.toggleAttribute('data-active', t.dataset.mediaTab === tab);
                });
                if (mediaSearch) mediaSearch.value = '';
                searchMedia('reaction', false);
                setTimeout(() => mediaSearch?.focus(), 100);
            }
        };

        mediaBtn.gif?.addEventListener('click', (e) => {
            e.stopPropagation();
            openMediaPanel('gif');
        });

        mediaBtn.sticker?.addEventListener('click', (e) => {
            e.stopPropagation();
            openMediaPanel('sticker');
        });

        mediaTabs?.forEach((tab) => {
            tab.addEventListener('click', (e) => {
                e.stopPropagation();
                const t = tab.dataset.mediaTab;
                if (t && t !== activeMediaTab) {
                    activeMediaTab = t;
                    hasMoreMedia = true;
                    mediaTabs.forEach((tb) => {
                        tb.toggleAttribute('data-active', tb.dataset.mediaTab === t);
                    });
                    if (mediaSearch) mediaSearch.value = '';
                    searchMedia('reaction', false);
                    setTimeout(() => mediaSearch?.focus(), 100);
                }
            });
        });

        mediaSearch?.addEventListener('input', () => {
            clearTimeout(mediaSearchTimer);
            const q = mediaSearch.value.trim();
            mediaSearchTimer = setTimeout(() => searchMedia(q || 'reaction', false), 400);
        });

        // Infinite scroll
        mediaResults?.addEventListener('scroll', () => {
            if (mediaLoadingMore || !hasMoreMedia) return;
            if (mediaResults.scrollTop + mediaResults.clientHeight >= mediaResults.scrollHeight - 200) {
                searchMedia(mediaSearch?.value.trim() || 'reaction', true);
            }
        });

        // Close panels on outside click (composedPath to cross shadow DOM)
        document.addEventListener('click', (e) => {
            const path = e.composedPath();
            const isOutside = !path.includes(toolbar) && !path.includes(panels.emoji) && !path.includes(panels.media);
            if (isOutside) {
                hideAllPanels();
            }
        });
    });
};

const buildEmojiMap = (emojiData) => {
    const map = {};
    if (!emojiData?.emojis) return map;
    for (const emoji of Object.values(emojiData.emojis)) {
        for (const skin of emoji.skins || []) {
            if (skin.native && skin.unified) map[skin.native] = skin.unified;
        }
    }
    return map;
};

let _emojiMap = null;
const getEmojiMap = () => {
    if (!_emojiMap) {
        _emojiMap = buildEmojiMap(data);
    }
    return _emojiMap;
};

const renderEmojiInElement = (el) => {
    const map = getEmojiMap();
    if (!el || !Object.keys(map).length) return;

    const hasSegmenter = typeof Intl?.Segmenter !== 'undefined';
    const segmenter = hasSegmenter ? new Intl.Segmenter('en', { granularity: 'grapheme' }) : null;

    const textNodes = [];
    const walker = document.createTreeWalker(el, NodeFilter.SHOW_TEXT, null, false);
    while (walker.nextNode()) {
        if (walker.currentNode.textContent) textNodes.push(walker.currentNode);
    }

    for (const node of textNodes) {
        const text = node.textContent;
        const graphemes = hasSegmenter ? [...segmenter.segment(text)].map(s => s.segment) : [...text];
        let hasEmoji = false;
        for (const g of graphemes) {
            if (map[g]) { hasEmoji = true; break; }
        }
        if (!hasEmoji) continue;

        const fragment = document.createDocumentFragment();
        for (const g of graphemes) {
            const unified = map[g];
            if (unified) {
                const img = document.createElement('img');
                img.src = `https://cdn.jsdelivr.net/npm/emoji-datasource-facebook@16.0.0/img/facebook/64/${unified}.png`;
                img.alt = g;
                img.className = 'emoji-inline';
                img.loading = 'lazy';
                img.setAttribute('draggable', 'false');
                fragment.appendChild(img);
            } else {
                fragment.appendChild(document.createTextNode(g));
            }
        }
        node.parentNode.replaceChild(fragment, node);
    }
};

const findLivewireSafe = (id) => {
    try {
        return id && window.Livewire ? window.Livewire.find(id) : null;
    } catch (e) {
        return null;
    }
};

const bindNotificationBell = () => {
    const closeOpenBell = () => {
        document.querySelectorAll('[data-notification-bell-root]').forEach((root) => {
            if (!root.querySelector('[data-notification-panel]')) {
                return;
            }
            const comp = findLivewireSafe(root.getAttribute('wire:id'));
            comp?.call('close');
        });
    };

    document.addEventListener('click', (event) => {
        if (event.target.closest('[data-notification-bell]')) {
            return;
        }
        if (!event.target.closest('[data-notification-bell-root]')) {
            closeOpenBell();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeOpenBell();
        }
    });
};

document.addEventListener('DOMContentLoaded', () => {
    bindAsyncForms();
    bindFeedPagination();
    bindFeedControls();
    bindShareButtons();
    bindMoreMenus();
    bindNotificationBell();
    initShareModal();
    initRepostModal();
    initFloatingPlayer();
    bindVideoInterface();
    bindReelCardPreviews();
    bindContextMenus();
    bindDynamicNavigation();
    initPhotoCarousels();
    initCommentToolbar();
    initAmbientGlow();
    applyPlaybackSpeed();
    playVisibleVideos();
    initStories({ applyVolumeToVideo, saveVolumeState });
    initStoryEditor();
    initMessages();

    document.querySelectorAll('[data-comment-list], [data-comment-replies]').forEach(renderEmojiInElement);
});

// Re-render emoji on Livewire DOM changes
document.addEventListener('livewire:init', () => {
    // Rilega le toolbar dei commenti quando il morph Livewire ricrea i nodi
    let tbObserverQueued = false;
    new MutationObserver(() => {
        if (tbObserverQueued) return;
        tbObserverQueued = true;
        requestAnimationFrame(() => {
            tbObserverQueued = false;
            initCommentToolbar();
        });
    }).observe(document.documentElement, { childList: true, subtree: true });

    // Focus automatico quando si apre la risposta
    Livewire.on('reply-opened', ({ id }) => {
        window.setTimeout(() => {
            const input = document.querySelector(`[data-reply-input="${id}"]`);
            if (!input) return;
            input.focus();
            input.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }, 120);
    });

    // Scroll + flash sulla risposta appena pubblicata
    Livewire.on('reply-posted', ({ parent }) => {
        window.setTimeout(() => {
            const replies = document.querySelector(`[data-comment-replies="${parent}"]`);
            const target = replies?.lastElementChild;
            if (!target) return;
            target.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            target.classList.add('comment-flash');
            window.setTimeout(() => target.classList.remove('comment-flash'), 1600);
        }, 150);
    });

    // Nuovo commento: porta la lista all'ultimo arrivato
    Livewire.on('comment-added', () => {
        document.querySelectorAll('[data-comment-list]').forEach((list) => {
            list.scrollTo({ top: 0, behavior: 'smooth' });
            const first = list.firstElementChild;
            if (first) {
                first.classList.add('comment-flash');
                window.setTimeout(() => first.classList.remove('comment-flash'), 1600);
            }
        });
    });

    let postMorphQueued = false;
    const runPostMorph = () => {
        if (postMorphQueued) return;
        postMorphQueued = true;
        window.requestAnimationFrame(() => {
            postMorphQueued = false;
            document.querySelectorAll('[data-comment-list], [data-comment-replies]').forEach(renderEmojiInElement);
            initCommentToolbar();
            initAmbientGlow();
            applyPlaybackSpeed(document);
            bindMoreMenus();
            initRepostModal();
            initShareModal();
            bindContextMenus();
        });
    };
    Livewire.hook('commit', ({ succeed }) => {
        succeed(() => runPostMorph());
    });
});

// Re-render emoji after any comment mutation
window.addEventListener('commentsMutated', () => {
    document.querySelectorAll('[data-comment-list]').forEach(renderEmojiInElement);
});

// --- Commenti Livewire: focus risposta, tasto Esc, guardia composizione ---
const getLivewireComponentFrom = (el) => {
    const root = el?.closest('[wire\\:id]');
    return findLivewireSafe(root?.getAttribute('wire:id'));
};

const composingComponents = new Set();

document.addEventListener('focusin', (event) => {
    const zone = event.target.closest?.('[data-comment-input], [data-composer-form], .comment-toolbar, [data-comment-emoji-panel], [data-comment-media-panel]');
    if (!zone) return;
    const root = zone.closest('[wire\\:id]');
    const id = root?.getAttribute('wire:id');
    const component = getLivewireComponentFrom(root);
    if (id && component && typeof component.set === 'function' && !composingComponents.has(id)) {
        composingComponents.add(id);
        component.set('composing', true);
    }
});

document.addEventListener('focusout', (event) => {
    window.setTimeout(() => {
        const active = document.activeElement;
        const stillComposing = active?.closest?.('[data-comment-input], [data-composer-form], .comment-toolbar, [data-comment-emoji-panel], [data-comment-media-panel]');
        if (stillComposing) return;

        const root = stillComposing
            ? stillComposing.closest('[wire\\:id]')
            : [...composingComponents].map((id) => document.querySelector(`[wire\\:id="${id}"]`)).find(Boolean);
        const id = root?.getAttribute('wire:id');
        if (!id || !composingComponents.has(id)) return;

        const component = findLivewireSafe(id);
        composingComponents.delete(id);
        if (component && typeof component.set === 'function') {
            component.set('composing', false);
        }
    }, 80);
});

document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;
    const box = event.target.closest?.('[data-reply-input]')?.closest('[wire\\:id]');
    const component = box ? findLivewireSafe(box.getAttribute('wire:id')) : null;
    if (component && typeof component.get === 'function' && component.get('replyToId')) {
        event.stopPropagation();
        component.call('cancelReply');
    }
});

// Clear comment form after successful add
window.addEventListener('commentAdded', () => {
    document.querySelectorAll('[data-livewire-comment-form]').forEach((form) => {
        const ce = form.querySelector('[data-comment-input]');
        if (ce) { ce.innerHTML = ''; ce.dispatchEvent(new Event('input', { bubbles: true })); }
        const typeInput = form.querySelector('[data-comment-type]');
        if (typeInput) typeInput.value = 'text';
        const gifUrl = form.querySelector('[data-comment-gif-url]');
        if (gifUrl) gifUrl.value = '';
        const att = form.querySelector('[data-media-attachment]');
        if (att) att.classList.add('hidden');
    });
});

// Quando la pagina viene ripristinata dalla bfcache (back/forward), lo stato
// DOM Ã¨ congelato e puÃ² risultare non aggiornato rispetto ai dati server
// (like/ripubblicati/preferiti). Forziamo un refresh in quel caso.
window.addEventListener('pageshow', (event) => {
    if (!event.persisted) {
        return;
    }

    const hasInteractiveState = document.querySelector(
        '[data-feed-row] [data-like-button], [data-feed-row] [data-repost-button], [data-feed-row] [data-save-button]'
    );

    if (hasInteractiveState) {
        window.location.reload();
    }
});

// Pausa/ripresa del feed quando si apre/chiude il visualizzatore storie
let autoScrollBeforeStories = false;
window.addEventListener('stories-viewer-toggle', (event) => {
    const open = event.detail?.open === true;
    const feed = document.querySelector('[data-feed]');

    if (open) {
        autoScrollBeforeStories = autoScrollEnabled;
        autoScrollEnabled = false;
        window.autoScrollEnabled = false;
        if (autoScrollTimer) {
            clearTimeout(autoScrollTimer);
            autoScrollTimer = null;
        }
        stopProgressAnimation();
        feed?.querySelectorAll('[data-feed-video]').forEach((feedVideo) => {
            if (!feedVideo.paused) feedVideo.pause();
        });
        return;
    }

    if (autoScrollBeforeStories) {
        autoScrollEnabled = true;
        window.autoScrollEnabled = true;
        resetAutoScroll();
    }

    const currentReel = getCurrentReel();
    const feedVideo = currentReel?.element?.querySelector('[data-feed-video]');
    if (feedVideo) {
        feedVideo.play().catch(() => {});
    }
});

