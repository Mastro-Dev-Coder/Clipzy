<div id="reel-share-modal" data-reel-share-modal
    class="fixed inset-0 z-[120] hidden items-center justify-center bg-black/60 backdrop-blur-sm"
    onclick="if (event.target === this) this.classList.add('hidden'); if (event.target === this) this.classList.remove('flex');">
    <div
        class="flex max-h-[86vh] w-full max-w-lg flex-col overflow-hidden rounded-2xl border border-white/[0.1] bg-[#161616]/95 shadow-2xl backdrop-blur-2xl"
        onclick="event.stopPropagation()">

        <div class="flex items-center justify-between border-b border-white/[0.06] px-5 py-4">
            <h3 class="text-[15px] font-bold text-white">{{ __('videos.share_title') }}</h3>
            <button type="button" data-close-reel-share
                class="flex h-8 w-8 items-center justify-center rounded-full text-zinc-400 transition hover:bg-white/[0.06] hover:text-white"
                aria-label="Chiudi">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24">
                    <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.6">
                        <path d="m6 6 12 12M18 6 6 18" />
                    </g>
                </svg>
            </button>
        </div>

        <div class="border-b border-white/[0.06] bg-white/[0.02] px-5 py-3">
            <div class="flex items-center gap-3">
                <div class="h-14 w-10 shrink-0 overflow-hidden rounded-lg bg-zinc-800 ring-1 ring-white/10">
                    <img data-share-preview-img src="" alt=""
                        class="h-full w-full object-cover" />
                </div>
                <div class="min-w-0">
                    <p data-share-preview-title class="truncate text-[13px] font-semibold text-white">Reel</p>
                    <p class="text-[11px] text-zinc-500">{{ __('videos.share_hint') }}</p>
                </div>
            </div>
        </div>

        <div class="px-5 pt-4">
            <div class="relative">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                    class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-zinc-500">
                    <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.6">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m21 21-4.35-4.35" />
                    </g>
                </svg>
                <input type="text" data-share-search placeholder="{{ __("common.friends_search_ph") }}"
                    class="h-10 w-full rounded-xl border border-white/[0.08] bg-white/[0.04] pl-10 pr-4 text-[13px] text-white placeholder:text-zinc-500 focus:border-(--accent)/40 focus:outline-none" />
            </div>
        </div>

        <div class="min-h-0 flex-1 overflow-y-auto px-3 py-3" data-share-recipients>
            <div class="flex items-center justify-center gap-2 py-10 text-[12px] text-zinc-500">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24"
                    class="animate-spin">
                    <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="2"
                        d="M21 12a9 9 0 1 1-6.219-8.56" />
                </svg>
                Caricamento...
            </div>
        </div>

        <div class="border-t border-white/[0.06] px-5 py-4">
            <p class="mb-2 text-[11px] font-semibold uppercase tracking-wide text-zinc-500">{{ __('videos.share_or') }}</p>
            <div class="flex items-center gap-2">
                <a href="#" data-share-social="whatsapp"
                    class="flex h-10 w-10 items-center justify-center rounded-full bg-[#25D366]/15 text-[#25D366] transition hover:bg-[#25D366]/25"
                    aria-label="WhatsApp">
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.149-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347zM12 2C6.48 2 2 6.48 2 12c0 1.892.521 3.664 1.43 5.198L2 22l4.802-1.43A9.957 9.957 0 0012 22c5.52 0 10-4.48 10-10S17.52 2 12 2z" />
                    </svg>
                </a>
                <a href="#" data-share-social="telegram"
                    class="flex h-10 w-10 items-center justify-center rounded-full bg-[#2AABEE]/15 text-[#2AABEE] transition hover:bg-[#2AABEE]/25"
                    aria-label="Telegram">
                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm4.64 6.8c-.15 1.58-.8 5.42-1.13 7.19-.14.75-.42 1-.68 1.03-.58.05-1.02-.38-1.58-.75-.88-.58-1.38-.94-2.23-1.5-.99-.66-.35-1.02.22-1.61.15-.15 2.71-2.48 2.76-2.69.01-.03.01-.14-.07-.2-.08-.06-.19-.04-.27-.02-.11.02-1.86 1.18-5.25 3.47-.5.34-.95.51-1.36.5-.45-.01-1.31-.25-1.95-.46-.79-.26-1.42-.4-1.36-.85.03-.23.35-.47.92-.72 3.6-1.57 6.01-2.6 7.22-3.11 3.44-1.43 4.16-1.68 4.63-1.69.1 0 .33.02.48.15.13.11.16.27.18.42-.01.07-.01.16-.02.26z" />
                    </svg>
                </a>
                <a href="#" data-share-social="x"
                    class="flex h-10 w-10 items-center justify-center rounded-full bg-white/[0.08] text-white transition hover:bg-white/[0.16]"
                    aria-label="X / Twitter">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                    </svg>
                </a>
                <button type="button" data-share-social="copy"
                    class="flex h-10 w-10 items-center justify-center rounded-full bg-white/[0.08] text-white transition hover:bg-white/[0.16]"
                    aria-label="Copia link">
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 24 24">
                        <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="1.5">
                            <path d="M13.828 10.172a4 4 0 0 0-5.656 0l-4 4a4 4 0 1 0 5.656 5.656l1.102-1.101" />
                            <path d="M10.172 13.828a4 4 0 0 0 5.656 0l4-4a4 4 0 1 0-5.656-5.656l-1.1 1.1" />
                        </g>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</div>
