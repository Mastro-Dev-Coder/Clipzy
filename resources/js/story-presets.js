export const STORY_FILTERS = {
    none: { label: 'Originale', css: '' },
    vivid: { label: 'Vivido', css: 'saturate(1.7) contrast(1.08) brightness(1.02)' },
    warm: { label: 'Caldo', css: 'sepia(0.4) saturate(1.5) contrast(1.04) hue-rotate(-6deg)' },
    cool: { label: 'Freddo', css: 'saturate(1.3) hue-rotate(16deg) brightness(1.06) contrast(1.03)' },
    golden: { label: 'Oro', css: 'sepia(0.5) saturate(1.8) brightness(1.1) hue-rotate(-8deg) contrast(1.05)' },
    fade: { label: 'Sbiadito', css: 'contrast(0.82) brightness(1.18) saturate(0.75)' },
    noir: { label: 'Noir', css: 'grayscale(1) contrast(1.4) brightness(0.92)' },
    grayscale: { label: 'B/N', css: 'grayscale(1) contrast(1.1) brightness(1.02)' },
    dreamy: { label: 'Sognante', css: 'saturate(1.25) blur(0.6px) brightness(1.12) contrast(0.92)' },
    punch: { label: 'Pop', css: 'saturate(2.1) contrast(1.25) brightness(1.02)' },
    vintage: { label: 'Vintage', css: 'sepia(0.55) contrast(0.92) brightness(1.05) saturate(0.85) hue-rotate(-14deg)' },
    drammatico: { label: 'Drammatico', css: 'contrast(1.35) saturate(1.05) brightness(0.88) hue-rotate(-8deg)' },
};

export const STORY_EFFECTS = {
    none: { label: 'Nessuno' },
    sparkle: { label: 'Brillio' },
    hearts: { label: 'Cuori' },
    bokeh: { label: 'Bokeh' },
    glow: { label: 'Bagliore' },
    rain: { label: 'Pioggia' },
    confetti: { label: 'Corse' },
    fireflies: { label: 'Lucciole' },
};

export const STORY_BACKGROUNDS = [
    { label: 'Notte', css: 'linear-gradient(160deg, #0f172a, #312e81)' },
    { label: 'Aurora', css: 'linear-gradient(160deg, #0ea5e9, #a855f7)' },
    { label: 'Fiamma', css: 'linear-gradient(160deg, #f59e0b, #ef4444)' },
    { label: 'Rosa', css: 'linear-gradient(160deg, #ec4899, #8b5cf6)' },
    { label: 'Menta', css: 'linear-gradient(160deg, #10b981, #0ea5e9)' },
    { label: 'Nero', css: '#09090b' },
    { label: 'Avorio', css: 'linear-gradient(160deg, #fef3c7, #fde68a)' },
    { label: 'Pesca', css: 'linear-gradient(160deg, #fb923c, #f472b6)' },
    { label: 'Tramonto', css: 'linear-gradient(160deg, #7c3aed, #db2777)' },
    { label: 'Oceano', css: 'linear-gradient(160deg, #0891b2, #312e81)' },
];

export const STORY_TEXT_COLORS = [
    { label: 'Bianco', value: '#ffffff' },
    { label: 'Nero', value: '#09090b' },
    { label: 'Rosso', value: '#fe2c55' },
    { label: 'Ciano', value: '#25f4ee' },
    { label: 'Ambra', value: '#fbbf24' },
    { label: 'Viola', value: '#a855f7' },
    { label: 'Verde', value: '#22c55e' },
    { label: 'Arancio', value: '#fb923c' },
    { label: 'Blu', value: '#3b82f6' },
    { label: 'Rosa', value: '#f472b6' },
];

export const STORY_TEXT_EFFECTS = {
    none: { label: 'Semplice' },
    shadow: { label: 'Ombra' },
    outline: { label: 'Contorno' },
    glow: { label: 'Glow' },
    neon: { label: 'Neon' },
    gradient: { label: 'Gradiente' },
    highlight: { label: 'Evidenziatore' },
    bubble: { label: 'Bolla' },
};

export const STORY_FONTS = {
    default: { label: 'Classico', family: "'Instrument Sans', system-ui, sans-serif" },
    bold: { label: 'Audace', family: "'Bangers', Impact, sans-serif" },
    script: { label: 'Scritto', family: "'Pacifico', 'Brush Script MT', cursive" },
    marker: { label: 'Pennarello', family: "'Permanent Marker', 'Comic Sans MS', cursive" },
    retro: { label: 'Retrò', family: "'Lobster', 'Segoe Script', cursive" },
    serif: { label: 'Elegante', family: "'Playfair Display', Georgia, serif" },
    condensed: { label: 'Compatto', family: "'Oswald', 'Arial Narrow', sans-serif" },
    hand: { label: 'Manuale', family: "'Caveat', 'Segoe Print', cursive" },
    wide: { label: 'Largo', family: "'Righteous', 'Arial Black', sans-serif" },
};

const rnd = (index, seed) => {
    const x = Math.sin(index * 12.9898 + seed * 78.233) * 43758.5453;
    return x - Math.floor(x);
};

const effectHtml = (effect) => {
    const base = 'pointer-events-none absolute inset-0 overflow-hidden';

    switch (effect) {
        case 'sparkle':
            return `<div class="${base}" data-story-effect-layer>
                ${Array.from({ length: 18 }, (_, i) => {
                    const left = (6 + rnd(i, 1) * 88).toFixed(1);
                    const top = (6 + rnd(i, 2) * 84).toFixed(1);
                    const size = (10 + rnd(i, 3) * 12).toFixed(1);
                    const dur = (1.8 + rnd(i, 4) * 2.2).toFixed(2);
                    const delay = (rnd(i, 5) * 2).toFixed(2);
                    return `<span class="story-fx story-fx-sparkle" style="left:${left}%;top:${top}%;font-size:${size}px;animation-duration:${dur}s;animation-delay:${delay}s;">✦</span>`;
                }).join('')}
            </div>`;
        case 'hearts':
            return `<div class="${base}" data-story-effect-layer>
                ${Array.from({ length: 12 }, (_, i) => {
                    const left = (4 + rnd(i, 6) * 92).toFixed(1);
                    const top = (30 + rnd(i, 7) * 55).toFixed(1);
                    const size = (14 + rnd(i, 8) * 16).toFixed(1);
                    const dur = (2.6 + rnd(i, 9) * 2.4).toFixed(2);
                    const delay = (rnd(i, 10) * 2).toFixed(2);
                    return `<span class="story-fx story-fx-heart" style="left:${left}%;top:${top}%;font-size:${size}px;animation-duration:${dur}s;animation-delay:${delay}s;">♥</span>`;
                }).join('')}
            </div>`;
        case 'bokeh':
            return `<div class="${base}" data-story-effect-layer>
                ${Array.from({ length: 12 }, (_, i) => {
                    const left = (4 + rnd(i, 11) * 90).toFixed(1);
                    const top = (10 + rnd(i, 12) * 70).toFixed(1);
                    const size = (20 + rnd(i, 13) * 40).toFixed(1);
                    const dur = (4 + rnd(i, 14) * 3).toFixed(2);
                    const delay = (rnd(i, 15) * 3).toFixed(2);
                    return `<span class="story-fx story-fx-bokeh" style="left:${left}%;top:${top}%;width:${size}px;height:${size}px;animation-duration:${dur}s;animation-delay:${delay}s;"></span>`;
                }).join('')}
            </div>`;
        case 'glow':
            return `<div class="${base}" data-story-effect-layer>
                <span class="story-fx story-fx-glow" style="animation-duration:2.8s;"></span>
                ${[0, 1, 2].map((i) => {
                    const left = (12 + rnd(i, 16) * 60).toFixed(1);
                    const top = (15 + rnd(i, 17) * 60).toFixed(1);
                    const dur = (4.5 + rnd(i, 18) * 2.5).toFixed(2);
                    return `<span class="story-fx story-fx-glow-blob" style="left:${left}%;top:${top}%;animation-duration:${dur}s;"></span>`;
                }).join('')}
            </div>`;
        case 'rain':
            return `<div class="${base}" data-story-effect-layer>
                ${Array.from({ length: 26 }, (_, i) => {
                    const left = (rnd(i, 19) * 100).toFixed(1);
                    const height = (26 + rnd(i, 20) * 40).toFixed(1);
                    const dur = (0.7 + rnd(i, 21) * 0.9).toFixed(2);
                    const delay = (rnd(i, 22) * 1.2).toFixed(2);
                    return `<span class="story-fx story-fx-rain" style="left:${left}%;height:${height}px;animation-duration:${dur}s;animation-delay:${delay}s;"></span>`;
                }).join('')}
            </div>`;
        case 'confetti':
            return `<div class="${base}" data-story-effect-layer>
                ${Array.from({ length: 24 }, (_, i) => {
                    const left = (rnd(i, 23) * 100).toFixed(1);
                    const size = (6 + rnd(i, 24) * 6).toFixed(1);
                    const dur = (2.2 + rnd(i, 25) * 2.4).toFixed(2);
                    const delay = (rnd(i, 26) * 2.4).toFixed(2);
                    const colors = ['#25f4ee', '#fe2c55', '#fbbf24', '#a855f7', '#22c55e', '#f472b6', '#ffffff'];
                    const color = colors[Math.floor(rnd(i, 27) * colors.length)];
                    return `<span class="story-fx story-fx-confetti" style="left:${left}%;width:${size}px;height:${(Number(size) * 0.6).toFixed(1)}px;background:${color};animation-duration:${dur}s;animation-delay:${delay}s;"></span>`;
                }).join('')}
            </div>`;
        case 'fireflies':
            return `<div class="${base}" data-story-effect-layer>
                ${Array.from({ length: 16 }, (_, i) => {
                    const left = (4 + rnd(i, 28) * 92).toFixed(1);
                    const top = (5 + rnd(i, 29) * 80).toFixed(1);
                    const size = (4 + rnd(i, 30) * 5).toFixed(1);
                    const dur = (3 + rnd(i, 31) * 4).toFixed(2);
                    const delay = (rnd(i, 32) * 3).toFixed(2);
                    return `<span class="story-fx story-fx-firefly" style="left:${left}%;top:${top}%;width:${size}px;height:${size}px;animation-duration:${dur}s;animation-delay:${delay}s;"></span>`;
                }).join('')}
            </div>`;
        default:
            return '';
    }
};

export const effectLayerHtml = (effect) => effectHtml(effect || 'none');

const sanitizeOverlayUrl = (value) => {
    const url = String(value ?? '').trim();
    return /^https?:\/\/[^\s"'<>\\]+$/i.test(url) ? url : '';
};

const overlayIdHash = (id) => {
    const value = String(id ?? '');
    let hash = 0;
    for (let index = 0; index < value.length; index += 1) {
        hash = (hash * 31 + value.charCodeAt(index)) >>> 0;
    }
    return hash;
};

const cardWidthCss = (item) => {
    const width = Number(item.width);
    return width ? ` width:${Math.max(90, Math.min(300, width))}px;` : '';
};

const resizeHandleHtml = () => '<span class="story-resize-handle" data-story-resize contenteditable="false"></span>';

const widgetVotePct = (counts, total, index) => {
    if (!Array.isArray(counts) || !total) return 0;
    return Math.round((Number(counts[index]) || 0) / total * 100);
};

const sliderFillPercent = (item, value) => {
    const min = Number(item.min) || 0;
    const max = Number(item.max) || 100;
    if (max <= min) return 0;
    return Math.max(0, Math.min(100, ((Number(value) || min) - min) / (max - min) * 100));
};

const sliderBounds = (item) => {
    const min = Math.min(Number(item.min) || 0, Number(item.max) || 100);
    const max = Math.max(Number(item.min) || 0, Number(item.max) || 100);
    const value = Math.max(min, Math.min(max, Number(item.value) ?? ((min + max) / 2)));
    return { min, max, value };
};

const chosenOption = (ctx) => {
    const option = ctx?.interaction?.value?.option;
    return Number.isInteger(option) ? option : -1;
};

const textOverlayHtml = (item, id) => {
    const color = item.color || '#ffffff';
    const size = Math.max(10, Math.min(72, Number(item.size) || 28));
    const x = Math.max(0, Math.min(100, Number(item.x) || 50));
    const y = Math.max(0, Math.min(100, Number(item.y) || 50));
    const effect = STORY_TEXT_EFFECTS[item.text_effect] ? item.text_effect : 'none';
    const font = STORY_FONTS[item.font] ? item.font : 'default';
    const family = STORY_FONTS[font].family;
    return `<span class="story-overlay-text story-text-fx-${escapeOverlay(effect)} story-font-${escapeOverlay(font)}${item.active ? ' is-active' : ''}"
        style="--story-color:${color}; left:${x}%; top:${y}%; font-size:${size}px; font-family:${family};"
        data-story-overlay-item data-overlay-id="${id}" data-overlay-type="text">${escapeOverlay(item.text)}${item.active ? resizeHandleHtml() : ''}</span>`;
};

const mediaOverlayHtml = (item, style, id) => {
    const url = sanitizeOverlayUrl(item.url);
    if (!url) return '';
    const width = Math.max(40, Math.min(280, Number(item.width) || 150));
    return `<div class="story-overlay-media-wrap${item.active ? ' is-active' : ''}" style="${style}width:${width}px;"
            data-story-overlay-item data-overlay-id="${id}" data-overlay-type="${escapeOverlay(item.type)}">
        <img class="story-overlay-media" src="${url}" alt="" draggable="false">
        ${item.active ? resizeHandleHtml() : ''}
    </div>`;
};

const emojiOverlayUrl = (unified) => {
    const value = String(unified ?? '').trim();
    return /^[0-9a-f]+(-[0-9a-f]+)*$/i.test(value)
        ? `https://cdn.jsdelivr.net/npm/emoji-datasource-facebook@16.0.0/img/facebook/64/${value}.png`
        : '';
};

const emojiOverlayHtml = (item, id) => {
    const x = Math.max(0, Math.min(100, Number(item.x) || 50));
    const y = Math.max(0, Math.min(100, Number(item.y) || 50));
    const url = emojiOverlayUrl(item.unified);
    if (!url) {
        const size = Math.max(12, Math.min(96, Number(item.size) || 56));
        return `<span class="story-overlay-emoji story-overlay-emoji-text${item.active ? ' is-active' : ''}"
            style="left:${x}%; top:${y}%; font-size:${size}px;"
            data-story-overlay-item data-overlay-id="${id}" data-overlay-type="emoji">${escapeOverlay(item.text)}${item.active ? resizeHandleHtml() : ''}</span>`;
    }
    const width = Math.max(24, Math.min(160, Number(item.width) || Number(item.size) || 64));
    return `<span class="story-overlay-emoji${item.active ? ' is-active' : ''}" style="left:${x}%; top:${y}%; width:${width}px;"
            data-story-overlay-item data-overlay-id="${id}" data-overlay-type="emoji">
        <img class="story-overlay-emoji-img" src="${url}" alt="${escapeOverlay(item.text)}" draggable="false">
        ${item.active ? resizeHandleHtml() : ''}
    </span>`;
};

const pollOverlayHtml = (item, style, id, ctx) => {
    const question = escapeOverlay(item.question || 'La tua domanda?');
    const options = Array.isArray(item.options) && item.options.length ? item.options : ['Sì', 'No'];
    const interactive = Boolean(ctx?.interactive);
    const voted = Boolean(ctx?.interaction);
    const counts = ctx?.result?.counts || [];
    const total = ctx?.result?.total || 0;
    const chosen = chosenOption(ctx);
    const split = 42 + (overlayIdHash(id) % 17);
    const pct = (index) => (voted ? widgetVotePct(counts, total, index) : split);
    const body = interactive
        ? voted
            ? `<div class="story-poll-options">
                ${options.map((option, index) => `
                    <div class="story-poll-option${index === chosen ? ' is-chosen' : ''}">
                        <div class="story-poll-option-top">
                            <span class="story-poll-label">${escapeOverlay(option)}</span>
                            <span class="story-poll-pct">${pct(index)}%</span>
                        </div>
                        <div class="story-poll-track"><span class="story-poll-fill" style="width:${pct(index)}%;"></span></div>
                    </div>`).join('')}
            </div>`
            : `<div class="story-poll-options story-poll-options-vote">
                ${options.map((option, index) => `
                    <button type="button" class="story-poll-option story-vote-btn"
                        data-story-vote data-widget-item="${id}" data-option="${index}">
                        <span class="story-poll-label">${escapeOverlay(option)}</span>
                    </button>`).join('')}
            </div>`
        : `<div class="story-poll-options">
            ${options.map((option, index) => `
                <div class="story-poll-option">
                    <div class="story-poll-option-top">
                        <span data-poll-option="${index}" class="story-poll-label">${escapeOverlay(option)}</span>
                        <span class="story-poll-pct">${pct(index)}%</span>
                    </div>
                    <div class="story-poll-track"><span class="story-poll-fill" style="width:${pct(index)}%;"></span></div>
                </div>`).join('')}
        </div>`;
    return `<div class="story-overlay-card story-overlay-poll${item.active ? ' is-active' : ''}" style="${style}${cardWidthCss(item)}"
            data-story-overlay-item data-overlay-id="${id}" data-overlay-type="poll">
        <p data-poll-question class="story-poll-question">${question}</p>
        ${body}
        ${item.active ? resizeHandleHtml() : ''}
    </div>`;
};

const quizOverlayHtml = (item, style, id, ctx) => {
    const question = escapeOverlay(item.question || 'Quanto mi conosci?');
    const options = Array.isArray(item.options) && item.options.length ? item.options : ['Verissimo', 'Falso'];
    const correct = Math.max(0, Math.min(options.length - 1, Number(item.correct) || 0));
    const interactive = Boolean(ctx?.interactive);
    const voted = Boolean(ctx?.interaction);
    const counts = ctx?.result?.counts || [];
    const total = ctx?.result?.total || 0;
    const chosen = chosenOption(ctx);
    const split = 55 + (overlayIdHash(id) % 21);
    const pct = (index) => (voted ? widgetVotePct(counts, total, index) : split);
    const body = interactive
        ? voted
            ? `<div class="story-poll-options">
                ${options.map((option, index) => `
                    <div class="story-poll-option${index === correct ? ' is-correct' : ''}${index === chosen && index !== correct ? ' is-wrong' : ''}${index === chosen ? ' is-chosen' : ''}">
                        <div class="story-poll-option-top">
                            <span class="story-quiz-label">
                                <span class="story-poll-label">${escapeOverlay(option)}</span>
                                ${index === correct ? '<span class="story-quiz-check">✓</span>' : index === chosen ? '<span class="story-quiz-check story-quiz-check-wrong">✕</span>' : ''}
                            </span>
                            <span class="story-poll-pct">${pct(index)}%</span>
                        </div>
                        <div class="story-poll-track"><span class="story-poll-fill" style="width:${pct(index)}%;"></span></div>
                    </div>`).join('')}
            </div>`
            : `<div class="story-poll-options story-poll-options-vote">
                ${options.map((option, index) => `
                    <button type="button" class="story-poll-option story-vote-btn"
                        data-story-vote data-widget-item="${id}" data-option="${index}">
                        <span class="story-poll-label">${escapeOverlay(option)}</span>
                    </button>`).join('')}
            </div>`
        : `<div class="story-poll-options">
            ${options.map((option, index) => `
                <div class="story-poll-option">
                    <div class="story-poll-option-top">
                        <span class="story-quiz-label">
                            <span data-quiz-option="${index}" class="story-poll-label">${escapeOverlay(option)}</span>
                            ${index === correct ? '<span class="story-quiz-check">✓</span>' : ''}
                        </span>
                        <span class="story-poll-pct">${pct(index)}%</span>
                    </div>
                    <div class="story-poll-track"><span class="story-poll-fill" style="width:${pct(index)}%;"></span></div>
                </div>`).join('')}
        </div>`;
    return `<div class="story-overlay-card story-overlay-quiz${item.active ? ' is-active' : ''}" style="${style}${cardWidthCss(item)}"
            data-story-overlay-item data-overlay-id="${id}" data-overlay-type="quiz">
        <p data-quiz-question class="story-poll-question">${question}</p>
        ${body}
        ${item.active ? resizeHandleHtml() : ''}
    </div>`;
};

const sliderOverlayHtml = (item, style, id, ctx) => {
    const emoji = escapeOverlay(item.emoji || '😍');
    const label = escapeOverlay(item.label || 'Quanto ti piace?');
    const minEmoji = escapeOverlay(item.min_emoji || '😢');
    const maxEmoji = escapeOverlay(item.max_emoji || '😍');
    const { min, max, value } = sliderBounds(item);
    const interactive = Boolean(ctx?.interactive);
    const voted = Boolean(ctx?.interaction);
    const avg = ctx?.result?.avg;
    const body = interactive
        ? voted
            ? `<div class="story-slider-result">
                <div class="story-slider-track"><span class="story-slider-fill" style="width:${sliderFillPercent(item, value)}%;"></span></div>
                <div class="story-slider-value-line">
                    <span class="story-slider-emoji">${emoji}</span>
                    <span class="story-slider-chosen">Hai scelto <b>${escapeOverlay(value)}</b>${Number.isInteger(avg) ? ` · media ${escapeOverlay(avg)}` : ''}</span>
                </div>
            </div>`
            : `<div class="story-slider-widget" data-story-slider-widget>
                <input type="range" class="story-slider-input" data-story-slider-input data-widget-item="${id}"
                    min="${min}" max="${max}" value="${value}" step="1" aria-label="${label}">
                <div class="story-slider-value-line">
                    <span class="story-slider-emoji">${emoji}</span>
                    <span class="story-slider-value" data-slider-value-out>${value}</span>
                </div>
            </div>`
        : `<div class="story-slider-track"><span class="story-slider-fill" style="width:${sliderFillPercent(item, value)}%;"></span></div>
        <div class="story-slider-scale">
            <span>${minEmoji}</span><span>${emoji}</span><span>${maxEmoji}</span>
        </div>`;
    return `<div class="story-overlay-card story-overlay-slider${item.active ? ' is-active' : ''}" style="${style}${cardWidthCss(item)}"
            data-story-overlay-item data-overlay-id="${id}" data-overlay-type="slider">
        <div class="story-slider-top">
            <span class="story-slider-emoji">${emoji}</span>
            <p data-slider-label class="story-poll-question">${label}</p>
        </div>
        ${body}
        ${item.active ? resizeHandleHtml() : ''}
    </div>`;
};

const questionOverlayHtml = (item, style, id, ctx) => {
    const question = escapeOverlay(item.question || 'Scrivimi qualcosa…');
    const placeholder = escapeOverlay(item.placeholder || 'La tua risposta…');
    const interactive = Boolean(ctx?.interactive);
    const answered = Boolean(ctx?.interaction);
    const body = interactive
        ? answered
            ? `<div class="story-question-sent">✓ Risposta inviata</div>`
            : `<form class="story-question-form" data-story-question-form data-widget-item="${id}">
                <input type="text" class="story-question-input" data-story-question-input
                    maxlength="500" placeholder="${placeholder}" autocomplete="off">
                <button type="submit" class="story-question-send">Invia</button>
            </form>`
        : `<div class="story-question-reply"><span class="story-question-reply-btn">Rispondi</span></div>`;
    return `<div class="story-overlay-card story-overlay-question${item.active ? ' is-active' : ''}" style="${style}${cardWidthCss(item)}"
            data-story-overlay-item data-overlay-id="${id}" data-overlay-type="question">
        <p class="story-question-title">Domande</p>
        <p data-question-text class="story-poll-question">${question}</p>
        ${body}
        ${item.active ? resizeHandleHtml() : ''}
    </div>`;
};

const locationOverlayHtml = (item, style, id) => {
    const location = escapeOverlay(item.location || 'Roma, Italia');
    return `<div class="story-overlay-card story-overlay-location${item.active ? ' is-active' : ''}" style="${style}${cardWidthCss(item)}"
            data-story-overlay-item data-overlay-id="${id}" data-overlay-type="location">
        <span class="story-location-pin">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0Z" fill="currentColor" opacity="0.5" stroke="none"/>
                <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0Z"/>
                <circle cx="12" cy="10" r="3"/>
            </svg>
        </span>
        <span data-location-text class="story-location-name">${location}</span>
        ${item.active ? resizeHandleHtml() : ''}
    </div>`;
};

const dateOverlayHtml = (item, style, id) => {
    const today = new Date();
    const weekday = today.toLocaleDateString('it-IT', { weekday: 'long' });
    const month = today.toLocaleDateString('it-IT', { month: 'long' });
    return `<div class="story-overlay-card story-overlay-date${item.active ? ' is-active' : ''}" style="${style}${cardWidthCss(item)}"
            data-story-overlay-item data-overlay-id="${id}" data-overlay-type="date">
        <div class="story-date-row">
            <span class="story-date-num">${today.getDate()}</span>
            <div class="story-date-info">
                <b>${escapeOverlay(`${weekday} ${month}`)}</b>
                <span>${today.getFullYear()}</span>
            </div>
        </div>
        ${item.active ? resizeHandleHtml() : ''}
    </div>`;
};

const countdownOverlayHtml = (item, style, id) => {
    const end = Date.parse(item.end_at) || (Date.now() + 24 * 60 * 60 * 1000);
    const title = escapeOverlay(item.title || 'Countdown');
    const note = escapeOverlay(item.note || 'Fino a quando finisce');
    return `<div class="story-overlay-card story-overlay-countdown${item.active ? ' is-active' : ''}" style="${style}${cardWidthCss(item)}"
            data-story-overlay-item data-overlay-id="${id}" data-overlay-type="countdown"
            data-story-countdown data-countdown-end="${end}">
        <p class="story-countdown-title">${title}</p>
        <p class="story-countdown-timer" data-countdown-out></p>
        <p class="story-countdown-note">${note}</p>
        ${item.active ? resizeHandleHtml() : ''}
    </div>`;
};

export const storyOverlayHtml = (items, interactive = false, interactions = {}, results = {}) => {
    if (!Array.isArray(items) || !items.length) return '';
    return items.map((item) => {
        const x = Math.max(0, Math.min(100, Number(item.x) || 50));
        const y = Math.max(0, Math.min(100, Number(item.y) || 50));
        const style = `left:${x}%; top:${y}%;`;
        const id = escapeOverlay(item.id);
        const ctx = {
            interactive,
            interaction: interactive ? (interactions || {})[String(item.id)] || null : null,
            result: (results || {})[String(item.id)] || null,
        };
        switch (item.type) {
            case 'gif':
            case 'sticker':
                return mediaOverlayHtml(item, style, id);
            case 'emoji':
                return emojiOverlayHtml(item, id);
            case 'poll':
                return pollOverlayHtml(item, style, id, ctx);
            case 'quiz':
                return quizOverlayHtml(item, style, id, ctx);
            case 'slider':
                return sliderOverlayHtml(item, style, id, ctx);
            case 'question':
                return questionOverlayHtml(item, style, id, ctx);
            case 'location':
                return locationOverlayHtml(item, style, id);
            case 'date':
                return dateOverlayHtml(item, style, id);
            case 'countdown':
                return countdownOverlayHtml(item, style, id);
            default:
                return textOverlayHtml(item, id);
        }
    }).join('');
};

export const escapeOverlay = (value) => String(value ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');

let storyCountdownStarted = false;
export const initStoryCountdowns = () => {
    if (storyCountdownStarted) return;
    storyCountdownStarted = true;
    const pad = (n) => String(n).padStart(2, '0');
    const tick = () => {
        document.querySelectorAll('[data-story-countdown]').forEach((el) => {
            const end = Number(el.dataset.countdownEnd) || 0;
            const diff = Math.max(0, end - Date.now());
            const days = Math.floor(diff / 86400000);
            const hours = Math.floor((diff % 86400000) / 3600000);
            const minutes = Math.floor((diff % 3600000) / 60000);
            const seconds = Math.floor((diff % 60000) / 1000);
            const out = el.querySelector('[data-countdown-out]');
            if (out) out.textContent = `${days}g ${pad(hours)}h ${pad(minutes)}m ${pad(seconds)}s`;
        });
    };
    tick();
    setInterval(tick, 1000);
};

export const slideImageCss = (filter) => (STORY_FILTERS[filter]?.css || '');

// ---------- mini scene used as thumbnail preview ----------
let miniSceneSeq = 0;
const miniSceneSvg = () => {
    const id = `ms${++miniSceneSeq}`;
    return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 90 160" preserveAspectRatio="xMidYMid slice" class="h-full w-full">
        <defs>
            <linearGradient id="${id}s" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0" stop-color="#4c1d95"/>
                <stop offset="0.5" stop-color="#7c3aed"/>
                <stop offset="1" stop-color="#f59e0b"/>
            </linearGradient>
            <linearGradient id="${id}w" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0" stop-color="#38bdf8"/>
                <stop offset="1" stop-color="#1e40af"/>
            </linearGradient>
        </defs>
        <rect width="90" height="160" fill="url(#${id}s)"/>
        <circle cx="45" cy="78" r="16" fill="#fde68a"/>
        <path d="M0 112 L30 78 L52 108 L72 86 L90 112 V160 H0 Z" fill="#312e81" opacity="0.85"/>
        <path d="M0 128 L34 96 L60 122 L90 104 V160 H0 Z" fill="#1e1b4b" opacity="0.9"/>
        <rect y="126" width="90" height="34" fill="url(#${id}w)" opacity="0.75"/>
    </svg>`;
};

export const filterPreviewHtml = (key) => `
    <span class="relative block h-[74px] w-[42px] overflow-hidden rounded-xl shadow-lg ring-1 ring-white/15">
        <span class="absolute inset-0" style="filter:${STORY_FILTERS[key]?.css || ''};">${miniSceneSvg()}</span>
    </span>`;

const previewParticles = (effect) => {
    switch (effect) {
        case 'sparkle':
            return Array.from({ length: 5 }, (_, i) => `<span class="story-fx story-fx-sparkle" style="animation:none;left:${(10 + rnd(i, 40) * 70).toFixed(1)}%;top:${(12 + rnd(i, 41) * 68).toFixed(1)}%;font-size:${(8 + rnd(i, 42) * 6).toFixed(1)}px;">✦</span>`).join('');
        case 'hearts':
            return Array.from({ length: 4 }, (_, i) => `<span class="story-fx story-fx-heart" style="animation:none;left:${(14 + rnd(i, 43) * 60).toFixed(1)}%;top:${(15 + rnd(i, 44) * 65).toFixed(1)}%;font-size:${(9 + rnd(i, 45) * 5).toFixed(1)}px;">♥</span>`).join('');
        case 'bokeh':
            return Array.from({ length: 4 }, (_, i) => {
                const size = (8 + rnd(i, 46) * 12).toFixed(1);
                return `<span class="story-fx story-fx-bokeh" style="animation:none;left:${(10 + rnd(i, 47) * 70).toFixed(1)}%;top:${(12 + rnd(i, 48) * 70).toFixed(1)}%;width:${size}px;height:${size}px;"></span>`;
            }).join('');
        case 'glow':
            return `<span class="story-fx story-fx-glow" style="animation:none;"></span>`;
        case 'rain':
            return Array.from({ length: 6 }, (_, i) => `<span class="story-fx story-fx-rain" style="animation:none;left:${(4 + rnd(i, 49) * 92).toFixed(1)}%;top:${(4 + rnd(i, 50) * 88).toFixed(1)}%;height:${(12 + rnd(i, 51) * 14).toFixed(1)}px;"></span>`).join('');
        case 'confetti':
            return Array.from({ length: 6 }, (_, i) => {
                const size = (4 + rnd(i, 52) * 4).toFixed(1);
                const colors = ['#25f4ee', '#fe2c55', '#fbbf24', '#a855f7', '#22c55e', '#f472b6'];
                return `<span class="story-fx story-fx-confetti" style="animation:none;left:${(4 + rnd(i, 53) * 92).toFixed(1)}%;top:${(4 + rnd(i, 54) * 88).toFixed(1)}%;width:${size}px;height:${(Number(size) * 0.6).toFixed(1)}px;background:${colors[i % colors.length]};"></span>`;
            }).join('');
        case 'fireflies':
            return Array.from({ length: 4 }, (_, i) => `<span class="story-fx story-fx-firefly" style="animation:none;left:${(12 + rnd(i, 55) * 66).toFixed(1)}%;top:${(12 + rnd(i, 56) * 70).toFixed(1)}%;width:${(4 + rnd(i, 57) * 3).toFixed(1)}px;height:${(4 + rnd(i, 57) * 3).toFixed(1)}px;"></span>`).join('');
        default:
            return '';
    }
};

export const effectPreviewHtml = (effect) => `
    <span class="relative block h-[74px] w-[42px] overflow-hidden rounded-xl shadow-lg ring-1 ring-white/15">
        <span class="absolute inset-0">${miniSceneSvg()}</span>
        ${previewParticles(effect || 'none')}
    </span>`;
