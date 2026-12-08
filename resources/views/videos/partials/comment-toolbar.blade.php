@props(['typePrefix' => 'newComment'])
@php
    // stampiamo il valore corrente nell'attributo value: così ogni render/morph
    // ricostituisce la selezione GIF/sticker invece di ripristinare campi vuoti
    $typeValue = ${$typePrefix . 'Type'} ?? 'text';
    $gifUrlValue = ${$typePrefix . 'GifUrl'};
    $gifWidthValue = ${$typePrefix . 'GifWidth'};
@endphp
<input type="hidden" name="type" value="{{ $typeValue }}" wire:model="{{ $typePrefix }}Type" data-comment-type>
<input type="hidden" name="gif_url" value="{{ $gifUrlValue }}" wire:model="{{ $typePrefix }}GifUrl" data-comment-gif-url>
<input type="hidden" name="gif_width" value="{{ $gifWidthValue }}" wire:model="{{ $typePrefix }}GifWidth" data-comment-gif-width>

{{-- wire:ignore: pulsanti e pannelli sono gestiti da app.js (emoji-mart, Giphy); i render
     Livewire non devono ricostruirli, altrimenti picker e stato di apertura vanno persi --}}
<div class="contents" wire:ignore>
<div class="comment-toolbar relative mt-1.5 flex items-center gap-1">
    <button type="button" data-comment-emoji-btn
        class="inline-flex h-7 w-7 items-center justify-center rounded-md text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-300 hover:bg-zinc-100 dark:hover:bg-zinc-700/50 transition-colors text-base leading-none"
        title="Emoji">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-4 w-4" fill="none"><g fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" opacity=".5"/><path stroke="currentColor" stroke-linecap="round" stroke-width="1.5" d="M9 16c.85.63 1.885 1 3 1s2.15-.37 3-1"/><path fill="currentColor" d="M16 10.5c0 .828-.448 1.5-1 1.5s-1-.672-1-1.5s.448-1.5 1-1.5s1 .672 1 1.5"/><ellipse cx="9" cy="10.5" fill="currentColor" rx="1" ry="1.5"/></g></svg>
    </button>
    <button type="button" data-comment-gif-btn
        class="inline-flex h-7 w-7 items-center justify-center rounded-md text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-300 hover:bg-zinc-100 dark:hover:bg-zinc-700/50 transition-colors"
        title="GIF">
        <x-icon.solar name="gif" class="h-[18px] w-[18px]" />
    </button>
    <button type="button" data-comment-sticker-btn
        class="inline-flex h-7 items-center gap-1 rounded-md px-1.5 text-[10px] font-bold uppercase tracking-wider text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-300 hover:bg-zinc-100 dark:hover:bg-zinc-700/50 transition-colors"
        title="Sticker">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-4 w-4" fill="none"><g fill="none"><path stroke="currentColor" stroke-width="1.5" d="M2 12c0 5.523 4.477 10 10 10c.648 0 1.25-.3 1.708-.758l7.534-7.534C21.7 13.25 22 12.648 22 12c0-5.523-4.477-10-10-10S2 6.477 2 12Z" opacity=".5"/><path stroke="currentColor" stroke-linecap="round" stroke-width="1.5" d="M8.913 15.934a8.1 8.1 0 0 0 3.356.1"/><ellipse cx="14.509" cy="9.774" fill="currentColor" rx="1" ry="1.5" transform="rotate(-15 14.51 9.774)"/><ellipse cx="8.714" cy="11.328" fill="currentColor" rx="1" ry="1.5" transform="rotate(-15 8.714 11.328)"/><path stroke="currentColor" stroke-width="1.5" d="M12 22c0-2.793 0-4.19.393-5.312a7 7 0 0 1 4.295-4.295C17.811 12 19.208 12 22 12"/></g></svg>
    </button>
</div>

<div data-comment-emoji-panel class="absolute left-0 right-0 bottom-full z-50 mb-1 hidden rounded-xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white dark:bg-zinc-900 shadow-lg backdrop-blur-xl overflow-hidden" style="height:340px">
</div>

<div data-comment-media-panel class="absolute left-0 right-0 bottom-full z-50 mb-1 hidden rounded-xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white dark:bg-zinc-900 shadow-lg backdrop-blur-xl overflow-hidden" style="height:320px">
    <div class="flex border-b border-zinc-200/40 dark:border-zinc-800/50">
        <button type="button" data-media-tab="gif" class="media-tab flex-1 py-2 text-[11px] font-bold uppercase tracking-wider text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-300 data-[active]:text-zinc-900 dark:data-[active]:text-zinc-100 data-[active]:border-b-2 data-[active]:border-zinc-900 dark:data-[active]:border-zinc-100 transition-colors" data-active>GIF</button>
        <button type="button" data-media-tab="sticker" class="media-tab flex-1 py-2 text-[11px] font-bold uppercase tracking-wider text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-300 data-[active]:text-zinc-900 dark:data-[active]:text-zinc-100 data-[active]:border-b-2 data-[active]:border-zinc-900 dark:data-[active]:border-zinc-100 transition-colors">Stickers</button>
    </div>
    <div class="flex items-center gap-2 border-b border-zinc-200/40 dark:border-zinc-800/50 px-3 py-2">
        <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4 shrink-0 text-zinc-400" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" data-media-search class="flex-1 bg-transparent text-xs text-zinc-800 dark:text-zinc-200 placeholder:text-zinc-400 focus:outline-none" placeholder="Cerca...">
    </div>
    <div class="media-results flex flex-wrap gap-3 p-3 overflow-y-auto h-[calc(100%-84px)] content-start"></div>
    <div class="media-loading absolute inset-0 flex items-center justify-center bg-white/80 dark:bg-zinc-900/80 hidden">
        <svg class="h-6 w-6 animate-spin text-zinc-400" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" opacity=".25"/><path d="M12 2a10 10 0 019.95 9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
    </div>
</div>
</div>
