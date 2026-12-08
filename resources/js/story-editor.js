import { Picker } from 'emoji-mart';
import emojiData from '@emoji-mart/data/sets/15/facebook.json';
import {
    STORY_FILTERS,
    STORY_EFFECTS,
    STORY_BACKGROUNDS,
    STORY_TEXT_COLORS,
    STORY_TEXT_EFFECTS,
    STORY_FONTS,
    effectLayerHtml,
    effectPreviewHtml,
    filterPreviewHtml,
    storyOverlayHtml,
    escapeOverlay,
    slideImageCss,
    initStoryCountdowns,
} from './story-presets';
import { initSoundPicker } from './sound-picker';

const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

export const initStoryEditor = () => {
    const root = document.querySelector('[data-story-editor]');
    if (!root) {
        return;
    }

    const canvas = root.querySelector('[data-story-canvas]');
    const image = root.querySelector('[data-story-image]');
    const video = root.querySelector('[data-story-video]');
    const bgLayer = root.querySelector('[data-story-bg]');
    const overlayLayer = root.querySelector('[data-story-overlay]');
    const effectLayer = root.querySelector('[data-story-effect]');
    const emptyState = root.querySelector('[data-story-empty]');
    const slidesBox = root.querySelector('[data-story-slides]');
    const slideCount = root.querySelector('[data-story-slide-count]');
    const publishButton = root.querySelector('[data-story-publish]');
    const removeActiveButton = root.querySelector('[data-story-remove-active]');
    const fileInput = root.querySelector('[data-story-file-input]');
    const videoInput = root.querySelector('[data-story-video-input]');
    const panel = root.querySelector('[data-story-panel]');
    const widgetPanel = root.querySelector('[data-story-widget-panel]');
    const filterList = root.querySelector('[data-story-filter-list]');
    const effectList = root.querySelector('[data-story-effect-list]');
    const backgroundList = root.querySelector('[data-story-background-list]');
    const emojiPickerContainer = root.querySelector('[data-story-emoji-picker]');
    const trash = root.querySelector('[data-story-trash]');
    const textColors = root.querySelector('[data-story-text-colors]');
    const textInput = root.querySelector('[data-story-text-input]');
    const fontList = root.querySelector('[data-story-font-list]');
    const textEffectList = root.querySelector('[data-story-text-effect-list]');
    const uploadOverlay = document.querySelector('[data-story-upload-overlay]');
    const uploadTitle = document.querySelector('[data-story-upload-title]');
    const uploadSubtitle = document.querySelector('[data-story-upload-subtitle]');
    const soundBar = root.querySelector('[data-story-sound-bar]');
    const soundTitleEl = root.querySelector('[data-story-sound-title]');

    const state = {
        slides: [],
        activeIndex: -1,
        sound: null,
    };

    const getActive = () => state.slides[state.activeIndex] || null;

    const renderSoundBar = () => {
        if (!soundBar || !soundTitleEl) return;
        if (state.sound) {
            soundBar.classList.remove('hidden');
            soundBar.classList.add('flex');
            soundTitleEl.textContent = state.sound.title || 'Original sound';
        } else {
            soundBar.classList.add('hidden');
            soundBar.classList.remove('flex');
        }
    };

    let uid = 0;
    const nextId = () => `s${++uid}`;

    // ---------- media helpers ----------
    const loadImageDimensions = (file) => new Promise((resolve) => {
        const url = URL.createObjectURL(file);
        const img = new Image();
        img.onload = () => resolve({ width: img.naturalWidth, height: img.naturalHeight });
        img.onerror = () => resolve({ width: 0, height: 0 });
        img.src = url;
    });

    const isPortrait = (w, h) => !w || !h || h > w;

    // ---------- rendering ----------
    const renderCanvas = () => {
        const slide = getActive();
        const filterCss = slideImageCss(slide?.filter);

        if (!slide) {
            image.classList.add('hidden');
            video.classList.add('hidden');
            bgLayer.style.background = '';
            emptyState.classList.remove('hidden');
            overlayLayer.innerHTML = '';
            effectLayer.innerHTML = '';
            return;
        }

        emptyState.classList.add('hidden');

        if (slide.media_type === 'image' && slide.objectUrl) {
            video.classList.add('hidden');
            image.classList.remove('hidden');
            image.src = slide.objectUrl;
            image.style.filter = filterCss;
            bgLayer.style.background = '';
        } else if (slide.media_type === 'video' && slide.objectUrl) {
            image.classList.add('hidden');
            video.classList.remove('hidden');
            video.src = slide.objectUrl;
            video.style.filter = filterCss;
            bgLayer.style.background = '';
        } else {
            image.classList.add('hidden');
            video.classList.add('hidden');
            video.removeAttribute('src');
            bgLayer.style.background = slide.background || 'linear-gradient(160deg, #0f172a, #312e81)';
        }

        overlayLayer.innerHTML = storyOverlayHtml(slide.overlay || []);
        effectLayer.innerHTML = effectLayerHtml(slide.effect);

        overlayLayer.querySelectorAll('[data-story-overlay-item]').forEach((el) => {
            const item = (slide.overlay || []).find((o) => String(o.id) === el.dataset.overlayId);
            bindOverlayItem(el, item, slide);
        });
    };

    const slideThumbHtml = (slide, index) => {
        const active = index === state.activeIndex;
        let inner = '<span class="flex h-full w-full items-center justify-center text-zinc-400">';
        if (slide.media_type === 'image' && slide.objectUrl) {
            inner = `<img src="${slide.objectUrl}" alt="" class="h-full w-full object-cover">`;
        } else if (slide.media_type === 'video' && slide.objectUrl) {
            inner = `<span class="flex h-full w-full items-center justify-center bg-zinc-900 text-white"><svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"/></svg></span>`;
        } else if (slide.media_type === 'text') {
            inner = `<span class="flex h-full w-full items-center justify-center text-xs font-bold text-white" style="background:${slide.background || 'linear-gradient(160deg, #0f172a, #312e81)'}">Aa</span>`;
        }
        return `<button type="button" data-story-slide-btn="${index}"
            class="group relative h-20 w-12 shrink-0 overflow-hidden rounded-xl ring-2 transition ${active ? 'ring-(--accent)' : 'ring-white/10 hover:ring-white/30'}">
            ${inner}
            <span class="absolute inset-x-0 bottom-0 flex justify-center bg-gradient-to-t from-black/70 to-transparent py-0.5">
                <span class="text-[9px] font-semibold text-white">${index + 1}</span>
            </span>
            <span data-story-slide-remove="${index}"
                class="absolute right-0.5 top-0.5 flex h-4 w-4 items-center justify-center rounded-full bg-black/70 text-white/85 opacity-0 transition group-hover:opacity-100 hover:bg-red-500 hover:text-white"
                title="Elimina diapositiva">
                <svg xmlns="http://www.w3.org/2000/svg" width="9" height="9" viewBox="0 0 24 24">
                    <g fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round">
                        <path d="m6 6 12 12M18 6 6 18" />
                    </g>
                </svg>
            </span>
        </button>`;
    };

    const removeSlide = (index) => {
        const [removed] = state.slides.splice(index, 1);
        if (removed?.objectUrl) {
            URL.revokeObjectURL(removed.objectUrl);
        }
        if (state.activeIndex > index) {
            state.activeIndex -= 1;
        } else if (state.activeIndex === index) {
            state.activeIndex = Math.min(index, state.slides.length - 1);
        }
        renderCanvas();
        renderSlides();
    };

    const renderSlides = () => {
        slidesBox.innerHTML = state.slides.map(slideThumbHtml).join('') || '<p class="px-2 py-4 text-center text-xs text-zinc-500">Nessuna diapositiva ancora.</p>';
        slideCount.textContent = `${state.slides.length} ${state.slides.length === 1 ? 'diapositiva' : 'diapositive'}`;
        publishButton.disabled = state.slides.length === 0;
        removeActiveButton.disabled = state.slides.length === 0 || !state.slides[state.activeIndex];

        slidesBox.querySelectorAll('[data-story-slide-btn]').forEach((button) => {
            button.addEventListener('click', () => {
                state.activeIndex = Number(button.dataset.storySlideBtn);
                renderCanvas();
                renderSlides();
                closePanels();
            });
        });

        slidesBox.querySelectorAll('[data-story-slide-remove]').forEach((removeButton) => {
            removeButton.addEventListener('click', (event) => {
                event.stopPropagation();
                event.preventDefault();
                removeSlide(Number(removeButton.dataset.storySlideRemove));
            });
        });
    };

    // ---------- text overlays ----------
    const selectTextItem = (item, slide) => {
        if (!slide || !item) return;
        (slide.overlay || []).forEach((o) => {
            o.active = o.id === item.id;
        });
        textInput.value = item.text || '';
        overlayLayer.querySelectorAll('[data-story-overlay-item]').forEach((el) => {
            el.classList.toggle('is-active', el.dataset.overlayId === String(item.id));
        });
        renderTextColors();
        renderFonts();
        renderTextEffects();
        renderWidgetPanel();
    };

    const isEditableTextItem = (item) => !item.type || item.type === 'text';

    const WIDGET_FIELDS = {
        poll: [['[data-poll-question]', 'question'], ['[data-poll-option]', 'options']],
        quiz: [['[data-quiz-question]', 'question'], ['[data-quiz-option]', 'options']],
        slider: [['[data-slider-label]', 'label']],
        question: [['[data-question-text]', 'question']],
        location: [['[data-location-text]', 'location']],
    };

    const bindOverlayItem = (el, item, slide) => {
        if (!item) return;

        el.classList.add('cursor-move');
        el.dataset.textId = item.id;
        if (item.active) {
            el.classList.add('is-active');
        }

        if (isEditableTextItem(item)) {
            el.contentEditable = 'true';

            el.addEventListener('input', () => {
                item.text = el.textContent;
                textInput.value = el.textContent;
            });

            el.addEventListener('focus', () => {
                el.classList.remove('cursor-move');
                selectTextItem(item, slide);
            });
            el.addEventListener('blur', () => {
                el.classList.add('cursor-move');
                item.text = el.textContent || 'Testo';
                renderCanvas();
            });
        }

        (WIDGET_FIELDS[item.type] || []).forEach(([selector, key]) => {
            el.querySelectorAll(selector).forEach((field, index) => {
                field.contentEditable = 'true';
                field.addEventListener('focus', () => selectTextItem(item, slide));
                field.addEventListener('blur', () => {
                    const value = field.textContent || '';
                    if (key === 'options') {
                        if (item.options && item.options[index] !== undefined && value) {
                            item.options[index] = value;
                        }
                    } else if (value) {
                        item[key] = value;
                    }
                });
            });
        });

        const startDrag = (event) => {
            if (event.target.closest('[data-text-remove]')) return;
            if (document.activeElement === el) {
                event.stopPropagation();
                return;
            }
            event.preventDefault();
            selectTextItem(item, slide);
            el.classList.add('cursor-grabbing');

            const rect = canvas.getBoundingClientRect();
            const startX = event.clientX;
            const startY = event.clientY;
            const origX = Number(item.x) || 50;
            const origY = Number(item.y) || 50;
            let dragged = false;
            let overTrash = false;

            if (trash) trash.classList.add('story-trash-visible');

            const snap = (value) => Math.round(value / 5) * 5;

            const move = (moveEvent) => {
                const dx = (moveEvent.clientX - startX) / rect.width * 100;
                const dy = (moveEvent.clientY - startY) / rect.height * 100;
                if (Math.abs(dx) > 0.4 || Math.abs(dy) > 0.4) {
                    dragged = true;
                }
                item.x = Math.max(4, Math.min(96, snap(origX + dx)));
                item.y = Math.max(4, Math.min(96, snap(origY + dy)));
                el.style.left = `${item.x}%`;
                el.style.top = `${item.y}%`;

                if (trash) {
                    const trashRect = trash.getBoundingClientRect();
                    const inside = moveEvent.clientX >= trashRect.left && moveEvent.clientX <= trashRect.right
                        && moveEvent.clientY >= trashRect.top && moveEvent.clientY <= trashRect.bottom;
                    overTrash = inside;
                    trash.classList.toggle('story-trash-hover', inside);
                }
            };

            const up = (upEvent) => {
                document.removeEventListener('pointermove', move);
                document.removeEventListener('pointerup', up);
                el.classList.remove('cursor-grabbing');
                if (trash) {
                    trash.classList.remove('story-trash-visible');
                    trash.classList.remove('story-trash-hover');
                }

                if (overTrash) {
                    slide.overlay = (slide.overlay || []).filter((o) => String(o.id) !== String(item.id));
                    renderCanvas();
                    renderTextColors();
                    renderFonts();
                    renderTextEffects();
                    renderWidgetPanel();
                    return;
                }

                if (!dragged && upEvent.target === el && isEditableTextItem(item)) {
                    el.focus();
                }
            };

            document.addEventListener('pointermove', move);
            document.addEventListener('pointerup', up);
        };

        const resizeHandle = el.querySelector('[data-story-resize]');
        if (resizeHandle) {
            resizeHandle.addEventListener('pointerdown', (event) => {
                event.preventDefault();
                event.stopPropagation();
                selectTextItem(item, slide);
                el.classList.add('cursor-grabbing');

                const startX = event.clientX;
                const isText = isEditableTextItem(item);
                const startValue = isText ? (Number(item.size) || 28) : (Number(item.width) || 160);
                const min = isText ? 12 : 60;
                const max = isText ? 72 : 300;

                const resizeMove = (moveEvent) => {
                    const delta = moveEvent.clientX - startX;
                    const next = Math.round(Math.max(min, Math.min(max, startValue + (isText ? delta * 0.35 : delta))));
                    if (isText) {
                        item.size = next;
                        el.style.fontSize = `${next}px`;
                    } else {
                        item.width = next;
                        el.style.width = `${next}px`;
                    }
                };

                const resizeUp = () => {
                    document.removeEventListener('pointermove', resizeMove);
                    document.removeEventListener('pointerup', resizeUp);
                    el.classList.remove('cursor-grabbing');
                    renderCanvas();
                };

                document.addEventListener('pointermove', resizeMove);
                document.addEventListener('pointerup', resizeUp);
            });
        }

        if (WIDGET_FIELDS[item.type]) {
            el.addEventListener('pointerdown', (event) => {
                if (event.target.closest('[contenteditable="true"]')) {
                    event.stopPropagation();
                    selectTextItem(item, slide);
                    return;
                }
                startDrag(event);
            });
        } else {
            el.addEventListener('pointerdown', startDrag);
        }
    };

    const addTextItem = (text) => {
        const slide = getActive();
        if (!slide) return;

        const item = {
            id: nextId(),
            text: text || 'Il tuo testo',
            color: '#ffffff',
            size: 28,
            x: 50,
            y: 50,
            font: 'default',
            text_effect: 'shadow',
            active: true,
        };
        slide.overlay = (slide.overlay || []).map((o) => ({ ...o, active: false }));
        slide.overlay.push(item);
        textInput.value = '';
        renderCanvas();
        renderTextColors();
        renderFonts();
        renderTextEffects();
    };

    const submitText = () => {
        const slide = getActive();
        if (!slide) return;
        const value = textInput.value.trim();
        if (!value) return;
        const activeItem = (slide.overlay || []).find((o) => o.active);
        if (activeItem) {
            activeItem.text = value;
            textInput.value = '';
            renderCanvas();
        } else {
            addTextItem(value);
        }
    };

    const renderTextColors = () => {
        const activeText = (getActive()?.overlay || []).find((o) => o.active);
        textColors.innerHTML = STORY_TEXT_COLORS.map((c) => {
            const active = activeText?.color === c.value;
            return `
            <button type="button" data-text-color="${c.value}" aria-label="${c.label}"
                class="h-7 w-7 rounded-full transition hover:scale-110 ${active ? 'ring-2 ring-(--accent)' : 'ring-2 ring-white/20'}"
                style="background:${c.value};"></button>
        `;
        }).join('');
        textColors.querySelectorAll('[data-text-color]').forEach((button) => {
            button.addEventListener('click', () => {
                const slide = getActive();
                const activeText = (slide?.overlay || []).find((o) => o.active);
                if (!activeText) return;
                activeText.color = button.dataset.textColor;
                renderCanvas();
                renderTextColors();
            });
        });
    };

    const renderFonts = () => {
        const activeText = (getActive()?.overlay || []).find((o) => o.active);
        fontList.innerHTML = Object.entries(STORY_FONTS).map(([key, f]) => {
            const active = activeText?.font === key;
            return `
            <button type="button" data-story-font="${key}"
                class="flex shrink-0 flex-col items-center gap-1 rounded-xl border px-2.5 py-1.5 transition hover:bg-white/[0.09] ${active ? 'border-(--accent) bg-(--accent)/15' : 'border-white/10 bg-white/[0.03]'}">
                <span class="text-base font-bold text-white" style="font-family:${f.family};">Aa</span>
                <span class="text-[9px] font-medium ${active ? 'text-white' : 'text-zinc-400'}">${f.label}</span>
            </button>
        `;
        }).join('');
        fontList.querySelectorAll('[data-story-font]').forEach((button) => {
            button.addEventListener('click', () => {
                const slide = getActive();
                const activeText = (slide?.overlay || []).find((o) => o.active);
                if (!activeText) return;
                activeText.font = button.dataset.storyFont;
                renderCanvas();
                renderFonts();
            });
        });
    };

    const renderTextEffects = () => {
        const activeText = (getActive()?.overlay || []).find((o) => o.active);
        textEffectList.innerHTML = Object.entries(STORY_TEXT_EFFECTS).map(([key, e]) => {
            const active = activeText?.text_effect === key;
            return `
            <button type="button" data-story-text-effect="${key}"
                class="flex shrink-0 flex-col items-center gap-1 rounded-xl border px-2.5 py-1.5 transition hover:bg-white/[0.09] ${active ? 'border-(--accent) bg-(--accent)/15' : 'border-white/10 bg-white/[0.03]'}">
                <span class="story-text-fx-${key} text-base font-bold text-white">Aa</span>
                <span class="text-[9px] font-medium ${active ? 'text-white' : 'text-zinc-400'}">${e.label}</span>
            </button>
        `;
        }).join('');
        textEffectList.querySelectorAll('[data-story-text-effect]').forEach((button) => {
            button.addEventListener('click', () => {
                const slide = getActive();
                const activeText = (slide?.overlay || []).find((o) => o.active);
                if (!activeText) return;
                activeText.text_effect = button.dataset.storyTextEffect;
                renderCanvas();
                renderTextEffects();
            });
        });
    };

    const renderFilters = () => {
        const slide = getActive();
        const current = slide?.filter || 'none';
        filterList.innerHTML = Object.entries(STORY_FILTERS).map(([key, f]) => {
            const active = key === current;
            return `
            <button type="button" data-story-filter="${key}"
                class="group relative flex shrink-0 flex-col items-center gap-1.5 rounded-xl p-2 transition hover:bg-white/[0.08]">
                ${filterPreviewHtml(key)}
                <span class="pointer-events-none absolute -top-0.5 right-0.5 flex h-4 w-4 items-center justify-center rounded-full ${active ? 'bg-(--accent) text-(--accent-foreground)' : 'bg-white/10 text-transparent'}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="9" height="9" viewBox="0 0 24 24">
                        <g fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m4 12 5 5L20 6" />
                        </g>
                    </svg>
                </span>
                <span class="text-[10px] font-medium ${active ? 'text-white' : 'text-zinc-300'}">${f.label}</span>
            </button>
        `;
        }).join('');
        filterList.querySelectorAll('[data-story-filter]').forEach((button) => {
            button.addEventListener('click', () => {
                const slide = getActive();
                if (!slide) return;
                slide.filter = button.dataset.storyFilter;
                renderCanvas();
                renderFilters();
            });
        });
    };

    const renderEffects = () => {
        const slide = getActive();
        const current = slide?.effect || 'none';
        effectList.innerHTML = Object.entries(STORY_EFFECTS).map(([key, e]) => {
            const active = key === current;
            return `
            <button type="button" data-story-effect="${key}"
                class="group relative flex shrink-0 flex-col items-center gap-1.5 rounded-xl p-2 transition hover:bg-white/[0.08]">
                ${effectPreviewHtml(key)}
                <span class="pointer-events-none absolute -top-0.5 right-0.5 flex h-4 w-4 items-center justify-center rounded-full ${active ? 'bg-(--accent) text-(--accent-foreground)' : 'bg-white/10 text-transparent'}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="9" height="9" viewBox="0 0 24 24">
                        <g fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m4 12 5 5L20 6" />
                        </g>
                    </svg>
                </span>
                <span class="text-[10px] font-medium ${active ? 'text-white' : 'text-zinc-300'}">${e.label}</span>
            </button>
        `;
        }).join('');
        effectList.querySelectorAll('[data-story-effect]').forEach((button) => {
            button.addEventListener('click', () => {
                const slide = getActive();
                if (!slide) return;
                slide.effect = button.dataset.storyEffect;
                renderCanvas();
                renderEffects();
            });
        });
    };

    const renderBackgrounds = () => {
        const slide = getActive();
        const current = slide?.background || '';
        backgroundList.innerHTML = STORY_BACKGROUNDS.map((b, index) => {
            const active = b.css === current;
            return `
            <button type="button" data-story-background="${index}"
                class="group relative flex shrink-0 flex-col items-center gap-1.5 rounded-xl p-2 transition hover:bg-white/[0.08]">
                <span class="relative block h-[74px] w-[42px] overflow-hidden rounded-xl shadow-lg ring-1 ring-white/15" style="background:${b.css};">
                    <span class="pointer-events-none absolute right-1 top-1 flex h-4 w-4 items-center justify-center rounded-full ${active ? 'bg-(--accent) text-(--accent-foreground)' : 'bg-black/50 text-transparent'}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="9" height="9" viewBox="0 0 24 24">
                            <g fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m4 12 5 5L20 6" />
                            </g>
                        </svg>
                    </span>
                </span>
                <span class="text-[10px] font-medium ${active ? 'text-white' : 'text-zinc-300'}">${b.label}</span>
            </button>
        `;
        }).join('');
        backgroundList.querySelectorAll('[data-story-background]').forEach((button) => {
            button.addEventListener('click', () => {
                const css = STORY_BACKGROUNDS[Number(button.dataset.storyBackground)].css;
                const current = getActive();

                const isFreshTextSlide = current
                    && current.media_type === 'text'
                    && !current.file
                    && (current.overlay || []).length === 0;

                if (isFreshTextSlide) {
                    current.background = css;
                } else {
                    state.slides.push({
                        id: nextId(),
                        media_type: 'text',
                        background: css,
                        filter: 'none',
                        effect: 'none',
                        overlay: [],
                        duration: 5,
                    });
                    state.activeIndex = state.slides.length - 1;
                }
                renderCanvas();
                renderSlides();
                renderBackgrounds();
                openPanel('text');
            });
        });
    };

    const addEmoji = (emoji, unified) => {
        const slide = getActive();
        if (!slide || !emoji) return;
        slide.overlay = (slide.overlay || []).map((o) => ({ ...o, active: false }));
        slide.overlay.push({
            id: nextId(),
            type: 'emoji',
            text: emoji,
            unified: unified || '',
            color: '#ffffff',
            size: 56,
            width: 64,
            x: 50,
            y: 50,
            font: 'default',
            text_effect: 'none',
            active: true,
        });
        renderCanvas();
        renderTextColors();
        renderFonts();
        renderTextEffects();
    };

    const initEmojiPicker = () => {
        if (!emojiPickerContainer || emojiPickerContainer.dataset.pickerBound) return;
        emojiPickerContainer.dataset.pickerBound = '1';
        const picker = new Picker({
            data: emojiData,
            set: 'facebook',
            theme: 'dark',
            perLine: 12,
            maxFrequentRows: 1,
            emojiButtonSize: 34,
            emojiSize: 22,
            previewPosition: 'none',
            navPosition: 'top',
            onEmojiSelect: (emoji) => addEmoji(emoji.native || '', emoji.unified || ''),
        });
        picker.style.height = '100%';
        picker.style.width = '100%';
        emojiPickerContainer.appendChild(picker);
    };

    // ---------- GIF / Sticker (Giphy) ----------
    const addMediaItem = (url, kind) => {
        const slide = getActive();
        if (!slide || !url) return;
        slide.overlay = (slide.overlay || []).map((o) => ({ ...o, active: false }));
        slide.overlay.push({
            id: nextId(),
            type: kind,
            url,
            x: 50,
            y: 50,
            width: kind === 'gif' ? 160 : 120,
            active: true,
        });
        renderCanvas();
        renderTextColors();
        renderFonts();
        renderTextEffects();
    };

    const giphyPanelState = {};

    const initGiphyPanel = (kind) => {
        if (giphyPanelState[kind]) return;

        const results = root.querySelector(`[data-giphy-results][data-giphy-kind="${kind}"]`);
        const search = root.querySelector(`[data-giphy-search][data-giphy-kind="${kind}"]`);
        if (!results || !search) return;

        const state = { offset: 0, hasMore: true, loading: false };
        giphyPanelState[kind] = state;

        const GIPHY_KEY = window.GIPHY_KEY;
        const endpoint = kind === 'gif' ? 'gifs' : 'stickers';

        const renderItem = (item) => {
            const img = item.images?.fixed_width;
            const url = img?.webp || img?.gif || '';
            if (!url) return '';
            return `<button type="button" data-giphy-item="${kind}" data-gif-url="${escapeOverlay(url)}"
                class="group relative aspect-square overflow-hidden rounded-xl bg-zinc-800 ring-1 ring-white/10 transition hover:ring-2 hover:ring-(--accent)">
                <img src="${escapeOverlay(url)}" alt="" class="h-full w-full object-cover" loading="lazy">
            </button>`;
        };

        const bindItems = () => {
            results.querySelectorAll(`[data-giphy-item="${kind}"]:not([data-bound])`).forEach((button) => {
                button.dataset.bound = '1';
                button.addEventListener('click', () => addMediaItem(button.dataset.gifUrl, kind));
            });
        };

        const fetchPage = async (query, append) => {
            if (state.loading) return;
            state.loading = true;
            if (!append) {
                state.offset = 0;
                state.hasMore = true;
                results.innerHTML = '<p class="col-span-3 py-8 text-center text-xs text-zinc-500">Caricamento…</p>';
            }
            try {
                const apiUrl = query
                    ? `https://api.giphy.com/v1/${endpoint}/search?api_key=${GIPHY_KEY}&q=${encodeURIComponent(query)}&limit=20&offset=${state.offset}&rating=g`
                    : `https://api.giphy.com/v1/${endpoint}/trending?api_key=${GIPHY_KEY}&limit=20&offset=${state.offset}&rating=g`;
                const response = await fetch(apiUrl);
                if (!response.ok) throw new Error('giphy');
                const payload = await response.json();
                const items = payload.data || [];
                state.hasMore = items.length === 20;
                const html = items.map(renderItem).join('');
                if (append) {
                    results.insertAdjacentHTML('beforeend', html);
                } else {
                    results.innerHTML = html || '<p class="col-span-3 py-8 text-center text-xs text-zinc-500">Nessun risultato.</p>';
                }
                state.offset += items.length;
                bindItems();
            } catch {
                if (!append) {
                    results.innerHTML = `<p class="col-span-3 py-8 text-center text-xs text-zinc-500">${GIPHY_KEY ? 'Errore di caricamento.' : 'Chiave API Giphy non configurata.'}</p>`;
                }
            } finally {
                state.loading = false;
            }
        };

        let debounce = null;
        search.addEventListener('input', () => {
            clearTimeout(debounce);
            debounce = setTimeout(() => fetchPage(search.value.trim(), false), 400);
        });
        search.addEventListener('keydown', (event) => {
            if (event.key === 'Enter') {
                event.preventDefault();
                fetchPage(search.value.trim(), false);
            }
        });
        results.addEventListener('scroll', () => {
            if (state.hasMore && results.scrollTop + results.clientHeight >= results.scrollHeight - 140) {
                fetchPage(search.value.trim(), true);
            }
        });

        fetchPage('', false);
    };

    // ---------- interactive stickers (poll / date / countdown) ----------
    const addStickerItem = (type) => {
        const slide = getActive();
        if (!slide) return;
        slide.overlay = (slide.overlay || []).map((o) => ({ ...o, active: false }));
        const base = { id: nextId(), x: 50, y: 50, active: true };
        if (type === 'poll') {
            slide.overlay.push({ ...base, type: 'poll', question: 'La tua domanda?', options: ['Sì', 'No'] });
        } else if (type === 'quiz') {
            slide.overlay.push({ ...base, type: 'quiz', question: 'Quanto mi conosci?', options: ['Verissimo', 'Falso'], correct: 0 });
        } else if (type === 'slider') {
            slide.overlay.push({ ...base, type: 'slider', emoji: '😍', label: 'Quanto ti piace?', value: 70 });
        } else if (type === 'question') {
            slide.overlay.push({ ...base, type: 'question', question: 'Scrivimi qualcosa…' });
        } else if (type === 'location') {
            slide.overlay.push({ ...base, type: 'location', location: 'Roma, Italia' });
        } else if (type === 'date') {
            slide.overlay.push({ ...base, type: 'date' });
        } else if (type === 'countdown') {
            slide.overlay.push({ ...base, type: 'countdown', title: 'Countdown', note: 'Fino a quando finisce', end_at: new Date(Date.now() + 24 * 60 * 60 * 1000).toISOString() });
        }
        renderCanvas();
        renderTextColors();
        renderFonts();
        renderTextEffects();
        renderWidgetPanel();
    };

    const markActivePanel = () => {
        // visual feedback handled via re-render; no-op for simplicity
    };

    // ---------- widget personalization panel ----------
    const LOCATION_PRESETS = [
        'Roma, Italia', 'Milano, Italia', 'Napoli, Italia', 'Torino, Italia',
        'Bologna, Italia', 'Firenze, Italia', 'Palermo, Italia', 'Venezia, Italia',
        'Genova, Italia', 'Verona, Italia',
    ];

    const widgetField = (key, label, inner) => `<div class="story-widget-field"><label>${label}</label>${inner}</div>`;

    const widgetOptionsEditor = (item, min, max) => {
        const options = Array.isArray(item.options) && item.options.length ? item.options : [''];
        return `<div class="story-widget-options">
            ${options.map((option, index) => `
                <div class="story-widget-option-row">
                    <input type="text" data-widget-option="${index}" value="${escapeOverlay(option)}" placeholder="Opzione ${index + 1}">
                    ${options.length > min ? `<button type="button" class="story-widget-icon-btn" data-widget-option-remove="${index}" aria-label="Rimuovi opzione" title="Rimuovi">−</button>` : ''}
                </div>`).join('')}
            ${options.length < max ? '<button type="button" class="story-widget-pill" data-widget-option-add>+ Aggiungi opzione</button>' : ''}
        </div>`;
    };

    const widgetPanelHtml = (item) => {
        switch (item.type) {
            case 'poll':
                return widgetField('question', 'Domanda', `<input type="text" data-widget-field="question" value="${escapeOverlay(item.question || '')}" placeholder="La tua domanda?">`)
                    + widgetField('', 'Opzioni', widgetOptionsEditor(item, 2, 4));
            case 'quiz':
                return widgetField('question', 'Domanda', `<input type="text" data-widget-field="question" value="${escapeOverlay(item.question || '')}" placeholder="Quanto mi conosci?">`)
                    + widgetField('', 'Opzioni', widgetOptionsEditor(item, 2, 4))
                    + widgetField('correct', 'Risposta corretta', `<select data-widget-field="correct">
                        ${(item.options || []).map((option, index) => `<option value="${index}" ${Number(item.correct) === index ? 'selected' : ''}>${escapeOverlay(option) || `Opzione ${index + 1}`}</option>`).join('')}
                    </select>`);
            case 'slider':
                return widgetField('emoji', 'Emoji principale', `<input type="text" data-widget-field="emoji" value="${escapeOverlay(item.emoji || '😍')}" maxlength="8">`)
                    + widgetField('label', 'Etichetta', `<input type="text" data-widget-field="label" value="${escapeOverlay(item.label || '')}" placeholder="Quanto ti piace?">`)
                    + widgetField('', 'Estremi', `<div class="story-widget-emoji-row">
                        <input type="text" data-widget-field="min_emoji" value="${escapeOverlay(item.min_emoji || '😢')}" maxlength="8" title="Emoji minimo">
                        <input type="number" data-widget-field="min" value="${escapeOverlay(item.min ?? 0)}" title="Minimo" min="0" max="100">
                        <input type="number" data-widget-field="max" value="${escapeOverlay(item.max ?? 100)}" title="Massimo" min="0" max="1000">
                        <input type="text" data-widget-field="max_emoji" value="${escapeOverlay(item.max_emoji || '😍')}" maxlength="8" title="Emoji massimo">
                    </div>`)
                    + widgetField('value', 'Valore di default', `<input type="number" data-widget-field="value" value="${escapeOverlay(item.value ?? 70)}" min="0" max="1000" step="1">`);
            case 'question':
                return widgetField('question', 'Domanda', `<input type="text" data-widget-field="question" value="${escapeOverlay(item.question || '')}" placeholder="Scrivimi qualcosa…">`)
                    + widgetField('placeholder', 'Testo nel campo risposta', `<input type="text" data-widget-field="placeholder" value="${escapeOverlay(item.placeholder || '')}" placeholder="La tua risposta…">`);
            case 'location':
                return widgetField('location', 'Posizione', `<input type="text" data-widget-field="location" value="${escapeOverlay(item.location || '')}" placeholder="Roma, Italia">`)
                    + widgetField('', 'Suggeriti', `<div class="story-widget-pills">
                        ${LOCATION_PRESETS.map((place) => `
                            <button type="button" class="story-widget-pill${item.location === place ? ' is-selected' : ''}" data-widget-location="${escapeOverlay(place)}">${escapeOverlay(place)}</button>`).join('')}
                    </div>`);
            case 'countdown':
                return widgetField('title', 'Titolo', `<input type="text" data-widget-field="title" value="${escapeOverlay(item.title || '')}" placeholder="Countdown">`)
                    + widgetField('note', 'Sottotitolo', `<input type="text" data-widget-field="note" value="${escapeOverlay(item.note || '')}" placeholder="Fino a quando finisce">`)
                    + widgetField('end_at', 'Scadenza', `<input type="datetime-local" data-widget-field="end_at" value="${widgetLocalDateTime(item.end_at)}">`);
            case 'date':
                return `<p class="text-xs text-zinc-400">Mostra la data corrente. Nessuna impostazione aggiuntiva.</p>`;
            default:
                return '';
        }
    };

    const widgetLocalDateTime = (value) => {
        const date = value ? new Date(value) : new Date(Date.now() + 24 * 60 * 60 * 1000);
        if (Number.isNaN(date.getTime())) return '';
        const pad = (n) => String(n).padStart(2, '0');
        return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}T${pad(date.getHours())}:${pad(date.getMinutes())}`;
    };

    const renderWidgetPanel = () => {
        if (!widgetPanel) return;
        const active = (getActive()?.overlay || []).find((o) => o.active);
        const type = active?.type;
        const isWidget = ['poll', 'quiz', 'slider', 'question', 'location', 'date', 'countdown'].includes(type);

        if (!isWidget) {
            widgetPanel.classList.add('hidden');
            widgetPanel.innerHTML = '';
            return;
        }

        hideAllPanels();
        widgetPanel.innerHTML = widgetPanelHtml(active);
        widgetPanel.classList.remove('hidden');
        panel.classList.remove('hidden');
        highlightTool(null);
        bindWidgetPanel(widgetPanel, active);
    };

    const bindWidgetPanel = (scope, item) => {
        const optionInputs = scope.querySelectorAll('[data-widget-option]');
        optionInputs.forEach((input) => {
            input.addEventListener('input', () => {
                const options = Array.isArray(item.options) ? [...item.options] : [];
                const index = Number(input.dataset.widgetOption);
                if (options[index] === undefined) return;
                options[index] = input.value;
                item.options = options;
                renderCanvas();
            });
            input.addEventListener('change', () => {
                renderWidgetPanel();
            });
        });

        scope.querySelector('[data-widget-option-add]')?.addEventListener('click', () => {
            item.options = [...(item.options || []), ''];
            renderWidgetPanel();
            renderCanvas();
        });

        scope.querySelectorAll('[data-widget-option-remove]').forEach((button) => {
            button.addEventListener('click', () => {
                const options = [...(item.options || [])];
                options.splice(Number(button.dataset.widgetOptionRemove), 1);
                item.options = options;
                if (Number.isInteger(item.correct)) {
                    item.correct = Math.min(item.correct, Math.max(0, options.length - 1));
                }
                renderWidgetPanel();
                renderCanvas();
            });
        });

        scope.querySelectorAll('[data-widget-field]').forEach((input) => {
            const key = input.dataset.widgetField;
            const apply = () => {
                if (input.type === 'number' || key === 'correct') {
                    item[key] = Number(input.value);
                } else if (input.type === 'datetime-local') {
                    item.end_at = input.value ? new Date(input.value).toISOString() : '';
                } else {
                    item[key] = input.value;
                }
                renderCanvas();
            };
            input.addEventListener('input', apply);
            input.addEventListener('change', () => {
                apply();
                renderWidgetPanel();
            });
        });

        scope.querySelectorAll('[data-widget-location]').forEach((button) => {
            button.addEventListener('click', () => {
                item.location = button.dataset.widgetLocation;
                renderWidgetPanel();
                renderCanvas();
            });
        });
    };

    // ---------- panels ----------
    const hideAllPanels = () => {
        ['filter', 'effect', 'background', 'text', 'emoji', 'gif', 'sticker', 'interactive', 'widget'].forEach((key) => {
            root.querySelector(`[data-story-${key}-panel]`)?.classList.add('hidden');
        });
    };

    const panelSections = {
        filter: () => {
            hideAllPanels();
            root.querySelector('[data-story-filter-panel]')?.classList.remove('hidden');
        },
        effect: () => {
            hideAllPanels();
            root.querySelector('[data-story-effect-panel]')?.classList.remove('hidden');
        },
        background: () => {
            hideAllPanels();
            root.querySelector('[data-story-background-panel]')?.classList.remove('hidden');
        },
        text: () => {
            hideAllPanels();
            root.querySelector('[data-story-text-panel]')?.classList.remove('hidden');
        },
        emoji: () => {
            hideAllPanels();
            root.querySelector('[data-story-emoji-panel]')?.classList.remove('hidden');
        },
        gif: () => {
            hideAllPanels();
            root.querySelector('[data-story-gif-panel]')?.classList.remove('hidden');
            initGiphyPanel('gif');
        },
        sticker: () => {
            hideAllPanels();
            root.querySelector('[data-story-sticker-panel]')?.classList.remove('hidden');
            initGiphyPanel('sticker');
        },
        interactive: () => {
            hideAllPanels();
            root.querySelector('[data-story-interactive-panel]')?.classList.remove('hidden');
        },
        close: () => hideAllPanels(),
    };

    const openPanel = (name) => {
        if (name === 'filter' && getActive()?.media_type === 'text') {
            name = 'background';
        }
        panelSections[name]();
        panel.classList.remove('hidden');
        highlightTool(name);
        if (name === 'text') {
            textInput.focus();
        }
    };

    const closePanels = () => {
        panelSections.close();
        panel.classList.add('hidden');
        highlightTool(null);
    };

    const highlightTool = (name) => {
        root.querySelectorAll('[data-story-tool-btn]').forEach((button) => {
            const isActive = button.dataset.storyTool === name;
            button.classList.toggle('story-tool-active', isActive);
            button.classList.toggle('story-tool-idle', !isActive);
        });
    };

    // ---------- adding slides ----------
    const ensureActiveSlide = () => {
        if (state.activeIndex < 0 || !state.slides[state.activeIndex]) {
            if (!state.slides.length) {
                state.slides.push({
                    id: nextId(),
                    media_type: 'text',
                    background: STORY_BACKGROUNDS[0].css,
                    filter: 'none',
                    effect: 'none',
                    overlay: [],
                    duration: 5,
                });
            }
            state.activeIndex = state.slides.length - 1;
        }
        return getActive();
    };

    const selectFile = (kind) => {
        const input = kind === 'video' ? videoInput : fileInput;
        input.value = '';
        input.click();
    };

    const handleMediaFile = async (kind) => {
        const input = kind === 'video' ? videoInput : fileInput;
        const file = input.files?.[0];
        if (!file) return;

        const slide = ensureActiveSlide();
        const dims = kind === 'image' ? await loadImageDimensions(file) : { width: 0, height: 0 };
        const portrait = kind === 'image' ? isPortrait(dims.width, dims.height) : true;

        if (kind === 'image') {
            slide.media_type = 'image';
            slide.portrait = portrait;
            slide.duration = 5;
        } else {
            slide.media_type = 'video';
            slide.duration = 15;
        }
        slide.file = file;
        slide.objectUrl = URL.createObjectURL(file);
        slide.background = null;

        renderCanvas();
        renderSlides();
        closePanels();
    };

    const addTextSlide = () => {
        const slide = {
            id: nextId(),
            media_type: 'text',
            background: STORY_BACKGROUNDS[state.slides.length % STORY_BACKGROUNDS.length].css,
            filter: 'none',
            effect: 'none',
            overlay: [],
            duration: 5,
        };
        state.slides.push(slide);
        state.activeIndex = state.slides.length - 1;
        renderCanvas();
        renderSlides();
        openPanel('text');
    };

    // ---------- publishing ----------
    const uploadMedia = (slide) => new Promise((resolve, reject) => {
        const formData = new FormData();
        formData.append('file', slide.file);

        const xhr = new XMLHttpRequest();
        xhr.open('POST', '/stories/upload', true);
        xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);
        xhr.setRequestHeader('Accept', 'application/json');
        xhr.upload.onprogress = (event) => {
            if (event.lengthComputable) {
                const pct = Math.round((event.loaded / event.total) * 100);
                uploadSubtitle.textContent = `Caricamento media ${pct}%`;
            }
        };
        xhr.onload = () => {
            try {
                const payload = JSON.parse(xhr.responseText);
                if (xhr.status === 200 && payload.ok) {
                    resolve(payload);
                } else {
                    reject(new Error(payload.error || 'Errore durante il caricamento'));
                }
            } catch {
                reject(new Error('Risposta non valida dal server'));
            }
        };
        xhr.onerror = () => reject(new Error('Errore di rete'));
        xhr.send(formData);
    });

    const publish = async () => {
        if (!state.slides.length || state.publishing) return;
        state.publishing = true;
        publishButton.disabled = true;

        uploadOverlay.classList.remove('hidden');
        uploadOverlay.classList.add('flex');
        uploadTitle.textContent = 'Pubblicazione in corso…';
        uploadSubtitle.textContent = 'Preparazione diapositive';

        try {
            const slides = [];
            for (let index = 0; index < state.slides.length; index += 1) {
                const slide = state.slides[index];
                uploadSubtitle.textContent = `Preparazione diapositiva ${index + 1} di ${state.slides.length}`;

                let mediaPath = null;
                let mediaType = slide.media_type;
                let duration = slide.duration || 5;

                if (slide.file) {
                    const result = await uploadMedia(slide);
                    mediaPath = result.path;
                    mediaType = result.media_type;
                    duration = result.duration;
                }

                slides.push({
                    media_type: mediaType,
                    media_path: mediaPath,
                    duration,
                    filter: slide.filter || 'none',
                    effect: slide.effect || 'none',
                    background: mediaType === 'text' ? (slide.background || null) : null,
                    overlay: (slide.overlay || []).map((o) => ({
                        id: o.id,
                        type: o.type || 'text',
                        text: o.text,
                        unified: o.unified,
                        color: o.color,
                        size: o.size,
                        x: Math.round(o.x),
                        y: Math.round(o.y),
                        font: o.font || 'default',
                        text_effect: o.text_effect || 'shadow',
                        url: o.url,
                        width: o.width,
                        question: o.question,
                        options: o.options,
                        correct: o.correct,
                        emoji: o.emoji,
                        label: o.label,
                        value: o.value,
                        min: o.min,
                        max: o.max,
                        min_emoji: o.min_emoji,
                        max_emoji: o.max_emoji,
                        location: o.location,
                        placeholder: o.placeholder,
                        title: o.title,
                        note: o.note,
                        end_at: o.end_at,
                    })),
                });
            }

            const response = await fetch('/stories', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                },
                body: JSON.stringify({
                    visibility: 'public',
                    slides,
                    sound_id: state.sound?.id || null,
                    sound_title: state.sound?.title || null,
                    sound_stream_url: state.sound?.url || null,
                }),
            });

            const payload = await response.json();
            if (!response.ok || !payload.ok) {
                throw new Error(payload.error || 'Impossibile pubblicare la storia');
            }

            uploadTitle.textContent = 'Storia pubblicata!';
            uploadSubtitle.textContent = '';

            setTimeout(() => {
                window.location.href = document.referrer && document.referrer.startsWith(window.location.origin)
                    ? document.referrer
                    : '/';
            }, 900);
        } catch (error) {
            state.publishing = false;
            publishButton.disabled = state.slides.length === 0;
            uploadOverlay.classList.add('hidden');
            uploadOverlay.classList.remove('flex');
            uploadTitle.textContent = 'Pubblicazione in corso…';
            uploadSubtitle.textContent = '';
            alert(error.message);
        }
    };

    // ---------- option carousels (prev/next arrows) ----------
    const initCarousels = (scope) => {
        scope.querySelectorAll('[data-story-carousel]').forEach((carousel) => {
            const scrollEl = carousel.querySelector('[data-carousel-scroll]');
            const prev = carousel.querySelector('[data-carousel-prev]');
            const next = carousel.querySelector('[data-carousel-next]');
            if (!scrollEl || !prev || !next) return;

            const update = () => {
                const maxScroll = scrollEl.scrollWidth - scrollEl.clientWidth;
                prev.disabled = scrollEl.scrollLeft <= 1;
                next.disabled = scrollEl.scrollLeft >= maxScroll - 1;
            };

            const scrollByPage = (direction) => {
                scrollEl.scrollBy({
                    left: direction * Math.max(140, scrollEl.clientWidth * 0.8),
                    behavior: 'smooth',
                });
            };

            prev.addEventListener('click', () => scrollByPage(-1));
            next.addEventListener('click', () => scrollByPage(1));
            scrollEl.addEventListener('scroll', update, { passive: true });
            window.addEventListener('resize', update);
            new MutationObserver(update).observe(scrollEl, { childList: true, subtree: true });
            if ('IntersectionObserver' in window) {
                new IntersectionObserver((entries) => {
                    if (entries.some((entry) => entry.isIntersecting)) update();
                }).observe(scrollEl);
            }
            update();
        });
    };

    // ---------- wiring ----------
    const soundPicker = initSoundPicker(root);

    const onSoundSelected = (event) => {
        const detail = event.detail || {};
        state.sound = {
            id: detail.id || null,
            title: detail.title || 'Original sound',
            url: detail.url || '',
        };
        renderSoundBar();
    };
    const onSoundCleared = () => {
        state.sound = null;
        renderSoundBar();
    };
    window.addEventListener('story:sound-selected', onSoundSelected);
    window.addEventListener('story:sound-cleared', onSoundCleared);

    root.querySelectorAll('[data-story-tool]').forEach((button) => {
        button.addEventListener('click', () => {
            const tool = button.dataset.storyTool;
            if (tool === 'photo') {
                ensureActiveSlide();
                selectFile('image');
            } else if (tool === 'video') {
                ensureActiveSlide();
                selectFile('video');
            } else if (tool === 'text') {
                ensureActiveSlide();
                openPanel('text');
            } else if (tool === 'filter' || tool === 'effect') {
                ensureActiveSlide();
                openPanel(tool);
            } else if (tool === 'background') {
                openPanel('background');
            } else if (tool === 'emoji') {
                ensureActiveSlide();
                openPanel('emoji');
                initEmojiPicker();
            } else if (tool === 'gif' || tool === 'sticker' || tool === 'interactive') {
                ensureActiveSlide();
                openPanel(tool);
            } else if (tool === 'music') {
                soundPicker?.open();
            }
        });
    });

    root.querySelectorAll('[data-story-sticker-add]').forEach((button) => {
        button.addEventListener('click', () => {
            ensureActiveSlide();
            addStickerItem(button.dataset.storyStickerAdd);
        });
    });

    root.querySelector('[data-story-sound-remove]')?.addEventListener('click', () => {
        state.sound = null;
        renderSoundBar();
    });

    root.querySelector('[data-story-add-slide]')?.addEventListener('click', addTextSlide);
    removeActiveButton?.addEventListener('click', () => {
        if (state.slides[state.activeIndex]) {
            removeSlide(state.activeIndex);
            closePanels();
        }
    });
    fileInput?.addEventListener('change', () => handleMediaFile('image'));
    videoInput?.addEventListener('change', () => handleMediaFile('video'));
    publishButton?.addEventListener('click', publish);

    root.querySelector('[data-story-editor-close]')?.addEventListener('click', () => {
        window.location.href = document.referrer && document.referrer.startsWith(window.location.origin)
            ? document.referrer
            : '/';
    });

    root.querySelector('[data-story-text-add]')?.addEventListener('click', () => {
        submitText();
    });
    textInput?.addEventListener('keydown', (event) => {
        if (event.key === 'Enter') {
            event.preventDefault();
            submitText();
        }
    });

    root.querySelector('[data-story-text-smaller]')?.addEventListener('click', () => {
        const slide = getActive();
        const activeText = (slide?.overlay || []).find((o) => o.active);
        if (activeText) {
            activeText.size = Math.max(12, (activeText.size || 28) - 4);
            renderCanvas();
        }
    });
    root.querySelector('[data-story-text-larger]')?.addEventListener('click', () => {
        const slide = getActive();
        const activeText = (slide?.overlay || []).find((o) => o.active);
        if (activeText) {
            activeText.size = Math.min(64, (activeText.size || 28) + 4);
            renderCanvas();
        }
    });

    panel.addEventListener('click', (event) => {
        if (event.target === panel || event.target.closest('[data-story-panel]') === panel && event.target === panel) {
            return;
        }
    });

    renderFilters();
    renderEffects();
    renderBackgrounds();
    renderTextColors();
    renderFonts();
    renderTextEffects();
    renderSlides();
    renderCanvas();
    initCarousels(root);
    initStoryCountdowns();
};
