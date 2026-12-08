import { Picker } from 'emoji-mart';
import emojiData from '@emoji-mart/data/sets/15/facebook.json';

export const initMessages = () => {
    const root = document.querySelector('[data-chat-root]');
    if (!root) return;

    const msgInput = root.querySelector('[data-chat-input]');
    const chatMessages = root.querySelector('[data-chat-messages]');
    const emojiBtn = root.querySelector('[data-chat-emoji-btn]');
    const emojiPicker = root.querySelector('[data-chat-emoji-panel]');
    const gifBtn = root.querySelector('[data-chat-gif-btn]');
    const gifPicker = root.querySelector('[data-chat-gif-panel]');
    const reelBtn = root.querySelector('[data-chat-reel-btn]');
    const reelPicker = root.querySelector('[data-chat-reel-panel]');
    const gifSearch = root.querySelector('[data-chat-gif-search]');
    const gifSearchBtn = root.querySelector('[data-chat-gif-search-btn]');
    const gifResults = root.querySelector('[data-chat-gif-results]');
    const themeBtn = root.querySelector('[data-chat-theme-btn]');
    const themePanel = root.querySelector('[data-chat-theme-panel]');

    const unreadJump = root.querySelector('[data-chat-unread-jump]');
    const scrollToBottom = () => {
        if (!chatMessages) return;
        chatMessages.scrollTop = chatMessages.scrollHeight;
    };
    const scrollToUnread = () => {
        const target = chatMessages?.querySelector('[data-unread-message]');
        if (target) {
            target.scrollIntoView({ behavior: 'smooth', block: 'center' });
        } else {
            scrollToBottom();
        }
    };
    const scrollToBottomRetry = (attempts = 0) => {
        if (!chatMessages) return;
        scrollToBottom();
        if (chatMessages.scrollHeight <= chatMessages.clientHeight && attempts < 8) {
            requestAnimationFrame(() => scrollToBottomRetry(attempts + 1));
        }
    };
    if (chatMessages) {
        requestAnimationFrame(() => {
            if (unreadJump) scrollToUnread();
            else scrollToBottomRetry();
        });
    }
    unreadJump?.addEventListener('click', () => {
        scrollToUnread();
        unreadJump.classList.add('hidden');
    });

    // ---- Message actions: reply / react / edit / delete ----
    const EMOJI_CDN = 'https://cdn.jsdelivr.net/npm/emoji-datasource-facebook@16.0.0/img/facebook/64';
    const QUICK_REACTIONS = ['❤️', '👍', '😂', '😮', '😢', '🔥', '👏', '🙌'];
    const STICKERS = ['❤️', '😂', '😍', '😎', '👍', '🙏', '🔥', '💀', '🎉', '😭', '😤', '🥰', '😅', '😱', '🫶', '🫡', '🫠', '💪', '👀', '🤝', '✨', '🌹', '⚡', '🍀', '👑', '🚀', '💯', '🙌', '👋', '🤗', '😴', '🥳', '😜', '🤯', '😇', '🙈', '🖤', '😻', '🤩', '🫵', '💥', '🌸', '😈', '🤡', '🎊'];

    const nativeToUnified = {};
    try {
        Object.values(emojiData.emojis || {}).forEach((entry) => {
            (entry.skins || []).forEach((skin) => {
                if (skin.native && skin.unified) nativeToUnified[skin.native] = skin.unified;
            });
        });
    } catch (e) {
        /* il fallback sotto usa il testo emoji */
    }

    const meId = Number(root.dataset.chatMeId) || 0;
    const meUsername = root.dataset.chatMeUsername || '';
    const otherUsername = root.dataset.chatOtherUsername || '';
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const quickTrack = root.querySelector('[data-chat-quick-track]');
    const quickTabs = root.querySelectorAll('[data-chat-quick-tab]');
    const shareTabs = root.querySelectorAll('[data-chat-share-tab]');
    const gamesPanel = root.querySelector('[data-chat-games-panel]');
    const mediaPanel = root.querySelector('[data-chat-media-panel]');
    const gamePreview = root.querySelector('[data-chat-game-preview]');
    const gameIcon = root.querySelector('[data-chat-game-icon]');
    const gameTitle = root.querySelector('[data-chat-game-title]');
    const gameResult = root.querySelector('[data-chat-game-result]');
    const gameStage = root.querySelector('[data-chat-game-stage]');
    let quickMode = 'quick';
    let renderQuickStickers = null;
    let stickerUsage = [];
    try { stickerUsage = JSON.parse(localStorage.getItem('clipzy-sticker-usage') || '[]'); } catch (_) {}

    const rememberSticker = (item) => {
        const url = item.original_url || item.url || item.images?.original?.url || '';
        if (!url) return;
        const preview = item.preview_url || item.images?.fixed_width?.url || url;
        const title = item.title || 'Sticker';
        const current = stickerUsage.find((entry) => entry.url === url);
        if (current) current.count = (current.count || 0) + 1;
        else stickerUsage.push({ title, url, preview, count: 1 });
        stickerUsage = stickerUsage.sort((a, b) => (b.count || 0) - (a.count || 0)).slice(0, 30);
        try { localStorage.setItem('clipzy-sticker-usage', JSON.stringify(stickerUsage)); } catch (_) {}
        renderQuickStickers?.();
    };

    const post = (url, data) => {
        const body = new FormData();
        Object.entries(data || {}).forEach(([k, v]) => body.append(k, v));
        body.append('_token', csrf);
        return fetch(url, { method: 'POST', body, headers: { Accept: 'application/json' } }).then((r) => r.json());
    };

    const appendSentMessage = (data) => {
        if (!data?.html || !chatMessages) return;
        const wasAtBottom = chatMessages.scrollHeight - chatMessages.scrollTop - chatMessages.clientHeight < 120;
        const frag = document.createRange().createContextualFragment(data.html);
        chatMessages.appendChild(frag);
        frag.querySelectorAll('[data-chat-story-card]').forEach(bindStoryCard);
        if (data.id) chatMessages.dataset.lastId = String(data.id);
        chatMessages.dataset.since = new Date().toISOString();
        requestAnimationFrame(() => {
            if (wasAtBottom) chatMessages.scrollTop = chatMessages.scrollHeight;
            const lastMsg = chatMessages.lastElementChild;
            if (lastMsg) lastMsg.scrollIntoView({ behavior: 'smooth', block: 'end' });
        });
    };

    const sendForm = (form) => {
        if (!form) return Promise.resolve();
        const submit = form.querySelector('[type="submit"]');
        if (submit) submit.disabled = true;
        return fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: { Accept: 'application/json' },
        })
            .then((response) => response.ok ? response.json() : Promise.reject(new Error('message send failed')))
            .then((data) => {
                appendSentMessage(data);
                return data;
            })
            .finally(() => { if (submit) submit.disabled = false; });
    };

    const sendPayload = (data) => {
        const body = new FormData();
        Object.entries(data || {}).forEach(([key, value]) => body.append(key, value ?? ''));
        body.append('_token', csrf);
        return fetch(root.dataset.messageUploadUrl || '', {
            method: 'POST', body, headers: { Accept: 'application/json' },
        })
            .then(async (response) => {
                const payload = await response.json().catch(() => ({}));
                if (!response.ok) {
                    const error = new Error(payload.message || 'Impossibile inviare il messaggio.');
                    error.validation = payload.errors || {};
                    throw error;
                }
                return payload;
            })
            .then((data) => { appendSentMessage(data); return data; });
    };

    const replaceRow = (id, html) => {
        const frag = document.createRange().createContextualFragment(html);
        const node = chatMessages.querySelector(`[data-message-id="${id}"]`);
        if (node) node.replaceWith(frag);
        else chatMessages.appendChild(frag);
        frag.querySelectorAll('[data-chat-story-card]').forEach(bindStoryCard);
    };

    const previewOf = (group) => {
        const textP = group.querySelector('.msg-bubble p');
        if (textP) return textP.textContent.trim().slice(0, 60);
        if (group.querySelector('img[alt="Photo"]')) return 'Foto';
        if (group.querySelector('img[alt="GIF"]')) return 'GIF';
        if (group.querySelector('a[href*="/reels/"]')) return 'Reel';
        if (group.querySelector('[data-chat-story-card]')) return 'Storia';
        if (group.querySelector('img.h-24')) return 'Sticker';
        return 'Messaggio';
    };

    const replyInputs = () => document.querySelectorAll('[data-reply-input]');
    const replyStrip = root.querySelector('[data-chat-reply-strip]');
    const replyStripName = root.querySelector('[data-reply-strip-name]');
    const replyStripPreview = root.querySelector('[data-reply-strip-preview]');
    const replyStripAvatar = root.querySelector('[data-reply-strip-avatar]');

    const setReply = (id, name, preview) => {
        replyInputs().forEach((i) => { i.value = String(id); });
        if (replyStrip) {
            if (replyStripName) replyStripName.textContent = name;
            if (replyStripPreview) replyStripPreview.textContent = preview;
            if (replyStripAvatar) {
                const uname = name.startsWith('@') ? name.slice(1) : name;
                replyStripAvatar.textContent = uname.slice(0, 2).toUpperCase();
            }
            replyStrip.classList.remove('hidden');
            replyStrip.classList.add('flex');
        }
    };

    const clearReply = () => {
        replyInputs().forEach((i) => { i.value = ''; });
        if (replyStrip) {
            replyStrip.classList.add('hidden');
            replyStrip.classList.remove('flex');
        }
    };
    root.querySelector('[data-reply-cancel]')?.addEventListener('click', clearReply);

    let reactPopover = null;
    let reactPopoverTarget = null;

    const hideReactPopover = () => {
        if (reactPopover) reactPopover.classList.add('hidden');
        reactPopoverTarget = null;
    };

    const ensureReactPopover = () => {
        if (reactPopover) return reactPopover;
        reactPopover = document.createElement('div');
        reactPopover.className = 'msg-react-popover fixed z-50 hidden items-center gap-1 rounded-full border border-white/10 bg-[#17171a]/95 p-1.5 shadow-xl shadow-black/50 backdrop-blur-xl';
        QUICK_REACTIONS.forEach((emoji) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.dataset.quickReact = emoji;
            btn.className = 'transition-transform hover:scale-125';
            const unified = nativeToUnified[emoji];
            if (unified) btn.innerHTML = `<img src="${EMOJI_CDN}/${unified}.png" alt="" class="h-6 w-6 object-contain">`;
            else btn.textContent = emoji;
            reactPopover.appendChild(btn);
        });
        reactPopover.addEventListener('click', (event) => {
            const b = event.target.closest('[data-quick-react]');
            if (!b) return;
            const emoji = b.dataset.quickReact;
            const group = reactPopoverTarget ? chatMessages.querySelector(`[data-message-id="${reactPopoverTarget}"]`) : null;
            hideReactPopover();
            if (group) doReact(group, emoji);
        });
        document.body.appendChild(reactPopover);
        return reactPopover;
    };

    const toggleReactPopover = (btn, group) => {
        const popover = ensureReactPopover();
        const same = reactPopoverTarget === group.dataset.messageId && !popover.classList.contains('hidden');
        hideReactPopover();
        if (same) return;
        reactPopoverTarget = group.dataset.messageId;
        popover.classList.remove('hidden');
        popover.classList.add('flex');
        const rect = btn.getBoundingClientRect();
        const left = Math.max(8, Math.min(rect.left, window.innerWidth - popover.offsetWidth - 8));
        const top = rect.top - popover.offsetHeight - 10;
        popover.style.left = `${left}px`;
        popover.style.top = `${top < 8 ? rect.bottom + 10 : top}px`;
    };

    const doReact = (group, emoji) => {
        const id = group.dataset.messageId;
        post(root.dataset.messageReactUrl || '', { message_id: id, emoji })
            .then((data) => { if (data.html) replaceRow(id, data.html); })
            .catch(() => {});
    };

    const confirmChatAction = ({ title, message, everyone = false }) => new Promise((resolve) => {
        const modal = document.createElement('div');
        modal.className = 'fixed inset-0 z-[100] flex items-center justify-center bg-black/70 p-4 backdrop-blur-sm';
        modal.innerHTML = `
            <div role="dialog" aria-modal="true" class="w-full max-w-sm rounded-2xl border border-white/10 bg-[#1a1a1d] p-5 shadow-2xl shadow-black/60">
                <div class="mb-4 flex items-start gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-rose-500/15 text-rose-400">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="h-5 w-5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16m-10 4v6m4-6v6M9 7V5.5A1.5 1.5 0 0 1 10.5 4h3A1.5 1.5 0 0 1 15 5.5V7m-9 0 .8 12.1A2 2 0 0 0 8.8 21h6.4a2 2 0 0 0 2-1.9L18 7"/></svg>
                    </span>
                    <div><h2 class="text-sm font-bold text-white">${title}</h2><p class="mt-1 text-xs leading-5 text-zinc-400">${message}</p></div>
                </div>
                <div class="flex flex-wrap justify-end gap-2">
                    <button type="button" data-modal-cancel class="rounded-xl px-3 py-2 text-xs font-semibold text-zinc-400 transition hover:bg-white/10 hover:text-white">Annulla</button>
                    ${everyone ? '<button type="button" data-modal-me class="rounded-xl bg-white/10 px-3 py-2 text-xs font-semibold text-zinc-200 transition hover:bg-white/15">Solo per me</button>' : ''}
                    <button type="button" data-modal-everyone class="rounded-xl bg-rose-500/15 px-3 py-2 text-xs font-bold text-rose-300 transition hover:bg-rose-500/25">${everyone ? 'Elimina per tutti' : 'Elimina'}</button>
                </div>
            </div>`;
        document.body.appendChild(modal);
        const close = (value) => { modal.remove(); resolve(value); };
        modal.querySelector('[data-modal-cancel]')?.addEventListener('click', () => close(null));
        modal.querySelector('[data-modal-me]')?.addEventListener('click', () => close('me'));
        modal.querySelector('[data-modal-everyone]')?.addEventListener('click', () => close(everyone ? 'everyone' : 'me'));
        modal.addEventListener('click', (event) => { if (event.target === modal) close(null); });
        modal.addEventListener('keydown', (event) => { if (event.key === 'Escape') close(null); });
        modal.querySelector('[data-modal-cancel]')?.focus();
    });

    const doEdit = (group) => {
        const p = group.querySelector('.msg-bubble p');
        const id = group.dataset.messageId;
        const original = p?.textContent || group.dataset.messageBody || '';

        const form = document.createElement('form');
        form.className = 'flex flex-col gap-1.5';
        const ta = document.createElement('textarea');
        ta.className = 'custom-scrollbar w-full resize-none rounded-lg border border-white/10 bg-black/20 px-2.5 py-1.5 text-sm text-white focus:outline-none';
        ta.value = original;
        ta.rows = 2;

        const btnRow = document.createElement('div');
        btnRow.className = 'flex justify-end gap-1.5';
        const cancel = document.createElement('button');
        cancel.type = 'button';
        cancel.textContent = 'Annulla';
        cancel.className = 'rounded-lg bg-white/10 px-2.5 py-1 text-[11px] font-semibold text-zinc-300 transition-colors hover:bg-white/20';
        const save = document.createElement('button');
        save.type = 'submit';
        save.textContent = 'Salva';
        save.className = 'rounded-lg px-2.5 py-1 text-[11px] font-bold text-white';
        save.style.background = 'var(--accent-grad)';
        btnRow.append(cancel, save);
        form.append(ta, btnRow);
        if (p) p.replaceWith(form);
        else Array.from(group.children).find((child) => child.className?.includes('max-w-'))?.appendChild(form);
        ta.focus();

        form.addEventListener('submit', (event) => {
            event.preventDefault();
            const body = ta.value.trim();
            if (!body) return;
            save.disabled = true;
            post(root.dataset.messageEditUrl || '', { message_id: id, body })
                .then((data) => { if (data.html) replaceRow(id, data.html); })
                .catch(() => { save.disabled = false; });
        });
        cancel.addEventListener('click', () => {
            if (p) form.replaceWith(p);
            else form.remove();
        });
    };

    const doDelete = async (group) => {
        const id = group.dataset.messageId;
        const mine = Number(group.dataset.senderId) === meId;
        const mode = await confirmChatAction({
            title: mine ? 'Eliminare il messaggio?' : 'Rimuovere il messaggio?',
            message: mine ? 'Puoi eliminarlo per tutti o rimuoverlo solo dalla tua chat.' : 'Il messaggio verrà rimosso solo dalla tua chat.',
            everyone: mine,
        });
        if (!mode) return;
        post(root.dataset.messageDeleteUrl || '', { message_id: id, mode })
            .then((data) => {
                if (data.ok && data.remove) group.remove();
                else if (data.ok && data.html) replaceRow(id, data.html);
            })
            .catch(() => {});
    };

    const doReply = (group) => {
        const id = group.dataset.messageId;
        const mine = Number(group.dataset.senderId) === meId;
        const name = `@${mine ? meUsername : otherUsername}`;
        setReply(id, `Rispondi a ${name}`, previewOf(group));
    };

    if (chatMessages) {
        chatMessages.addEventListener('click', (event) => {
            const actionBtn = event.target.closest('[data-msg-action]');
            if (actionBtn) {
                const group = actionBtn.closest('[data-message-id]');
                const action = actionBtn.dataset.msgAction;
                if (action === 'reply') doReply(group);
                else if (action === 'react') toggleReactPopover(actionBtn, group);
                else if (action === 'edit') doEdit(group);
                else if (action === 'delete') doDelete(group);
                return;
            }
            const badge = event.target.closest('[data-message-react-badge]');
            if (badge) {
                const group = badge.closest('[data-message-id]');
                doReact(group, badge.dataset.emoji);
            }
        });

        document.addEventListener('click', (event) => {
            if (reactPopover && !event.target.closest('.msg-react-popover') && !event.target.closest('[data-msg-action="react"]')) {
                hideReactPopover();
            }
        });
    }

    // Sticker picker: immagini sticker reali da GIPHY, non emoji testuali.
    const stickerBtn = root.querySelector('[data-chat-sticker-btn]');
    const stickerPicker = root.querySelector('[data-chat-sticker-panel]');
    const stickerGrid = root.querySelector('[data-chat-sticker-grid]');
    const stickerSearch = root.querySelector('[data-chat-sticker-search]');
    const stickerSuggestions = root.querySelector('[data-chat-sticker-suggestions]');
    const giphyKey = String(window.GIPHY_KEY || '').trim();
    let fallbackStickers = [];
    try { fallbackStickers = JSON.parse(root.dataset.stickerFallbacks || '[]'); } catch (_) {}
    let renderStickers = null;
    let activeStickerPack = 'all';
    let stickerOffset = 0;
    let stickerLoading = false;
    let stickerHasMore = true;
    let stickerQuery = '';

    const stickersForPack = (items = fallbackStickers) => {
        if (activeStickerPack === 'all' || items.some((item) => item.images)) return items;
        return items.filter((item) => (item.pack || 'reactions') === activeStickerPack);
    };

    const sendSticker = (item) => {
        const url = item.images?.fixed_width?.url || item.images?.original?.url || item.url || '';
        if (!url) return Promise.resolve();
        return sendPayload({
            type: 'sticker',
            sticker: item.title || 'sticker',
            sticker_url: url,
            reply_to_id: root.querySelector('[data-reply-input]')?.value || '',
        }).then(() => {
            rememberSticker(item);
            if (msgInput) { msgInput.value = ''; autosize(msgInput); }
            clearReply();
        });
    };

    const renderStickerSuggestions = () => {
        if (!stickerSuggestions || !msgInput) return;
        const typedQuery = msgInput.value.trim().toLowerCase();
        const lastIncoming = Array.from(chatMessages?.querySelectorAll('[data-message-body]') || [])
            .reverse()
            .find((node) => Number(node.dataset.senderId) !== meId)?.dataset.messageBody || '';
        const query = typedQuery || lastIncoming.trim().toLowerCase();
        if (query.length < 2) {
            stickerSuggestions.classList.add('hidden');
            stickerSuggestions.classList.remove('flex');
            return;
        }
        const terms = query.split(/\s+/).filter(Boolean);
        const matches = fallbackStickers.filter((item) => {
            const haystack = `${item.title || ''} ${item.keywords || ''}`.toLowerCase();
            return terms.every((term) => haystack.includes(term));
        });
        if (!matches.length) {
            stickerSuggestions.classList.add('hidden');
            stickerSuggestions.classList.remove('flex');
            return;
        }
        stickerSuggestions.innerHTML = `<span class="shrink-0 px-1 text-[9px] font-semibold text-zinc-600">${typedQuery ? 'Suggeriti' : 'In risposta'}</span>` + matches.map((item) => `
            <button type="button" data-sticker-suggestion="${item.title}" title="${item.title}"
                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-white/10 bg-white/5 p-1 transition hover:scale-105 hover:border-(--accent)/50">
                <img src="${item.url}" alt="${item.title}" class="h-9 w-9 object-contain">
            </button>`).join('');
        stickerSuggestions.classList.remove('hidden');
        stickerSuggestions.classList.add('flex');
        stickerSuggestions.querySelectorAll('[data-sticker-suggestion]').forEach((button) => {
            button.addEventListener('click', () => {
                const item = matches.find((entry) => entry.title === button.dataset.stickerSuggestion);
                if (item) sendSticker(item).catch(() => {});
                stickerSuggestions.classList.add('hidden');
                stickerSuggestions.classList.remove('flex');
            });
        });
    };

    const stickerAssetUrl = (item) => {
        const original = item.images?.original;
        const fixed = item.images?.fixed_width;
        // Use a compact GIF for the picker preview: it stays animated and loads
        // quickly. item.url is only the GIPHY landing page.
        return fixed?.url || original?.url || fixed?.webp || original?.webp || item.url || '';
    };
    const stickerOriginalUrl = (item) => item.images?.original?.url || stickerAssetUrl(item);

    renderQuickStickers = () => {
        if (!quickTrack) return;
        const quickFallbacks = fallbackStickers.slice(0, 6).map((item) => ({
            ...item,
            preview_url: item.url,
            original_url: item.url,
        }));
        const items = quickMode === 'used'
            ? (stickerUsage.length ? stickerUsage.slice(0, 6) : quickFallbacks)
            : quickFallbacks;
        quickTrack.innerHTML = items.map((item, index) => {
            const preview = item.preview_url || stickerAssetUrl(item);
            const original = item.original_url || stickerOriginalUrl(item) || preview;
            return `<button type="button" data-quick-sticker-index="${index}" class="group relative flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-white/5 bg-white/[0.04] p-1 transition hover:scale-105 hover:border-(--accent)/50 hover:bg-white/10" title="${item.title || 'Sticker'}"><img src="${preview}" alt="Sticker rapido" class="h-9 w-9 object-contain"><span class="pointer-events-none absolute inset-x-1 bottom-0.5 hidden truncate rounded bg-black/60 px-0.5 text-[7px] text-white/80 group-hover:block">${item.title || ''}</span></button>`;
        }).join('');
        quickTrack.querySelectorAll('[data-quick-sticker-index]').forEach((button, index) => {
            button.addEventListener('click', (event) => {
                if (quickTrack.dataset.dragged === '1') return;
                event.preventDefault();
                event.stopPropagation();
                const item = items[index];
                if (!item) return;
                button.classList.add('quick-sticker-sending');
                const url = item.images?.fixed_width?.url || item.images?.original?.url || item.original_url || item.url || item.preview_url || '';
                sendSticker({ ...item, url })
                    .catch(() => {})
                    .finally(() => {
                        button.classList.remove('quick-sticker-sending');
                        quickTrack.dataset.dragged = '0';
                    });
            });
        });
    };
    renderQuickStickers();

    const finishGame = (result) => {
        if (!gameStage || !result) return;
        const output = gameStage.querySelector('[data-game-result]');
        if (output) { output.textContent = result; output.style.color = '#a5f3fc'; }
        gameStage.querySelector('[data-game-send]')?.remove();
        gameStage.insertAdjacentHTML('beforeend', '<button type="button" data-game-send class="mt-3 w-full rounded-lg bg-(--accent) px-3 py-2 text-[10px] font-bold text-white transition hover:brightness-110">Invia risultato in chat</button>');
        gameStage.classList.add('chat-game-result-active');
        gameStage.querySelector('[data-game-send]')?.addEventListener('click', (event) => {
            event.preventDefault();
            event.stopPropagation();
            const value = gameStage.querySelector('[data-game-result]')?.textContent;
            if (!value || !msgInput) return;
            msgInput.value = value;
            root.querySelector('#message-form')?.requestSubmit();
            gamesPanel?.classList.add('hidden');
        }, { once: true });
    };

    const renderGame = (game) => {
        if (!gameStage) return;
        gameStage.classList.remove('hidden', 'chat-game-result-active');
        gameStage.innerHTML = '';

        const stage = {
            dice: `<div class="game-stage-card">
                <div class="game-dice-container" data-game-visual>
                    <div class="game-dice" data-dice-face>⚄</div>
                </div>
                <p class="game-stage-hint">Lancia il dado</p>
                <button type="button" data-game-action="roll" class="game-stage-action">Lancia</button>
                <p data-game-result class="game-stage-result">Nessun risultato</p>
            </div>`,
            coin: `<div class="game-stage-card">
                <div class="game-coin-container" data-game-visual>
                    <div class="game-coin" data-coin-face>T</div>
                </div>
                <p class="game-stage-hint">Testa o croce?</p>
                <button type="button" data-game-action="flip" class="game-stage-action">Lancia la moneta</button>
                <p data-game-result class="game-stage-result">Nessun risultato</p>
            </div>`,
            wheel: `<div class="game-stage-card">
                <div class="game-wheel-wrapper">
                    <div class="game-wheel-pointer">▼</div>
                    <div class="game-stage-wheel" data-game-visual>
                        <span>AMORE</span><span>LUCK</span><span>WOW</span><span>VIBE</span>
                        <span>BOOM</span><span>YES</span><span>ZEN</span><span>COOL</span>
                    </div>
                </div>
                <button type="button" data-game-action="spin" class="game-stage-action">Fai girare</button>
                <p data-game-result class="game-stage-result">Scegli una casella</p>
            </div>`,
            rps: `<div class="game-stage-card">
                <p class="game-stage-hint">Scegli la tua mossa</p>
                <div class="game-choice-row">
                    <button type="button" data-choice="Pietra" class="game-choice game-choice-rps">✊</button>
                    <button type="button" data-choice="Carta" class="game-choice game-choice-rps">✋</button>
                    <button type="button" data-choice="Forbici" class="game-choice game-choice-rps">✌</button>
                </div>
                <div class="game-vs-display" data-game-vs></div>
                <p data-game-result class="game-stage-result">Pronto?</p>
            </div>`,
            luck: `<div class="game-stage-card">
                <p class="game-stage-hint">Scegli una carta</p>
                <div class="game-choice-row game-cards-row">
                    <button type="button" data-luck-index="0" class="game-card-flip" data-card-front="?" data-card-back="✨">?</button>
                    <button type="button" data-luck-index="1" class="game-card-flip" data-card-front="?" data-card-back="🎯">?</button>
                    <button type="button" data-luck-index="2" class="game-card-flip" data-card-front="?" data-card-back="💎">?</button>
                </div>
                <p data-game-result class="game-stage-result">Una carta ti aspetta</p>
            </div>`,
            color: `<div class="game-stage-card">
                <p class="game-stage-hint">Scegli una vibrazione</p>
                <div class="game-choice-row">
                    <button type="button" data-color="Cyan" data-color-hex="#22d3ee" class="game-color bg-cyan-400"></button>
                    <button type="button" data-color="Pink" data-color-hex="#f472b6" class="game-color bg-pink-400"></button>
                    <button type="button" data-color="Purple" data-color-hex="#a78bfa" class="game-color bg-violet-400"></button>
                    <button type="button" data-color="Gold" data-color-hex="#fbbf24" class="game-color bg-amber-300"></button>
                    <button type="button" data-color="Lime" data-color-hex="#a3e635" class="game-color bg-lime-400"></button>
                </div>
                <p data-game-result class="game-stage-result">Il colore parla di te</p>
            </div>`,
            truth: `<div class="game-stage-card">
                <p class="game-stage-question" data-truth-question>Il tuo primo istinto è spesso quello giusto.</p>
                <div class="game-choice-row">
                    <button type="button" data-truth="Vero" class="game-choice-text game-truth-true">Vero ✓</button>
                    <button type="button" data-truth="Falso" class="game-choice-text game-truth-false">Falso ✗</button>
                </div>
                <p data-game-result class="game-stage-result">Vero o falso?</p>
            </div>`,
            slot: `<div class="game-stage-card">
                <div class="game-slot-wrapper">
                    <div class="game-slot" data-game-visual>
                        <div class="game-slot-reel" data-slot-reel="0"><span>✦</span><span>♥</span><span>★</span><span>●</span><span>♛</span></div>
                        <div class="game-slot-reel" data-slot-reel="1"><span>✦</span><span>♥</span><span>★</span><span>●</span><span>♛</span></div>
                        <div class="game-slot-reel" data-slot-reel="2"><span>✦</span><span>♥</span><span>★</span><span>●</span><span>♛</span></div>
                    </div>
                </div>
                <button type="button" data-game-action="slot" class="game-stage-action">Gira i rulli</button>
                <p data-game-result class="game-stage-result">Tre simboli uguali?</p>
            </div>`,
            quiz: `<div class="game-stage-card">
                <p class="game-stage-question" data-quiz-question>Cosa scegli per una serata perfetta?</p>
                <div class="game-quiz" data-quiz-options>
                    <button type="button" data-quiz="Film e divano">Film e divano</button>
                    <button type="button" data-quiz="Una festa">Una festa</button>
                    <button type="button" data-quiz="Un viaggio improvvisato">Un viaggio improvvisato</button>
                </div>
                <p data-game-result class="game-stage-result">Scegli una risposta</p>
            </div>`,
        }[game] || '';
        gameStage.innerHTML = stage;

        // === DICE ===
        const diceFaces = ['⚀', '⚁', '⚂', '⚃', '⚄', '⚅'];
        gameStage.querySelector('[data-game-action="roll"]')?.addEventListener('click', () => {
            const dice = gameStage.querySelector('[data-dice-face]');
            if (!dice) return;
            let rolls = 0;
            const maxRolls = 12;
            const interval = setInterval(() => {
                dice.textContent = diceFaces[Math.floor(Math.random() * 6)];
                dice.parentElement?.classList.add('game-dice-rolling');
                rolls++;
                if (rolls >= maxRolls) {
                    clearInterval(interval);
                    const value = Math.floor(Math.random() * 6) + 1;
                    dice.textContent = diceFaces[value - 1];
                    dice.parentElement?.classList.remove('game-dice-rolling');
                    dice.parentElement?.classList.add('game-dice-landed');
                    setTimeout(() => dice.parentElement?.classList.remove('game-dice-landed'), 400);
                    const phrases = ['Incredibile!', 'Wow!', 'Che fortuna!', 'Niente male!', 'Interessante...', 'Riprova!'];
                    finishGame(`🎲 È uscito il ${value}! ${phrases[value - 1]}`);
                }
            }, 70);
        });

        // === COIN ===
        gameStage.querySelector('[data-game-action="flip"]')?.addEventListener('click', () => {
            const coin = gameStage.querySelector('[data-coin-face]');
            if (!coin) return;
            coin.parentElement?.classList.add('game-coin-flipping');
            let flips = 0;
            const maxFlips = 14;
            const interval = setInterval(() => {
                coin.textContent = Math.random() > 0.5 ? 'T' : 'C';
                flips++;
                if (flips >= maxFlips) {
                    clearInterval(interval);
                    const value = Math.random() > 0.5 ? 'Testa' : 'Croce';
                    coin.textContent = value === 'Testa' ? 'T' : 'C';
                    coin.parentElement?.classList.remove('game-coin-flipping');
                    coin.parentElement?.classList.add('game-coin-landed');
                    const emojis = { 'Testa': '👑', 'Croce': '🍀' };
                    finishGame(`🪙 È uscito: ${value}! ${emojis[value]}`);
                    setTimeout(() => coin.parentElement?.classList.remove('game-coin-landed'), 400);
                }
            }, 80);
        });

        // === WHEEL ===
        gameStage.querySelector('[data-game-action="spin"]')?.addEventListener('click', () => {
            const wheel = gameStage.querySelector('[data-game-visual]');
            if (!wheel) return;
            const sectors = ['AMORE', 'LUCK', 'WOW', 'VIBE', 'BOOM', 'YES', 'ZEN', 'COOL'];
            const emojis = { 'AMORE': '❤️', 'LUCK': '🍀', 'WOW': '😮', 'VIBE': '✨', 'BOOM': '💥', 'YES': '🎉', 'ZEN': '🧘', 'COOL': '😎' };
            const randomDeg = 1440 + Math.floor(Math.random() * 360);
            wheel.style.transition = 'transform 3s cubic-bezier(0.17, 0.67, 0.12, 0.99)';
            wheel.style.transform = `rotate(${randomDeg}deg)`;
            setTimeout(() => {
                const finalIndex = Math.floor(Math.random() * sectors.length);
                finishGame(`🎡 La ruota dice: ${sectors[finalIndex]} ${emojis[sectors[finalIndex]]}`);
                wheel.style.transition = 'none';
                wheel.style.transform = 'rotate(0deg)';
            }, 3100);
        });

        // === RPS ===
        gameStage.querySelectorAll('[data-choice]').forEach((button) => button.addEventListener('click', () => {
            const choices = ['Pietra', 'Carta', 'Forbici'];
            const emojis = { 'Pietra': '✊', 'Carta': '✋', 'Forbici': '✌️' };
            const computer = choices[Math.floor(Math.random() * choices.length)];
            const player = button.dataset.choice;
            const win = (player === 'Pietra' && computer === 'Forbici') || (player === 'Carta' && computer === 'Pietra') || (player === 'Forbici' && computer === 'Carta');
            const isDraw = player === computer;
            const result = isDraw ? 'Pareggio' : win ? 'Hai vinto! 🏆' : 'Ha vinto Clipzy! 😎';
            const vsDisplay = gameStage.querySelector('[data-game-vs]');
            if (vsDisplay) {
                vsDisplay.innerHTML = `<span class="game-vs-player">${emojis[player]} Tu</span><span class="game-vs-text">VS</span><span class="game-vs-computer">${emojis[computer]} Bot</span>`;
                vsDisplay.classList.add('game-vs-active');
            }
            finishGame(`✊ ${player} contro ${computer}: ${result}`);
        }));

        // === LUCK (card flip) ===
        const luckMessages = [
            'Una sorpresa è vicina ✨',
            'Oggi è il tuo giorno 🌟',
            'Segui il tuo istinto 💫',
            'Qualcosa di bello ti aspetta 🌈',
            'Il destino sorride su di te 🍀',
            'Un incontro speciale ti aspetta 💕',
        ];
        gameStage.querySelectorAll('[data-luck-index]').forEach((button) => button.addEventListener('click', () => {
            const cards = gameStage.querySelectorAll('.game-card-flip');
            cards.forEach((c, i) => {
                setTimeout(() => {
                    c.classList.add('game-card-flipped');
                    c.textContent = c.dataset.cardBack;
                }, i * 200);
            });
            const idx = parseInt(button.dataset.luckIndex, 10);
            setTimeout(() => finishGame(`🔮 La tua carta dice: ${luckMessages[idx * 2] || luckMessages[0]}`), 600);
        }));

        // === COLOR ===
        const colorMessages = {
            'Cyan': 'La serenità è la tua forza 🌊',
            'Pink': 'La gentilezza è il tuo superpotere 💗',
            'Purple': 'La creatività ti guida 🎨',
            'Gold': 'Brilli più del sole ☀️',
            'Lime': 'La tua energia è contagiosa ⚡',
        };
        gameStage.querySelectorAll('[data-color]').forEach((button) => button.addEventListener('click', () => {
            const hex = button.dataset.colorHex;
            const name = button.dataset.color;
            const visual = gameStage.querySelector('[data-game-result]');
            if (visual) visual.style.color = hex || '#a5f3fc';
            finishGame(`🎨 Il tuo colore è ${name}! ${colorMessages[name] || ''}`);
        }));

        // === TRUTH ===
        const truthQuestions = [
            { q: 'Il tuo primo istinto è spesso quello giusto.', a: 'Vero' },
            { q: 'Sai cucinare qualcosa di davvero buono.', a: 'Vero' },
            { q: 'A volte pensi troppo alle cose passate.', a: 'Vero' },
            { q: 'Hai un talento nascosto che pochi conoscono.', a: 'Vero' },
            { q: 'Ogni giorno impari qualcosa di nuovo.', a: 'Vero' },
            { q: 'La tua playlist descrive perfettamente chi sei.', a: 'Vero' },
        ];
        const tq = truthQuestions[Math.floor(Math.random() * truthQuestions.length)];
        const qEl = gameStage.querySelector('[data-truth-question]');
        if (qEl) qEl.textContent = tq.q;
        gameStage.querySelectorAll('[data-truth]').forEach((button) => button.addEventListener('click', () => {
            const answer = button.dataset.truth;
            const responses = {
                'Vero': ['Concordiamo! ✅', 'Hai ragione! 🎯', 'Esatto! 💯', 'Giusto! 👏'],
                'Falso': ['Interessante... 🤔', 'Ogni eccezione ha la sua regola! 😄', 'Ci hai pensato su! 🧐', 'Valido punto! 💡'],
            };
            const resp = responses[answer]?.[Math.floor(Math.random() * 4)] || '';
            finishGame(`${answer}: ${resp}`);
        }));

        // === SLOT ===
        const slotSymbols = ['✦', '♥', '★', '●', '♛'];
        const slotEmojis = { '✦': '✨', '♥': '❤️', '★': '⭐', '●': '🔵', '♛': '👑' };
        gameStage.querySelector('[data-game-action="slot"]')?.addEventListener('click', () => {
            const reels = [0, 1, 2].map(i => gameStage.querySelector(`[data-slot-reel="${i}"]`));
            const results = Array.from({ length: 3 }, () => slotSymbols[Math.floor(Math.random() * slotSymbols.length)]);
            reels.forEach((reel, i) => {
                if (!reel) return;
                const targetIndex = slotSymbols.indexOf(results[i]);
                const offset = -(targetIndex * 50);
                reel.style.transition = `transform ${1.2 + i * 0.3}s cubic-bezier(0.25, 0.46, 0.45, 0.94)`;
                reel.style.transform = `translateY(${offset}px)`;
            });
            setTimeout(() => {
                const allSame = results[0] === results[1] && results[1] === results[2];
                const twoMatch = results[0] === results[1] || results[1] === results[2] || results[0] === results[2];
                let msg;
                if (allSame) msg = `🎰 JACKPOT! ${results.map(r => slotEmojis[r] || r).join(' ')}`;
                else if (twoMatch) msg = `🎰 Quasi! ${results.map(r => slotEmojis[r] || r).join(' ')}`;
                else msg = `🎰 ${results.map(r => slotEmojis[r] || r).join(' ')}`;
                finishGame(msg);
                reels.forEach(reel => { if (reel) { reel.style.transition = 'none'; reel.style.transform = 'translateY(0)'; } });
            }, 2000);
        });

        // === QUIZ ===
        const quizzes = [
            { q: 'Cosa scegli per una serata perfetta?', o: ['Film e divano', 'Una festa', 'Un viaggio improvvisato'] },
            { q: 'Quale animale sei oggi?', o: ['Gatto 🐱', 'Lupo 🐺', 'Fenice 🔥'] },
            { q: 'Che bevanda ordini?', o: ['Caffè ☕', 'Tè verde 🍵', 'Succhi di frutta 🧃'] },
            { q: 'Dove vresti ora?', o: ['Spiaggia 🏖️', 'Montagna 🏔️', 'Città notturna 🌃'] },
            { q: 'Qual è il tuo superpotere?', o: ['Invisibilità 👻', 'Teletrasporto 🌀', 'Leggere le menti 🧠'] },
            { q: 'Che soundtrack è la tua vita?', o: ['Pop colorato 🎵', 'Rock energico 🎸', 'Lo-fi chill 🎧'] },
        ];
        const quiz = quizzes[Math.floor(Math.random() * quizzes.length)];
        const qQuestion = gameStage.querySelector('[data-quiz-question]');
        const qOptions = gameStage.querySelector('[data-quiz-options]');
        if (qQuestion) qQuestion.textContent = quiz.q;
        if (qOptions) {
            qOptions.innerHTML = quiz.o.map(o => `<button type="button" data-quiz="${o}">${o}</button>`).join('');
            qOptions.querySelectorAll('[data-quiz]').forEach(btn => btn.addEventListener('click', () => {
                finishGame(`🧠 Hai scelto: ${btn.dataset.quiz}`);
            }));
        }

        gameStage.addEventListener('click', (event) => {
            if (!event.target.closest('[data-game-send]')) return;
            const result = gameStage.querySelector('[data-game-result]')?.textContent;
            if (!result || !msgInput) return;
            msgInput.value = result;
            root.querySelector('#message-form')?.requestSubmit();
            gamesPanel?.classList.add('hidden');
        }, { once: true });
    };

    let quickDragStart = 0;
    let quickScrollStart = 0;
    let quickIsDragging = false;
    quickTrack?.addEventListener('wheel', (event) => {
        if (Math.abs(event.deltaY) > Math.abs(event.deltaX)) {
            event.preventDefault();
            quickTrack.scrollLeft += event.deltaY;
        }
    }, { passive: false });
    quickTrack?.addEventListener('pointerdown', (event) => {
        if (event.target.closest('[data-quick-sticker-index]')) return;
        quickDragStart = event.clientX;
        quickScrollStart = quickTrack.scrollLeft;
        quickTrack.dataset.dragged = '0';
        quickIsDragging = false;
    });
    quickTrack?.addEventListener('pointermove', (event) => {
        if (event.buttons === 0 && !quickIsDragging) return;
        const distance = event.clientX - quickDragStart;
        if (Math.abs(distance) > 5) {
            quickTrack.dataset.dragged = '1';
            quickIsDragging = true;
        }
        if (quickIsDragging) quickTrack.scrollLeft = quickScrollStart - distance;
    });
    quickTrack?.addEventListener('pointerup', () => {
        quickIsDragging = false;
        quickTrack.classList.remove('cursor-grabbing');
    });
    quickTabs.forEach((tab) => tab.addEventListener('click', () => {
        quickMode = tab.dataset.chatQuickTab || 'quick';
        quickTabs.forEach((item) => {
            const active = item === tab;
            item.classList.toggle('bg-white/10', active);
            item.classList.toggle('text-white', active);
            item.classList.toggle('text-zinc-500', !active);
        });
        renderQuickStickers?.();
    }));
    shareTabs.forEach((tab) => tab.addEventListener('click', (event) => {
        event.stopPropagation();
        const mode = tab.dataset.chatShareTab || 'stickers';
        shareTabs.forEach((item) => item.classList.toggle('is-active', item === tab));
        gamesPanel?.classList.toggle('hidden', mode !== 'games');
        gamesPanel?.classList.toggle('flex', mode === 'games');
        mediaPanel?.classList.toggle('hidden', mode !== 'media');
        if (mode === 'stickers' || mode === 'used') {
            quickMode = mode === 'used' ? 'used' : 'quick';
            renderQuickStickers?.();
            if (mode === 'stickers') {
                stickerPicker?.classList.remove('hidden');
                emojiPicker?.classList.add('hidden');
                gifPicker?.classList.add('hidden');
                reelPicker?.classList.add('hidden');
                themePanel?.classList.add('hidden');
            }
            else stickerPicker?.classList.add('hidden');
        } else if (mode === 'republished' || mode === 'videos') {
            reelPicker?.classList.remove('hidden');
            stickerPicker?.classList.add('hidden');
            emojiPicker?.classList.add('hidden');
            gifPicker?.classList.add('hidden');
            themePanel?.classList.add('hidden');
        } else if (mode === 'media') {
            stickerPicker?.classList.add('hidden');
            gifPicker?.classList.add('hidden');
            reelPicker?.classList.add('hidden');
        } else if (mode === 'games') {
            stickerPicker?.classList.add('hidden');
            gifPicker?.classList.add('hidden');
            reelPicker?.classList.add('hidden');
        }
    }));
    root.querySelector('[data-chat-open-media-upload]')?.addEventListener('click', () => {
        root.querySelector('[data-chat-media-upload]')?.click();
    });
    root.querySelectorAll('[data-chat-media-item]').forEach((item) => item.addEventListener('click', () => {
        if (item.dataset.mediaUrl) window.open(item.dataset.mediaUrl, '_blank', 'noopener');
    }));
    root.querySelectorAll('[data-chat-game]').forEach((button) => button.addEventListener('pointerdown', () => {
        const previews = {
            dice: ['🎲', 'Dado 3D', 'Lancialo e scopri il numero'],
            coin: ['🪙', 'Moneta d\'oro', 'Testa o croce?'],
            quiz: ['🧠', 'Quiz rapido', 'Scegli la tua risposta'],
            wheel: ['🎡', 'Ruota della fortuna', 'Lascia che il destino scelga'],
            rps: ['✊', 'Sfida Rapporto', 'Pietra, carta o forbici'],
            luck: ['🃏', 'Carte mistiche', 'Scopri il tuo messaggio'],
            color: ['🎨', 'Colore dell\'anima', 'Scegli la tua vibrazione'],
            truth: ['✅', 'Vero o Falso', 'Rispondi senza pensarci'],
            slot: ['🎰', 'Slot Machine', 'Tre simboli, una sorpresa'],
        };
        const preview = previews[button.dataset.chatGame];
        if (!preview) return;
        if (gameIcon) gameIcon.textContent = preview[0];
        if (gameTitle) gameTitle.textContent = preview[1];
        if (gameResult) gameResult.textContent = preview[2];
        gamePreview?.classList.add('chat-game-preview-active');
    }));
    let selectedGame = null;
    const gamePlayButton = root.querySelector('[data-chat-game-play]');
    root.querySelectorAll('[data-chat-game]').forEach((button) => button.addEventListener('click', () => {
        selectedGame = button.dataset.chatGame;
        renderGame(selectedGame);
        if (gamePlayButton) gamePlayButton.disabled = false;
        return;
        const messages = {
            dice: `Ho lanciato il dado: ${Math.floor(Math.random() * 6) + 1}`,
            coin: Math.random() > 0.5 ? 'Ho lanciato la moneta: testa' : 'Ho lanciato la moneta: croce',
            wheel: ['Lavoro', 'Amore', 'Fortuna', 'Avventura'][Math.floor(Math.random() * 4)] + ' è il tema della ruota',
            rps: ['Pietra', 'Carta', 'Forbici'][Math.floor(Math.random() * 3)] + ' è la mia scelta',
            luck: ['Oggi brillano le tue idee', 'Una sorpresa è vicina', 'Segui il tuo istinto'][Math.floor(Math.random() * 3)],
            color: ['Cyan', 'Pink', 'Purple', 'Gold'][Math.floor(Math.random() * 4)] + ' è il tuo colore del giorno',
            truth: Math.random() > 0.5 ? 'Vero: oggi hai una bella energia' : 'Falso: riprova tra poco',
            slot: ['✦', '♥', '★'][Math.floor(Math.random() * 3)] + '  ' + ['✦', '♥', '★'][Math.floor(Math.random() * 3)] + '  ' + ['✦', '♥', '★'][Math.floor(Math.random() * 3)],
            quiz: 'Quiz veloce: scegli un numero da 1 a 3 😄',
        };
        if (!msgInput || !messages[button.dataset.chatGame]) return;
        msgInput.value = messages[button.dataset.chatGame];
        root.querySelector('#message-form')?.requestSubmit();
        gamesPanel?.classList.add('hidden');
        shareTabs.forEach((item) => item.classList.toggle('is-active', item.dataset.chatShareTab === 'used'));
    }));
    gamePlayButton?.addEventListener('click', () => {
        if (gameStage?.querySelector('[data-game-send]')) {
            gameStage.querySelector('[data-game-send]').click();
        }
        return;
        if (!selectedGame || !msgInput) return;
        const messages = {
            dice: `Ho lanciato il dado: ${Math.floor(Math.random() * 6) + 1}`,
            coin: Math.random() > 0.5 ? 'Ho lanciato la moneta: testa' : 'Ho lanciato la moneta: croce',
            wheel: ['Lavoro', 'Amore', 'Fortuna', 'Avventura'][Math.floor(Math.random() * 4)] + ' è il tema della ruota',
            rps: ['Pietra', 'Carta', 'Forbici'][Math.floor(Math.random() * 3)] + ' è la mia scelta',
            luck: ['Oggi brillano le tue idee', 'Una sorpresa è vicina', 'Segui il tuo istinto'][Math.floor(Math.random() * 3)],
            color: ['Cyan', 'Pink', 'Purple', 'Gold'][Math.floor(Math.random() * 4)] + ' è il tuo colore del giorno',
            truth: Math.random() > 0.5 ? 'Vero: oggi hai una bella energia' : 'Falso: riprova tra poco',
            slot: ['✦', '♥', '★'][Math.floor(Math.random() * 3)] + '  ' + ['✦', '♥', '★'][Math.floor(Math.random() * 3)] + '  ' + ['✦', '♥', '★'][Math.floor(Math.random() * 3)],
            quiz: 'Quiz veloce: scegli un numero da 1 a 3 😄',
        };
        const result = messages[selectedGame];
        if (!result) return;
        if (gameResult) gameResult.textContent = result;
        gamePreview?.classList.add('chat-game-result-active');
        msgInput.value = result;
        root.querySelector('#message-form')?.requestSubmit();
        gamePlayButton.disabled = true;
        gamesPanel?.classList.add('hidden');
    });

    const stickerPackQueries = {
        cute: 'cute adorable animated sticker',
        kawaii: 'kawaii chibi animated sticker',
        animals: 'cute animals animated sticker',
        love: 'love hearts romantic animated sticker',
        tiktok: 'tiktok reaction aesthetic animated sticker',
    };

    if (stickerGrid && !stickerGrid.dataset.bound) {
        stickerGrid.dataset.bound = '1';
        renderStickers = (items, append = false) => {
            if (!append) stickerGrid.innerHTML = '';
            const safeItems = stickersForPack(items?.length ? items : fallbackStickers);
            safeItems.forEach((item, index) => {
                const url = stickerAssetUrl(item);
                if (!url) return;

                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'group relative flex aspect-square items-center justify-center rounded-lg p-1 transition-transform hover:scale-105 hover:bg-white/10';
                btn.innerHTML = `<img src="${url}" alt="Sticker animato" loading="lazy" class="h-14 w-14 object-contain"><span class="pointer-events-none absolute bottom-1 right-1 hidden rounded bg-black/60 px-1 text-[8px] text-white/70 group-hover:block">GIF</span>`;
                const imageNode = btn.querySelector('img');
                imageNode?.addEventListener('error', () => {
                    const localFallback = fallbackStickers[index % fallbackStickers.length]?.url;
                    if (localFallback && imageNode.src !== localFallback) {
                        imageNode.src = localFallback;
                    } else {
                        btn.remove();
                    }
                }, { once: true });
                btn.addEventListener('click', () => {
                    sendSticker({ ...item, url: stickerAssetUrl(item) || item.url || '' }).catch(() => {});
                    stickerPicker?.classList.add('hidden');
                });
                stickerGrid.appendChild(btn);
            });
        };

        const loadGiphyStickers = (reset = false) => {
            if (!giphyKey || stickerLoading || (!stickerHasMore && !reset)) return;
            stickerLoading = true;
            if (reset) {
                stickerOffset = 0;
                stickerHasMore = true;
                renderStickers?.([], false);
            }
            const endpoint = stickerQuery
                ? `stickers/search?q=${encodeURIComponent(stickerQuery)}`
                : 'stickers/trending?';
            fetch(`https://api.giphy.com/v1/${endpoint}&api_key=${encodeURIComponent(giphyKey)}&limit=24&offset=${stickerOffset}&rating=g`)
                .then((response) => response.ok ? response.json() : Promise.reject(new Error('sticker request failed')))
                .then((payload) => {
                    const items = payload.data || [];
                    stickerHasMore = items.length === 24;
                    stickerOffset += items.length;
                    renderStickers?.(items, stickerOffset > items.length);
                })
                .catch(() => {})
                .finally(() => { stickerLoading = false; });
        };

        // Render local assets first so the picker never shows broken images while GIPHY loads.
        renderStickers(fallbackStickers);
        loadGiphyStickers();
        stickerGrid.addEventListener('scroll', () => {
            if (stickerGrid.scrollTop + stickerGrid.clientHeight >= stickerGrid.scrollHeight - 120) {
                loadGiphyStickers();
            }
        }, { passive: true });

        stickerGrid._loadGiphyStickers = loadGiphyStickers;
    }
    let stickerSearchTimer = null;
    stickerSearch?.addEventListener('input', () => {
        window.clearTimeout(stickerSearchTimer);
        stickerSearchTimer = window.setTimeout(() => {
        const query = stickerSearch.value.trim().toLowerCase();
        stickerQuery = query;
        if (!query) {
            renderStickers?.(fallbackStickers);
            stickerGrid?._loadGiphyStickers?.(true);
            return;
        }
        const terms = query.split(/\s+/).filter(Boolean);
        const matches = fallbackStickers.filter((item) => {
            const haystack = `${item.title || ''} ${item.keywords || ''}`.toLowerCase();
            return terms.every((term) => haystack.includes(term));
        });
        if (matches.length) {
            renderStickers?.(matches);
        }
        stickerGrid?._loadGiphyStickers?.(true);
        }, 260);
    });
    root.querySelectorAll('[data-sticker-pack]').forEach((button) => {
        button.addEventListener('click', () => {
            activeStickerPack = button.dataset.stickerPack || 'all';
            root.querySelectorAll('[data-sticker-pack]').forEach((tab) => {
                const active = tab === button;
                tab.classList.toggle('bg-white/15', active);
                tab.classList.toggle('text-white', active);
                tab.classList.toggle('text-zinc-500', !active);
            });
            stickerQuery = stickerPackQueries[activeStickerPack] || '';
            renderStickers?.(fallbackStickers);
            stickerGrid?._loadGiphyStickers?.(true);
        });
    });
    stickerBtn?.addEventListener('click', (e) => {
        e.stopPropagation();
        togglePanel(stickerPicker, [emojiPicker, gifPicker, reelPicker, themePanel]);
    });

    root.querySelector('#message-form')?.addEventListener('submit', (event) => {
        event.preventDefault();
        if (!msgInput?.value.trim()) return;
        sendForm(event.currentTarget).then(() => {
            msgInput.value = '';
            autosize(msgInput);
            clearReply();
        }).catch(() => {});
    });
    msgInput?.addEventListener('keydown', (event) => {
        if (event.key !== 'Enter' || event.shiftKey || event.isComposing) return;
        event.preventDefault();
        if (msgInput.value.trim()) root.querySelector('#message-form')?.requestSubmit();
    });
    document.addEventListener('click', (event) => {
        if (stickerPicker && !event.target.closest('[data-chat-sticker-panel]') && !event.target.closest('[data-chat-sticker-btn]')) {
            stickerPicker.classList.add('hidden');
        }
    });

    // Header menu: clear chat for me / for everyone
    const menuBtn = root.querySelector('[data-chat-menu-btn]');
    const chatMenu = root.querySelector('[data-chat-menu]');
    menuBtn?.addEventListener('click', (e) => {
        e.stopPropagation();
        chatMenu?.classList.toggle('hidden');
    });
    document.addEventListener('click', (event) => {
        if (chatMenu && !event.target.closest('[data-chat-menu]') && !event.target.closest('[data-chat-menu-btn]')) {
            chatMenu.classList.add('hidden');
        }
    });
    root.querySelectorAll('[data-chat-clear]').forEach((btn) => {
        btn.addEventListener('click', async () => {
            const mode = btn.dataset.chatClear;
            const selectedMode = await confirmChatAction({
                title: mode === 'everyone' ? 'Cancellare la chat per tutti?' : 'Cancellare la chat?',
                message: mode === 'everyone' ? 'Questa azione rimuove tutti i messaggi per entrambi e non può essere annullata.' : 'La chat verrà rimossa solo dalla tua visualizzazione.',
                everyone: mode === 'everyone',
            });
            if (selectedMode !== mode) return;
            chatMenu?.classList.add('hidden');
            post(root.dataset.messageClearUrl || '', { mode })
                .then(() => window.location.reload())
                .catch(() => {});
        });
    });


    const autosize = (el) => {
        if (!el) return;
        el.style.height = 'auto';
        el.style.height = Math.min(el.scrollHeight, 120) + 'px';
    };
    msgInput?.addEventListener('input', () => {
        autosize(msgInput);
        renderStickerSuggestions();
    });

    // Facebook-style emoji picker (same as story creator)
    if (emojiPicker && !emojiPicker.dataset.pickerBound) {
        emojiPicker.dataset.pickerBound = '1';
        const picker = new Picker({
            data: emojiData,
            set: 'facebook',
            theme: 'dark',
            perLine: 9,
            maxFrequentRows: 2,
            emojiButtonSize: 32,
            emojiSize: 22,
            previewPosition: 'none',
            navPosition: 'top',
            onEmojiSelect: (emoji) => {
                if (!msgInput) return;
                msgInput.value += emoji.native || '';
                autosize(msgInput);
                msgInput.focus();
            },
        });
        picker.style.height = '100%';
        picker.style.width = '100%';
        emojiPicker.appendChild(picker);
    }

    const togglePanel = (target, others) => {
        if (!target) return;
        const willOpen = target.classList.contains('hidden');
        [target, ...others].forEach((panel) => panel?.classList.add('hidden'));
        if (willOpen) target.classList.remove('hidden');
    };

    emojiBtn?.addEventListener('click', (e) => {
        e.stopPropagation();
        togglePanel(emojiPicker, [gifPicker, reelPicker, themePanel]);
    });
    reelBtn?.addEventListener('click', (e) => {
        e.stopPropagation();
        togglePanel(reelPicker, [emojiPicker, gifPicker, themePanel]);
    });
    themeBtn?.addEventListener('click', (e) => {
        e.stopPropagation();
        togglePanel(themePanel, [emojiPicker, gifPicker, reelPicker]);
    });

    // Theme picker: live preview + save button (shared with the other user via server)
    const currentBg = themePanel?.dataset.currentBg || 'default';
    const currentSkin = themePanel?.dataset.currentSkin || 'default';
    let pendingBg = currentBg;
    let pendingSkin = currentSkin;

    const previewBox = themePanel?.querySelector('[data-theme-preview]');
    const previewBgName = themePanel?.querySelector('[data-preview-bg-name]');
    const previewSkinName = themePanel?.querySelector('[data-preview-skin-name]');
    const previewOwn = themePanel?.querySelector('[data-preview-bubble="own"]');
    const previewOther = themePanel?.querySelector('[data-preview-bubble="other"]');

    const bgName = (id) => document.querySelector(`[data-theme-bg="${id}"]`)?.title || id;
    const skinName = (id) => document.querySelector(`[data-theme-skin="${id}"]`)?.title || id;

    const setBubbleSkin = (bubble, side) => {
        if (!bubble) return;
        Array.from(bubble.classList)
            .filter((c) => c.startsWith(`msg-${side}-`))
            .forEach((c) => bubble.classList.remove(c));
        if (pendingSkin !== 'default') bubble.classList.add(`msg-${side}-${pendingSkin}`);
    };

    const markPending = () => {
        root.querySelectorAll('[data-theme-bg]').forEach((btn) => {
            btn.classList.toggle('theme-pending', btn.dataset.themeBg === pendingBg);
        });
        root.querySelectorAll('[data-theme-skin]').forEach((btn) => {
            btn.classList.toggle('theme-pending', btn.dataset.themeSkin === pendingSkin);
        });
    };

    const renderThemePreview = () => {
        if (previewBox) {
            const swatch = document.querySelector(`[data-theme-bg="${pendingBg}"]`);
            previewBox.style.background = swatch ? swatch.style.background : '';
        }
        if (previewBgName) previewBgName.textContent = bgName(pendingBg);
        if (previewSkinName) previewSkinName.textContent = skinName(pendingSkin);
        setBubbleSkin(previewOwn, 'own');
        setBubbleSkin(previewOther, 'other');
        markPending();
    };

    root.querySelectorAll('[data-theme-bg]').forEach((btn) => {
        btn.addEventListener('click', () => {
            pendingBg = btn.dataset.themeBg;
            renderThemePreview();
        });
    });
    root.querySelectorAll('[data-theme-skin]').forEach((btn) => {
        btn.addEventListener('click', () => {
            pendingSkin = btn.dataset.themeSkin;
            renderThemePreview();
        });
    });

    const saveTheme = (bg, skin) => {
        const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
        const body = new FormData();
        body.append('background_skin', bg);
        body.append('message_skin', skin);
        body.append('_token', csrf || '');
        fetch(root.dataset.themeUrl || '', {
            method: 'POST',
            body,
            headers: { Accept: 'application/json' },
        }).catch(() => {}).finally(() => {
            window.location.reload();
        });
    };

    themePanel?.querySelector('[data-theme-save]')?.addEventListener('click', () => {
        saveTheme(pendingBg, pendingSkin);
    });

    themePanel?.querySelector('[data-theme-cancel]')?.addEventListener('click', () => {
        pendingBg = currentBg;
        pendingSkin = currentSkin;
        renderThemePreview();
    });

    renderThemePreview();

    // Open a shared story from its chat card (no-op when expired: button is disabled server-side)
    const bindStoryCard = (card) => {
        card.addEventListener('click', () => {
            const creatorId = Number(card.dataset.storyCreatorId);
            const storyId = Number(card.dataset.storyId) || 0;
            const reelId = Number(card.dataset.reelId) || 0;
            const videoStory = card.dataset.storyVideo === '1';
            const viewer = window.storiesViewer;
            if (!creatorId || !viewer) return;

            if (storyId && typeof viewer.openStoryById === 'function') {
                viewer.openStoryById(storyId, { creatorId });
            } else if (reelId && typeof viewer.openVideoStoryById === 'function') {
                viewer.openVideoStoryById(reelId, { creatorId });
            } else if (typeof viewer.openByCreatorId === 'function') {
                viewer.openByCreatorId(creatorId, { videoStory });
            }
        });
    };

    root.querySelectorAll('[data-chat-story-card]').forEach(bindStoryCard);

    // Giphy search
    const searchGifs = (query = '') => {
        const apiKey = String(window.GIPHY_KEY || '').trim();
        if (!apiKey) {
            if (gifResults) gifResults.innerHTML = '<p class="col-span-3 py-6 text-center text-xs text-zinc-500">Configura una chiave GIPHY per cercare GIF.</p>';
            return;
        }
        const endpoint = query
            ? `gifs/search?q=${encodeURIComponent(query)}`
            : 'gifs/trending?';
        fetch(`https://api.giphy.com/v1/${endpoint}&api_key=${apiKey}&limit=12&rating=g`)
            .then((r) => r.json())
            .then((data) => {
                if (!gifResults) return;
                gifResults.innerHTML = '';
                (data.data || []).forEach((gif) => {
                    const url = gif.images.fixed_height_downsampled?.url || gif.images.fixed_height?.url;
                    if (!url) return;
                    const wrapper = document.createElement('button');
                    wrapper.type = 'button';
                    wrapper.className = 'group relative overflow-hidden rounded-xl border border-white/10 hover:border-(--accent)/50 transition-colors';
                    wrapper.innerHTML = `<img src="${url}" alt="GIF" class="h-20 w-full object-cover">`;
                    wrapper.addEventListener('click', () => {
                        sendPayload({ type: 'gif', gif_url: url, body: msgInput?.value || '', reply_to_id: root.querySelector('[data-reply-input]')?.value || '' });
                    });
                    gifResults.appendChild(wrapper);
                });
                if (!(data.data || []).length) {
                    gifResults.innerHTML = '<p class="col-span-3 py-6 text-center text-xs text-zinc-500">Nessun risultato.</p>';
                }
            })
            .catch(() => {
                if (gifResults) gifResults.innerHTML = '<p class="col-span-3 py-6 text-center text-xs text-zinc-500">Errore di caricamento.</p>';
            });
    };

    gifBtn?.addEventListener('click', (e) => {
        e.stopPropagation();
        togglePanel(gifPicker, [emojiPicker, stickerPicker, reelPicker, themePanel]);
        if (gifResults && !gifResults.dataset.loaded) {
            gifResults.dataset.loaded = '1';
            searchGifs();
        }
    });
    gifSearchBtn?.addEventListener('click', () => searchGifs(gifSearch?.value || ''));
    gifSearch?.addEventListener('keydown', (event) => {
        if (event.key === 'Enter') {
            event.preventDefault();
            searchGifs(gifSearch.value);
        }
    });

    // Reel selection
    root.querySelectorAll('[data-chat-reel-item]').forEach((item) => {
        item.addEventListener('click', () => {
            const idInput = document.querySelector('#reel-id-hidden');
            const bodyInput = document.querySelector('#reel-body-hidden');
            const form = document.querySelector('#reel-form');
            if (idInput) idInput.value = item.dataset.reelId;
            if (bodyInput) bodyInput.value = msgInput?.value || '';
            sendForm(form);
        });
    });

    // Image upload
    const mediaUpload = root.querySelector('[data-chat-media-upload]');
    mediaUpload?.addEventListener('change', function () {
        if (!this.files || !this.files[0]) return;
        const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
        const formData = new FormData();
        formData.append('type', 'image');
        formData.append('media', this.files[0]);
        formData.append('body', msgInput?.value || '');
        formData.append('_token', csrf || '');

        fetch(root.dataset.messageUploadUrl || '', {
            method: 'POST', body: formData, headers: { Accept: 'application/json' },
        }).then((response) => response.ok ? response.json() : Promise.reject(new Error('upload failed')))
            .then((data) => {
                appendSentMessage(data);
                if (msgInput) { msgInput.value = ''; autosize(msgInput); }
                this.value = '';
            }).catch(() => {});
    });

    // Close panels on outside click
    document.addEventListener('click', (event) => {
        if (emojiPicker && !event.target.closest('[data-chat-emoji-panel]') && !event.target.closest('[data-chat-emoji-btn]')) {
            emojiPicker.classList.add('hidden');
        }
        if (gifPicker && !event.target.closest('[data-chat-gif-panel]') && !event.target.closest('[data-chat-gif-btn]')) {
            gifPicker.classList.add('hidden');
        }
        if (reelPicker && !event.target.closest('[data-chat-reel-panel]') && !event.target.closest('[data-chat-reel-btn]')) {
            reelPicker.classList.add('hidden');
        }
        if (themePanel && !event.target.closest('[data-chat-theme-panel]') && !event.target.closest('[data-chat-theme-btn]')) {
            themePanel.classList.add('hidden');
        }
    });

    // Presence (online/offline) polling
    const presenceDot = root.querySelector('[data-presence-dot]');
    const presenceLabel = root.querySelector('[data-presence-label]');
    const pollPresence = () => {
        if (!root.dataset.presenceUrl) return;
        fetch(root.dataset.presenceUrl, { headers: { Accept: 'application/json' } })
            .then((r) => r.json())
            .then((data) => {
                if (presenceDot) {
                    presenceDot.classList.toggle('bg-emerald-400', !!data.online);
                    presenceDot.classList.toggle('bg-zinc-600', !data.online);
                }
                if (presenceLabel) {
                    presenceLabel.textContent = data.label || '';
                    presenceLabel.classList.toggle('text-emerald-400', !!data.online);
                    presenceLabel.classList.toggle('text-zinc-400', !data.online);
                }
            })
            .catch(() => {});
    };
    pollPresence();
    setInterval(pollPresence, 15000);

    // Message polling + read receipts
    const nearBottom = () => {
        const sc = chatMessages;
        if (!sc) return true;
        return sc.scrollHeight - sc.scrollTop - sc.clientHeight < 120;
    };

    const applyReadReceipts = (readUntilIso) => {
        if (!readUntilIso || !chatMessages) return;
        const until = Date.parse(readUntilIso);
        if (Number.isNaN(until)) return;
        chatMessages.querySelectorAll('[data-msg-time]').forEach((el) => {
            const t = Date.parse(el.dataset.msgTime);
            if (!Number.isNaN(t) && t <= until) el.classList.add('msg-read');
        });
    };

    const pollMessages = () => {
        if (!root.dataset.pollUrl || !chatMessages) return;
        const lastId = chatMessages.dataset.lastId || '0';
        const since = chatMessages.dataset.since || new Date().toISOString();
        const stick = nearBottom();
        fetch(`${root.dataset.pollUrl}?last_id=${lastId}&since=${encodeURIComponent(since)}`, { headers: { Accept: 'application/json' } })
            .then((r) => r.json())
            .then((data) => {
                if (data.html) {
                    const frag = document.createRange().createContextualFragment(data.html);
                    chatMessages.appendChild(frag);
                    frag.querySelectorAll('[data-chat-story-card]').forEach(bindStoryCard);
                }
                if (data.last_id) chatMessages.dataset.lastId = String(data.last_id);
                applyReadReceipts(data.read_until);

                (data.mutations || []).forEach((mutation) => {
                    if (mutation.html) replaceRow(mutation.id, mutation.html);
                });

                if (data.cleared_everyone_at) {
                    const cleared = Date.parse(data.cleared_everyone_at);
                    if (!Number.isNaN(cleared)) {
                        chatMessages.querySelectorAll('[data-message-id]').forEach((node) => {
                            const t = Date.parse(node.dataset.msgTimeIso);
                            if (Number.isNaN(t) || t < cleared) node.remove();
                        });
                        let maxId = 0;
                        chatMessages.querySelectorAll('[data-message-id]').forEach((node) => {
                            const n = Number(node.dataset.messageId) || 0;
                            if (n > maxId) maxId = n;
                        });
                        chatMessages.dataset.lastId = String(maxId);
                    }
                }

                chatMessages.dataset.since = new Date().toISOString();
                if ((data.html || (data.mutations || []).length) && stick) chatMessages.scrollTop = chatMessages.scrollHeight;
            })
            .catch(() => {});
    };
    pollMessages();
    setInterval(pollMessages, 4000);
};
