const PREVIEW_MAX = 30;

const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (char) => ({
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#39;',
}[char]));

const fmt = (seconds) => {
    const m = Math.floor(seconds / 60);
    const sec = Math.floor(seconds % 60);
    return `${m}:${String(sec).padStart(2, '0')}`;
};

export const initSoundPicker = (root) => {
    const modal = root?.querySelector('[data-story-sound-modal]');
    if (!modal) {
        return null;
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    const audioEl = modal.querySelector('#sound-preview-player');
    const playerBar = modal.querySelector('#sound-player-bar');
    const playerTitle = modal.querySelector('#player-title');
    const playerCreator = modal.querySelector('#player-creator');
    const playerPlayBtn = modal.querySelector('#player-play-btn');
    const playerCloseBtn = modal.querySelector('#player-close-btn');
    const playerProgress = modal.querySelector('#player-progress');
    const playerCurrent = modal.querySelector('#player-current');
    const playerDuration = modal.querySelector('#player-duration');
    const selectedBadge = modal.querySelector('#sound-selected-badge');
    const soundSearch = modal.querySelector('#sound-search');
    const searchContainer = modal.querySelector('#search-sounds');
    const searchSection = modal.querySelector('#search-section');
    const soundTabPanels = modal.querySelector('#sound-tab-panels');
    const useOriginalButton = modal.querySelector('#sound-use-original');

    const savedSoundIds = (() => {
        try {
            return JSON.parse(modal.dataset.savedSoundIds || '[]');
        } catch {
            return [];
        }
    })();

    const tabIds = ['for-you', 'saved', 'recent'];
    const tabEls = {};
    const tabBtns = modal.querySelectorAll('.sound-tab-btn');
    tabIds.forEach((id) => {
        tabEls[id] = modal.querySelector('#sound-tab-' + id);
    });

    let currentPlayingItem = null;
    let currentSelection = null;

    const stopPreview = () => {
        if (!audioEl) return;
        audioEl.pause();
        audioEl.removeAttribute('src');
        audioEl.load();
        if (playerBar) playerBar.classList.add('hidden');
        modal.querySelectorAll('.sound-playing').forEach((el) => {
            el.classList.remove('sound-playing');
            const indicator = el.querySelector('.sound-play-indicator');
            if (indicator) {
                indicator.classList.add('hidden');
                indicator.classList.remove('flex');
            }
        });
        if (playerPlayBtn) {
            playerPlayBtn.innerHTML = '<svg viewBox="0 0 24 24" class="ml-0.5 h-4 w-4" fill="currentColor"><polygon points="5,3 19,12 5,21"/></svg>';
        }
        currentPlayingItem = null;
    };

    const playPreview = (item) => {
        if (!audioEl || !item) return;
        const url = item.dataset.previewUrl || item.dataset.streamUrl || '';
        if (!url) return;

        if (currentPlayingItem === item && !audioEl.paused) {
            audioEl.pause();
            if (playerPlayBtn) {
                playerPlayBtn.innerHTML = '<svg viewBox="0 0 24 24" class="ml-0.5 h-4 w-4" fill="currentColor"><polygon points="5,3 19,12 5,21"/></svg>';
            }
            return;
        }
        if (currentPlayingItem === item && audioEl.paused) {
            audioEl.play();
            if (playerPlayBtn) {
                playerPlayBtn.innerHTML = '<svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="3"><rect x="6" y="4" width="4" height="16"/><rect x="14" y="4" width="4" height="16"/></svg>';
            }
            return;
        }

        stopPreview();
        currentPlayingItem = item;
        audioEl.src = url;
        audioEl.currentTime = 0;
        audioEl.play();

        if (playerTitle) playerTitle.textContent = item.dataset.title || 'Sconosciuto';
        if (playerCreator) playerCreator.textContent = item.dataset.artist || 'Sconosciuto';
        if (playerBar) playerBar.classList.remove('hidden');
        if (playerProgress) playerProgress.style.width = '0%';
        if (playerCurrent) playerCurrent.textContent = '0:00';
        if (playerDuration) playerDuration.textContent = '0:30';
        if (playerPlayBtn) {
            playerPlayBtn.innerHTML = '<svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="3"><rect x="6" y="4" width="4" height="16"/><rect x="14" y="4" width="4" height="16"/></svg>';
        }

        item.classList.add('sound-playing');
        const indicator = item.querySelector('.sound-play-indicator');
        if (indicator) {
            indicator.classList.remove('hidden');
            indicator.classList.add('flex');
        }
    };

    if (audioEl) {
        audioEl.addEventListener('timeupdate', () => {
            if (!currentPlayingItem) return;
            const t = Math.min(audioEl.currentTime, PREVIEW_MAX);
            const pct = (t / PREVIEW_MAX) * 100;
            if (playerProgress) playerProgress.style.width = `${pct}%`;
            if (playerCurrent) playerCurrent.textContent = fmt(t);
            if (audioEl.currentTime >= PREVIEW_MAX) {
                audioEl.pause();
                audioEl.currentTime = 0;
                if (playerProgress) playerProgress.style.width = '0%';
                if (playerCurrent) playerCurrent.textContent = '0:00';
                stopPreview();
            }
        });
        audioEl.addEventListener('ended', () => {
            stopPreview();
        });
    }

    playerPlayBtn?.addEventListener('click', () => {
        if (!audioEl || !audioEl.src) return;
        if (audioEl.paused) {
            audioEl.play();
            playerPlayBtn.innerHTML = '<svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="3"><rect x="6" y="4" width="4" height="16"/><rect x="14" y="4" width="4" height="16"/></svg>';
        } else {
            audioEl.pause();
            playerPlayBtn.innerHTML = '<svg viewBox="0 0 24 24" class="ml-0.5 h-4 w-4" fill="currentColor"><polygon points="5,3 19,12 5,21"/></svg>';
        }
    });
    playerCloseBtn?.addEventListener('click', stopPreview);

    const initSaveBtns = (scope) => {
        scope.querySelectorAll('.sound-save-btn').forEach((btn) => {
            if (btn.dataset.storySaveBound) return;
            btn.dataset.storySaveBound = '1';
            btn.addEventListener('click', async (event) => {
                event.stopPropagation();
                const id = btn.dataset.soundId;
                if (!id) return;
                try {
                    const response = await fetch(`/sounds/${id}/toggle-save`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        body: JSON.stringify({}),
                    });
                    if (!response.ok) {
                        if (response.status === 401) alert('Devi effettuare il login');
                        return;
                    }
                    const payload = await response.json();
                    const nowSaved = Boolean(payload.saved);
                    btn.dataset.saved = nowSaved ? '1' : '0';
                    const svg = btn.querySelector('svg');
                    if (nowSaved) {
                        btn.classList.remove('text-zinc-500');
                        btn.classList.add('text-(--accent)');
                        svg?.setAttribute('fill', 'currentColor');
                    } else {
                        btn.classList.remove('text-(--accent)');
                        btn.classList.add('text-zinc-500');
                        svg?.setAttribute('fill', 'none');
                    }
                } catch {
                    // Errore di rete, ignora
                }
            });
        });
    };

    const selectItem = (item) => {
        const id = item.dataset.soundId ? Number(item.dataset.soundId) : null;
        const title = item.dataset.title || item.dataset.artist || 'Original sound';
        const artist = item.dataset.artist || '';
        const url = item.dataset.previewUrl || item.dataset.streamUrl || '';
        currentSelection = { id, title, artist, url };
        stopPreview();
        close();
        window.dispatchEvent(new CustomEvent('story:sound-selected', {
            detail: { ...currentSelection },
        }));
    };

    const clearSound = () => {
        currentSelection = null;
        stopPreview();
        close();
        window.dispatchEvent(new CustomEvent('story:sound-cleared', { detail: {} }));
    };

    const open = () => {
        if (selectedBadge) {
            selectedBadge.textContent = currentSelection?.title || 'Original sound';
        }
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
        window.setTimeout(() => soundSearch?.focus(), 120);
    };

    const close = () => {
        stopPreview();
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
    };

    // Delegazione: click sull'icona play → anteprima; click sulla riga → seleziona
    modal.addEventListener('click', (event) => {
        if (event.target === modal) {
            close();
            return;
        }
        const indicator = event.target.closest('.sound-play-indicator');
        if (indicator) {
            event.stopPropagation();
            const item = indicator.closest('.sound-item');
            if (item) playPreview(item);
            return;
        }
        const item = event.target.closest('.sound-item');
        if (item) {
            selectItem(item);
        }
    });

    const sectionHeader = (label) =>
        `<p class="mb-1.5 flex items-center gap-1.5 px-1 text-[10px] font-semibold uppercase tracking-[0.18em] text-zinc-500">${label}</p>`;

    const renderItunesTrack = (track) => `
        <button type="button" class="sound-item group flex w-full items-center gap-3 rounded-xl border border-transparent px-3 py-2.5 text-left transition-colors hover:border-white/10 hover:bg-white/[0.08]"
            data-stream-url="${track.stream_url || ''}"
            data-artwork="${track.artwork || ''}"
            data-title="${(track.title || '').replace(/"/g, '&quot;')}"
            data-artist="${(track.artist || '').replace(/"/g, '&quot;')}">
            ${track.artwork
                ? `<img src="${track.artwork}" class="h-10 w-10 shrink-0 rounded-lg object-cover" alt="" loading="lazy">`
                : `<span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-(--accent)/15">
                    <svg viewBox="0 0 24 24" class="h-5 w-5 text-(--accent)" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg>
                </span>`}
            <div class="min-w-0 flex-1">
                <div class="flex items-center gap-2">
                    <span class="truncate text-sm font-semibold text-white">${(track.title || '').replace(/"/g, '&quot;')}</span>
                    <span class="ml-auto shrink-0 rounded px-1.5 py-0.5 text-[9px] font-bold tracking-wide uppercase bg-(--accent)/15 text-(--accent)">iTunes</span>
                </div>
                <span class="block truncate text-[11px] text-zinc-500">${(track.artist || '').replace(/"/g, '&quot;')}</span>
            </div>
            <span class="sound-play-indicator invisible group-hover:visible flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-(--accent)/15 text-(--accent)">
                <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="currentColor"><polygon points="5,3 19,12 5,21"/></svg>
            </span>
        </button>`;

    const renderSearchResults = (dbItems, itunesItems) => {
        if (!searchContainer) return;
        searchContainer.innerHTML = '';
        if ((!dbItems || !dbItems.length) && (!itunesItems || !itunesItems.length)) {
            searchContainer.innerHTML = '<p class="py-4 text-center text-xs text-zinc-500 dark:text-zinc-400">Nessun suono trovato.</p>';
            return;
        }
        const isSaved = (id) => Array.isArray(savedSoundIds) && savedSoundIds.includes(id);
        let html = '';
        if (itunesItems && itunesItems.length) {
            html += sectionHeader('<svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="currentColor"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg> Da iTunes');
            html += itunesItems.map(renderItunesTrack).join('');
        }
        if (dbItems && dbItems.length) {
            html += sectionHeader('<svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg> I tuoi suoni');
            html += dbItems.map((sound) => {
                const saved = isSaved(sound.id);
                return `
                <button type="button" class="sound-item group flex w-full items-center gap-3 rounded-xl border border-transparent px-3 py-2.5 text-left transition-colors hover:border-white/10 hover:bg-white/[0.08]" data-sound-id="${sound.id}" data-title="${(sound.title || '').replace(/"/g, '&quot;')}" data-artist="${(sound.creator_name || 'Creator').replace(/"/g, '&quot;')}" data-preview-url="${sound.preview_url || sound.audio_url || ''}">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-white/[0.06]">
                        <svg viewBox="0 0 24 24" class="h-5 w-5 text-zinc-400" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg>
                    </span>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2">
                            <span class="truncate text-sm font-semibold text-white">${escapeHtml(sound.title)}</span>
                            <span class="sound-save-btn ml-auto shrink-0 cursor-pointer rounded p-0.5 transition-colors ${saved ? 'text-(--accent)' : 'text-zinc-500 hover:text-(--accent)'}" data-sound-id="${sound.id}" data-saved="${saved ? '1' : '0'}" role="button" tabindex="0">
                                <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="${saved ? 'currentColor' : 'none'}" stroke="currentColor" stroke-width="2">
                                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                                </svg>
                            </span>
                        </div>
                        <span class="block truncate text-[11px] text-zinc-500">${escapeHtml(sound.creator_name || 'Creator')}</span>
                    </div>
                    <span class="sound-play-indicator invisible group-hover:visible flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-(--accent)/15 text-(--accent)">
                        <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="currentColor"><polygon points="5,3 19,12 5,21"/></svg>
                    </span>
                </button>`;
            }).join('');
        }
        searchContainer.innerHTML = html;
        initSaveBtns(searchContainer);
    };

    if (soundSearch) {
        let searchTimer;
        const searchUrl = modal.dataset.searchUrl || '/sounds-search';
        const tracksUrl = modal.dataset.tracksUrl || '/music/tracks';
        soundSearch.addEventListener('input', () => {
            const q = soundSearch.value.trim();
            clearTimeout(searchTimer);
            searchTimer = setTimeout(async () => {
                if (!q) {
                    if (soundTabPanels) soundTabPanels.classList.remove('hidden');
                    if (searchSection) searchSection.classList.add('hidden');
                    return;
                }
                if (soundTabPanels) soundTabPanels.classList.add('hidden');
                if (searchSection) searchSection.classList.remove('hidden');
                const dbUrl = new URL(searchUrl, window.location.origin);
                dbUrl.searchParams.set('q', q);
                const itUrl = new URL(tracksUrl, window.location.origin);
                itUrl.searchParams.set('type', 'search');
                itUrl.searchParams.set('q', q);
                itUrl.searchParams.set('limit', '12');
                try {
                    const [dbRes, itRes] = await Promise.all([
                        fetch(dbUrl.toString(), { headers: { Accept: 'application/json' } }),
                        fetch(itUrl.toString(), { headers: { Accept: 'application/json' } }),
                    ]);
                    const [dbPayload, itPayload] = await Promise.all([
                        dbRes.ok ? dbRes.json() : { data: [] },
                        itRes.ok ? itRes.json() : { data: [] },
                    ]);
                    renderSearchResults(dbPayload.data || [], itPayload.data || []);
                } catch {
                    // Errore di rete, ignora
                }
            }, 220);
        });
    }

    tabBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = btn.dataset.soundTab;
            tabBtns.forEach((b) => {
                b.classList.remove('is-active', 'border-(--accent)/40', 'bg-(--accent)/15', 'text-(--accent)', 'shadow-sm', 'shadow-(--accent)/10');
                b.classList.add('border-white/[0.08]', 'bg-white/[0.04]', 'text-zinc-400');
            });
            btn.classList.remove('border-white/[0.08]', 'bg-white/[0.04]', 'text-zinc-400');
            btn.classList.add('is-active', 'border-(--accent)/40', 'bg-(--accent)/15', 'text-(--accent)', 'shadow-sm', 'shadow-(--accent)/10');
            tabIds.forEach((id) => {
                if (tabEls[id]) tabEls[id].classList.toggle('hidden', id !== target);
            });
            if (soundSearch) {
                soundSearch.value = '';
                if (searchContainer) searchContainer.innerHTML = '';
            }
            if (searchSection) searchSection.classList.add('hidden');
            if (soundTabPanels) soundTabPanels.classList.remove('hidden');
        });
    });

    useOriginalButton?.addEventListener('click', clearSound);

    modal.querySelectorAll('[data-story-sound-close]').forEach((button) => {
        button.addEventListener('click', close);
    });
    modal.querySelector('[data-story-sound-clear]')?.addEventListener('click', clearSound);

    initSaveBtns(modal);

    // === INFINITE SCROLL ITUNES (tab "Per te") ===
    const itunesState = { 'for-you': { page: 1, loading: false, hasMore: true } };

    const loadMoreTracks = async (tab) => {
        const state = itunesState[tab];
        if (state.loading || !state.hasMore) return;
        state.loading = true;

        const container = modal.querySelector(`.sound-scroll-container[data-scroll="${tab}"]`);
        if (!container) {
            state.loading = false;
            return;
        }

        const spinner = document.createElement('div');
        spinner.className = 'flex justify-center py-3';
        spinner.innerHTML = '<div class="h-5 w-5 animate-spin rounded-full border-2 border-white/15 border-t-(--accent)"></div>';
        container.appendChild(spinner);

        try {
            const params = new URLSearchParams({ type: 'trending', page: state.page + 1, limit: 20 });
            const response = await fetch(`${modal.dataset.tracksUrl || '/music/tracks'}?${params.toString()}`, {
                headers: { Accept: 'application/json' },
            });
            if (!response.ok) {
                state.hasMore = false;
                return;
            }
            const json = await response.json();
            state.page += 1;
            state.hasMore = Boolean(json.hasMore);
            const fragment = document.createDocumentFragment();
            json.data.forEach((track) => {
                const wrapper = document.createElement('div');
                wrapper.innerHTML = renderItunesTrack(track);
                fragment.appendChild(wrapper.firstElementChild);
            });
            container.appendChild(fragment);
        } catch {
            state.hasMore = false;
        } finally {
            spinner.remove();
            state.loading = false;
        }
    };

    ['for-you'].forEach((tab) => {
        const container = modal.querySelector(`.sound-scroll-container[data-scroll="${tab}"]`);
        if (!container) return;
        container.addEventListener('scroll', () => {
            if (container.scrollTop + container.clientHeight >= container.scrollHeight - 150) {
                loadMoreTracks(tab);
            }
        });
    });

    return { open, close };
};
