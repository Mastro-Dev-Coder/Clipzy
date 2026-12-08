<x-layout :title="'Nuova storia · ' . \App\Models\AppSetting::get('site_name')">
    <div data-story-editor class="mx-auto flex h-full max-w-[1240px] flex-col gap-4 px-4 py-4 sm:px-6">

        {{-- Header --}}
        <div class="relative flex items-center gap-4">
            <div class="pointer-events-none absolute -right-16 -top-20 h-72 w-72 rounded-full opacity-20 blur-3xl"
                style="background: radial-gradient(circle, var(--accent), transparent 65%);"></div>
            <button type="button" data-story-editor-close aria-label="Chiudi editor"
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-white/[0.08] bg-white/[0.04] text-zinc-300 backdrop-blur-xl transition hover:bg-white/[0.1] hover:text-white">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24">
                    <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.8">
                        <path d="m6 6 12 12M18 6 6 18" />
                    </g>
                </svg>
            </button>
            <div class="min-w-0">
                <h1 class="text-lg font-bold tracking-tight text-white sm:text-xl">Crea una storia</h1>
                <p class="text-xs text-zinc-400 sm:text-sm">{{ __('stories.subtitle') }}</p>
            </div>
            <div class="ml-auto flex items-center gap-3">
                <span data-story-slide-count class="text-xs font-medium text-zinc-400">0 diapositive</span>
                <button type="button" data-story-publish
                    class="rounded-lg bg-(--accent) px-5 py-2.5 text-sm font-semibold text-(--accent-foreground) shadow-lg shadow-(--accent)/25 transition-all duration-200 hover:opacity-90 disabled:cursor-not-allowed disabled:opacity-40"
                    disabled>{{ __('stories.publish') }}</button>
            </div>
        </div>

        <div class="relative grid min-h-0 flex-1 gap-4 lg:grid-cols-[minmax(0,1fr)_320px]">

            {{-- Canvas --}}
            <div
                class="relative flex min-h-0 items-center justify-center overflow-hidden rounded-3xl border border-white/[0.08] bg-gradient-to-br from-[#1a1a1f]/95 via-[#141417]/95 to-[#101013]/95 p-4 backdrop-blur-xl sm:p-6">
                <div class="pointer-events-none absolute inset-0 opacity-20"
                    style="background: radial-gradient(circle at 50% 30%, var(--accent), transparent 60%);"></div>

                <div data-story-canvas
                    class="relative aspect-[9/16] h-full max-h-full w-auto max-w-full overflow-hidden rounded-[20px] bg-[#09090b] shadow-[0_24px_70px_rgba(0,0,0,0.6)] ring-1 ring-white/[0.08]">
                    <img data-story-image src="" alt="" class="hidden h-full w-full object-cover">
                    <video data-story-video class="hidden h-full w-full object-cover" playsinline muted loop
                        preload="metadata" disablepictureinpicture></video>
                    <div data-story-bg class="absolute inset-0"></div>
                    <div data-story-overlay class="absolute inset-0 z-10"></div>
                    <div data-story-effect class="pointer-events-none absolute inset-0 z-20"></div>

                    {{-- Drag-to-trash zone --}}
                    <div data-story-trash class="story-trash" aria-hidden="true">
                        <span class="story-trash-bin">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M4 7h16" />
                                <path d="M9.5 7V5.5A1.5 1.5 0 0 1 11 4h2a1.5 1.5 0 0 1 1.5 1.5V7" />
                                <path d="M6.5 7 7.4 18a2 2 0 0 0 2 1.8h5.2a2 2 0 0 0 2-1.8L17.5 7" />
                                <path d="M10 11v5M14 11v5" />
                            </svg>
                        </span>
                        <span class="story-trash-label">Trascina qui</span>
                    </div>

                    {{-- Empty state --}}
                    <div data-story-empty
                        class="absolute inset-0 z-0 flex flex-col items-center justify-center gap-3 text-center">
                        <div
                            class="flex h-16 w-16 items-center justify-center rounded-2xl bg-(--accent)/15 text-(--accent)">
                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M12 5v14M5 12h14" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-white">Aggiungi la prima diapositiva</p>
                            <p class="mt-0.5 text-xs text-zinc-400">{{ __('stories.choose') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tools panel --}}
            <div class="flex min-h-0 flex-col gap-3">
                {{-- Toolbar --}}
                <div
                    class="grid shrink-0 grid-cols-6 gap-1 rounded-2xl border border-white/[0.08] bg-white/[0.03] p-2 backdrop-blur-xl">
                    <button type="button" data-story-tool="photo" data-story-tool-btn
                        class="story-tool-idle flex flex-col items-center gap-1.5 rounded-xl px-1.5 py-2 transition"
                        aria-label="Aggiungi foto">
                        <span
                            class="story-tool-badge flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-cyan-400/25 to-cyan-600/25 ring-1 ring-cyan-400/30">
                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="text-cyan-300">
                                <rect x="3" y="4.5" width="18" height="15" rx="3" />
                                <circle cx="9" cy="10" r="2" fill="currentColor" stroke="none" opacity="0.5" />
                                <path d="m4 17.5 4.5-4.5a1.5 1.5 0 0 1 2.1 0l2.1 2.1" />
                                <path d="M20 16.5l-2.4-2.4a1.5 1.5 0 0 0-2.1 0L13.5 16" />
                            </svg>
                        </span>
                        <span class="text-[10px] font-semibold">{{ __("stories.photo_label") }}</span>
                    </button>
                    <button type="button" data-story-tool="video" data-story-tool-btn
                        class="story-tool-idle flex flex-col items-center gap-1.5 rounded-xl px-1.5 py-2 transition"
                        aria-label="{{ __("stories.add_video_aria") }}">
                        <span
                            class="story-tool-badge flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-rose-400/25 to-fuchsia-600/25 ring-1 ring-rose-400/30">
                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="text-rose-300">
                                <rect x="3" y="6" width="13" height="12" rx="3" />
                                <path d="m16 10 5-3v10l-5-3z" fill="currentColor" opacity="0.5" stroke="none" />
                                <path d="m16 10 5-3v10l-5-3z" />
                            </svg>
                        </span>
                        <span class="text-[10px] font-semibold">{{ __('common.video') }}</span>
                    </button>
                    <button type="button" data-story-tool="text" data-story-tool-btn
                        class="story-tool-idle flex flex-col items-center gap-1.5 rounded-xl px-1.5 py-2 transition"
                        aria-label="Aggiungi testo">
                        <span
                            class="story-tool-badge flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-amber-400/25 to-orange-600/25 ring-1 ring-amber-400/30">
                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="text-amber-300">
                                <path d="M4 7V4.5h16V7" />
                                <path d="M8.5 19.5h7" />
                                <path d="M12 4.5V19.5" />
                            </svg>
                        </span>
                        <span class="text-[10px] font-semibold">Testo</span>
                    </button>
                    <button type="button" data-story-tool="background" data-story-tool-btn
                        class="story-tool-idle flex flex-col items-center gap-1.5 rounded-xl px-1.5 py-2 transition"
                        aria-label="Sfondo">
                        <span
                            class="story-tool-badge flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-sky-400/25 to-indigo-600/25 ring-1 ring-sky-400/30">
                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="text-sky-300">
                                <path d="M12 3 21 8l-9 5-9-5z" fill="currentColor" opacity="0.5" stroke="none" />
                                <path d="M12 3 21 8l-9 5-9-5z" />
                                <path d="M3.5 12.5 12 17l8.5-4.5" />
                                <path d="M3.5 16.5 12 21l8.5-4.5" opacity="0.6" />
                            </svg>
                        </span>
                        <span class="text-[10px] font-semibold">Sfondo</span>
                    </button>
                    <button type="button" data-story-tool="filter" data-story-tool-btn
                        class="story-tool-idle flex flex-col items-center gap-1.5 rounded-xl px-1.5 py-2 transition"
                        aria-label="Filtri">
                        <span
                            class="story-tool-badge flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-violet-400/25 to-purple-600/25 ring-1 ring-violet-400/30">
                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="text-violet-300">
                                <path d="M4 7h16M4 12h16M4 17h16" />
                                <circle cx="9" cy="7" r="2.2" fill="currentColor" opacity="0.5" stroke="none" />
                                <circle cx="15" cy="12" r="2.2" fill="currentColor" opacity="0.5" stroke="none" />
                                <circle cx="7" cy="17" r="2.2" fill="currentColor" opacity="0.5" stroke="none" />
                            </svg>
                        </span>
                        <span class="text-[10px] font-semibold">Filtri</span>
                    </button>
                    <button type="button" data-story-tool="effect" data-story-tool-btn
                        class="story-tool-idle flex flex-col items-center gap-1.5 rounded-xl px-1.5 py-2 transition"
                        aria-label="Effetti">
                        <span
                            class="story-tool-badge flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-emerald-400/25 to-teal-600/25 ring-1 ring-emerald-400/30">
                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="text-emerald-300">
                                <path
                                    d="M12 3l1.8 6.2L20 11l-6.2 1.8L12 19l-1.8-6.2L4 11l6.2-1.8L12 3z"
                                    fill="currentColor" opacity="0.5" stroke="none" />
                                <path d="M12 3l1.8 6.2L20 11l-6.2 1.8L12 19l-1.8-6.2L4 11l6.2-1.8L12 3z" />
                                <path d="M18.5 15.5l.8 2.6 2.2.9-2.2.9-.8 2.6-.8-2.6-2.2-.9 2.2-.9.8-2.6z"
                                    fill="currentColor" opacity="0.5" stroke="none" />
                            </svg>
                        </span>
                        <span class="text-[10px] font-semibold">Effetti</span>
                    </button>
                    <button type="button" data-story-tool="emoji" data-story-tool-btn
                        class="story-tool-idle flex flex-col items-center gap-1.5 rounded-xl px-1.5 py-2 transition"
                        aria-label="Emoji">
                        <span
                            class="story-tool-badge flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-yellow-400/25 to-lime-500/25 ring-1 ring-yellow-400/30">
                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="text-yellow-300">
                                <circle cx="12" cy="12" r="10" />
                                <path d="M8 14s1.5 2 4 2 4-2 4-2" />
                                <path d="M9 9h.01" />
                                <path d="M15 9h.01" />
                            </svg>
                        </span>
                        <span class="text-[10px] font-semibold">Emoji</span>
                    </button>
                    <button type="button" data-story-tool="gif" data-story-tool-btn
                        class="story-tool-idle flex flex-col items-center gap-1.5 rounded-xl px-1.5 py-2 transition"
                        aria-label="GIF">
                        <span
                            class="story-tool-badge flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-sky-400/25 to-blue-600/25 ring-1 ring-sky-400/30">
                            <span class="text-[13px] font-extrabold tracking-tight text-sky-300">GIF</span>
                        </span>
                        <span class="text-[10px] font-semibold">GIF</span>
                    </button>
                    <button type="button" data-story-tool="sticker" data-story-tool-btn
                        class="story-tool-idle flex flex-col items-center gap-1.5 rounded-xl px-1.5 py-2 transition"
                        aria-label="Sticker">
                        <span
                            class="story-tool-badge flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-teal-400/25 to-cyan-600/25 ring-1 ring-teal-400/30">
                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="text-teal-300">
                                <path d="M3.5 8a4.5 4.5 0 0 1 4.5-4.5h8a4.5 4.5 0 0 1 4.5 4.5v5.5a4.5 4.5 0 0 1-4.5 4.5h-3.2l-4.8 3.5v-3.5h-.5a4.5 4.5 0 0 1-4.5-4.5Z"
                                    fill="currentColor" opacity="0.5" stroke="none" />
                                <path d="M3.5 8a4.5 4.5 0 0 1 4.5-4.5h8a4.5 4.5 0 0 1 4.5 4.5v5.5a4.5 4.5 0 0 1-4.5 4.5h-3.2l-4.8 3.5v-3.5h-.5a4.5 4.5 0 0 1-4.5-4.5Z" />
                                <path d="M8.5 10h.01" />
                                <path d="M15.5 10h.01" />
                                <path d="M8.5 14.5s1.3 1.8 3.5 1.8 3.5-1.8 3.5-1.8" />
                            </svg>
                        </span>
                        <span class="text-[10px] font-semibold">Sticker</span>
                    </button>
                    <button type="button" data-story-tool="interactive" data-story-tool-btn
                        class="story-tool-idle flex flex-col items-center gap-1.5 rounded-xl px-1.5 py-2 transition"
                        aria-label="Extra: sondaggi, data, countdown">
                        <span
                            class="story-tool-badge flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-orange-400/25 to-rose-600/25 ring-1 ring-orange-400/30">
                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="text-orange-300">
                                <rect x="3" y="3" width="8" height="8" rx="2" />
                                <rect x="13" y="3" width="8" height="5" rx="2" fill="currentColor" opacity="0.5"
                                    stroke="none" />
                                <rect x="13" y="10" width="8" height="11" rx="2" fill="currentColor" opacity="0.5"
                                    stroke="none" />
                                <rect x="13" y="3" width="8" height="5" rx="2" />
                                <rect x="13" y="10" width="8" height="11" rx="2" />
                                <rect x="3" y="13" width="8" height="8" rx="2" />
                            </svg>
                        </span>
                        <span class="text-[10px] font-semibold">Extra</span>
                    </button>
                    <button type="button" data-story-tool="music" data-story-tool-btn
                        class="story-tool-idle flex flex-col items-center gap-1.5 rounded-xl px-1 py-2 transition"
                        aria-label="Musica">
                        <span
                            class="story-tool-badge flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-fuchsia-400/25 to-pink-600/25 ring-1 ring-fuchsia-400/30">
                            <svg xmlns="http://www.w3.org/2000/svg" width="19" height="19" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="text-fuchsia-300">
                                <path d="M9 18.5a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Z" fill="currentColor"
                                    opacity="0.5" stroke="none" />
                                <path d="M9 18.5a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Z" />
                                <path d="M21 15.5a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Z" fill="currentColor"
                                    opacity="0.5" stroke="none" />
                                <path d="M21 15.5a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Z" />
                                <path d="M9 18.5V8l12-2v9.5" />
                            </svg>
                        </span>
                        <span class="text-[10px] font-semibold">Musica</span>
                    </button>
                </div>

                {{-- Sound badge --}}
                <div data-story-sound-bar
                    class="hidden items-center gap-2 rounded-2xl border border-fuchsia-400/20 bg-fuchsia-500/10 px-3 py-2.5 backdrop-blur-xl">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-fuchsia-500/20 text-fuchsia-300">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M9 18.5a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Z" fill="currentColor" stroke="none" opacity=".5" />
                            <path d="M9 18.5a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Z" />
                            <path d="M21 15.5a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Z" fill="currentColor" stroke="none" opacity=".5" />
                            <path d="M21 15.5a3.5 3.5 0 1 1-7 0 3.5 3.5 0 0 1 7 0Z" />
                            <path stroke-linecap="round" d="M9 18.5V8l12-2v9.5" opacity=".5" />
                        </svg>
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-xs font-semibold text-white" data-story-sound-title></p>
                        <p class="text-[10px] text-zinc-500">Musica della storia</p>
                    </div>
                    <button type="button" data-story-sound-remove aria-label="Rimuovi musica"
                        class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-white/[0.06] text-zinc-400 transition hover:bg-white/[0.14] hover:text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" viewBox="0 0 24 24">
                            <g fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                                <path d="m6 6 12 12M18 6 6 18" />
                            </g>
                        </svg>
                    </button>
                </div>

                {{-- Slide list --}}
                <div
                    class="flex min-h-0 flex-1 flex-col overflow-hidden rounded-2xl border border-white/[0.08] bg-white/[0.03] backdrop-blur-xl">
                    <div class="flex items-center justify-between border-b border-white/[0.06] px-4 py-3">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-zinc-400">Diapositive</h2>
                        <div class="flex items-center gap-2">
                            <button type="button" data-story-remove-active
                                class="flex h-7 w-7 items-center justify-center rounded-full bg-white/[0.05] text-zinc-400 transition hover:bg-red-500/20 hover:text-red-400 disabled:cursor-not-allowed disabled:opacity-30"
                                aria-label="{{ __("stories.delete_slide_aria") }}" disabled>
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M4 7h16" />
                                    <path d="M9.5 7V5.5A1.5 1.5 0 0 1 11 4h2a1.5 1.5 0 0 1 1.5 1.5V7" />
                                    <path d="M6.5 7 7.4 18a2 2 0 0 0 2 1.8h5.2a2 2 0 0 0 2-1.8L17.5 7" />
                                    <path d="M10 11v5M14 11v5" />
                                </svg>
                            </button>
                            <button type="button" data-story-add-slide
                                class="flex h-7 w-7 items-center justify-center rounded-full bg-(--accent)/15 text-(--accent) transition hover:bg-(--accent)/25">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14"
                                    viewBox="0 0 24 24">
                                    <g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                        <path d="M12 5v14M5 12h14" />
                                    </g>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div data-story-slides
                        class="flex min-h-0 flex-1 flex-col gap-2 overflow-y-auto custom-scrollbar p-3">
                    </div>
                </div>
            </div>
        </div>

        {{-- Panels (filters / effects / backgrounds / text) --}}
        <div data-story-panel class="hidden shrink-0">
            <div class="rounded-2xl border border-white/[0.08] bg-white/[0.04] p-3 backdrop-blur-xl">
                <div data-story-filter-panel class="hidden">
                    <x-carousel prev-label="Filtri precedenti" next-label="Filtri successivi">
                        <div data-story-filter-list data-carousel-scroll
                            class="flex flex-1 gap-2 overflow-x-auto scrollbar-none py-0.5"></div>
                    </x-carousel>
                </div>
                <div data-story-effect-panel class="hidden">
                    <x-carousel prev-label="Effetti precedenti" next-label="Effetti successivi">
                        <div data-story-effect-list data-carousel-scroll
                            class="flex flex-1 gap-2 overflow-x-auto scrollbar-none py-0.5"></div>
                    </x-carousel>
                </div>
                <div data-story-background-panel class="hidden">
                    <x-carousel prev-label="Sfondi precedenti" next-label="Sfondi successivi">
                        <div data-story-background-list data-carousel-scroll
                            class="flex flex-1 gap-2 overflow-x-auto scrollbar-none py-0.5"></div>
                    </x-carousel>
                </div>
                <div data-story-emoji-panel class="hidden">
                    <div data-story-emoji-picker class="h-[340px] overflow-hidden rounded-xl"></div>
                </div>
                <div data-story-gif-panel class="hidden">
                    <div class="mb-2 flex items-center gap-2">
                        <input type="search" data-giphy-search data-giphy-kind="gif"
                            placeholder="{{ __("stories.gif_search_ph") }}"
                            class="min-w-0 flex-1 rounded-lg border border-white/10 bg-zinc-800/80 px-3 py-2 text-sm text-white placeholder-zinc-500 focus:border-(--accent) focus:outline-none">
                    </div>
                    <div data-giphy-results data-giphy-kind="gif"
                        class="grid max-h-[280px] grid-cols-3 gap-2 overflow-y-auto custom-scrollbar"></div>
                    <p class="mt-1.5 text-center text-[10px] text-zinc-500">Scegli una GIF da aggiungere alla diapositiva.</p>
                </div>
                <div data-story-sticker-panel class="hidden">
                    <div class="mb-2 flex items-center gap-2">
                        <input type="search" data-giphy-search data-giphy-kind="sticker"
                            placeholder="{{ __("stories.sticker_search_ph") }}"
                            class="min-w-0 flex-1 rounded-lg border border-white/10 bg-zinc-800/80 px-3 py-2 text-sm text-white placeholder-zinc-500 focus:border-(--accent) focus:outline-none">
                    </div>
                    <div data-giphy-results data-giphy-kind="sticker"
                        class="grid max-h-[280px] grid-cols-3 gap-2 overflow-y-auto custom-scrollbar"></div>
                    <p class="mt-1.5 text-center text-[10px] text-zinc-500">Scegli uno sticker da aggiungere alla diapositiva.</p>
                </div>
                <div data-story-interactive-panel class="hidden">
                    <div class="grid grid-cols-4 gap-2">
                        <button type="button" data-story-sticker-add="poll"
                            class="flex flex-col items-center gap-1.5 rounded-xl border border-white/10 bg-white/[0.03] px-2 py-3 transition hover:bg-white/[0.09] hover:border-(--accent)/50">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="text-violet-300">
                                <path d="M12 3l2.1 6.4L20.5 12l-6.4 2.6L12 21l-2.1-6.4L3.5 12l6.4-2.6z" fill="currentColor" opacity="0.5" stroke="none" />
                                <path d="M12 3l2.1 6.4L20.5 12l-6.4 2.6L12 21l-2.1-6.4L3.5 12l6.4-2.6z" />
                            </svg>
                            <span class="text-[10px] font-semibold">Sondaggio</span>
                        </button>
                        <button type="button" data-story-sticker-add="date"
                            class="flex flex-col items-center gap-1.5 rounded-xl border border-white/10 bg-white/[0.03] px-2 py-3 transition hover:bg-white/[0.09] hover:border-(--accent)/50">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="text-sky-300">
                                <rect x="3.5" y="5" width="17" height="16" rx="3" />
                                <path d="M8 3v4M16 3v4" />
                                <path d="M3.5 10h17" />
                            </svg>
                            <span class="text-[10px] font-semibold">Data</span>
                        </button>
                        <button type="button" data-story-sticker-add="countdown"
                            class="flex flex-col items-center gap-1.5 rounded-xl border border-white/10 bg-white/[0.03] px-2 py-3 transition hover:bg-white/[0.09] hover:border-(--accent)/50">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="text-emerald-300">
                                <circle cx="12" cy="13" r="8.5" />
                                <path d="M12 9v4l2.5 2.5" />
                                <path d="M9 2h6" />
                            </svg>
                            <span class="text-[10px] font-semibold">Countdown</span>
                        </button>
                        <button type="button" data-story-sticker-add="quiz"
                            class="flex flex-col items-center gap-1.5 rounded-xl border border-white/10 bg-white/[0.03] px-2 py-3 transition hover:bg-white/[0.09] hover:border-(--accent)/50">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="text-fuchsia-300">
                                <rect x="3.5" y="5" width="17" height="14" rx="3" />
                                <path d="M7.5 10.5 10 13l6.5-6.5" />
                                <path d="M7.5 16.5h7" />
                            </svg>
                            <span class="text-[10px] font-semibold">Quiz</span>
                        </button>
                        <button type="button" data-story-sticker-add="slider"
                            class="flex flex-col items-center gap-1.5 rounded-xl border border-white/10 bg-white/[0.03] px-2 py-3 transition hover:bg-white/[0.09] hover:border-(--accent)/50">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="text-yellow-300">
                                <path d="M4 9h9" />
                                <circle cx="16.5" cy="9" r="2.4" fill="currentColor" opacity="0.5" stroke="none" />
                                <circle cx="16.5" cy="9" r="2.4" />
                                <path d="M4 15h4" />
                                <circle cx="11.5" cy="15" r="2.4" fill="currentColor" opacity="0.5" stroke="none" />
                                <circle cx="11.5" cy="15" r="2.4" />
                                <path d="M16 15h4" />
                            </svg>
                            <span class="text-[10px] font-semibold">Slider</span>
                        </button>
                        <button type="button" data-story-sticker-add="question"
                            class="flex flex-col items-center gap-1.5 rounded-xl border border-white/10 bg-white/[0.03] px-2 py-3 transition hover:bg-white/[0.09] hover:border-(--accent)/50">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="text-cyan-300">
                                <path d="M4 6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H9l-5 4V6Z" fill="currentColor" opacity="0.5" stroke="none" />
                                <path d="M4 6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H9l-5 4V6Z" />
                                <path d="M12 8.2a1.3 1.3 0 1 0-1.3-1.3" />
                                <path d="M12 11v.01" />
                            </svg>
                            <span class="text-[10px] font-semibold">Domande</span>
                        </button>
                        <button type="button" data-story-sticker-add="location"
                            class="flex flex-col items-center gap-1.5 rounded-xl border border-white/10 bg-white/[0.03] px-2 py-3 transition hover:bg-white/[0.09] hover:border-(--accent)/50">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" class="text-rose-300">
                                <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0Z" fill="currentColor" opacity="0.5" stroke="none" />
                                <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0Z" />
                                <circle cx="12" cy="10" r="3" />
                            </svg>
                            <span class="text-[10px] font-semibold">Posizione</span>
                        </button>
                    </div>
                    <p class="mt-2 text-center text-[10px] text-zinc-500">Trascina un elemento sul cestino per eliminarlo.</p>
                </div>
                <div data-story-widget-panel class="hidden">
                    <p class="mb-2 text-xs font-semibold text-white">Personalizza widget</p>
                </div>
                <div data-story-text-panel class="hidden">
                    <div class="flex flex-wrap items-center gap-3">
                        <input type="text" data-story-text-input value=""
                            placeholder="Scrivi qui il tuo testo…"
                            class="min-w-0 flex-1 rounded-lg border border-white/10 bg-zinc-800/80 px-3 py-2 text-sm text-white placeholder-zinc-500 focus:border-(--accent) focus:outline-none">
                        <div data-story-text-colors class="flex items-center gap-1.5"></div>
                        <div class="flex items-center gap-1.5">
                            <button type="button" data-story-text-smaller aria-label="Testo più piccolo"
                                class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/[0.07] text-zinc-300 transition hover:bg-white/[0.14] hover:text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <g opacity="0.5">
                                        <path d="M7.5 20 11 9.5 14.5 20" />
                                        <path d="M8.8 16.5h4.4" />
                                    </g>
                                    <path d="M18.5 4v6" />
                                    <path d="m16 7.5 2.5 2.5L21 7.5" />
                                </svg>
                            </button>
                            <button type="button" data-story-text-larger aria-label="Testo più grande"
                                class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/[0.07] text-zinc-300 transition hover:bg-white/[0.14] hover:text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                                    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <g opacity="0.5">
                                        <path d="M4.5 20.5 10 7l5.5 13.5" />
                                        <path d="M6.5 15.5h7" />
                                    </g>
                                    <path d="M19 10V4" />
                                    <path d="m16.5 6.5 2.5-2.5 2.5 2.5" />
                                </svg>
                            </button>
                            <button type="button" data-story-text-add
                                class="rounded-lg bg-(--accent) px-3 py-1.5 text-xs font-semibold text-(--accent-foreground) transition hover:opacity-90">Aggiungi</button>
                        </div>
                    </div>
                    <div class="mt-3">
                        <p class="mb-1.5 text-[10px] font-semibold uppercase tracking-wider text-zinc-500">Font</p>
                        <x-carousel prev-label="Font precedenti" next-label="Font successivi">
                            <div data-story-font-list data-carousel-scroll
                                class="flex flex-1 gap-2 overflow-x-auto scrollbar-none py-0.5"></div>
                        </x-carousel>
                    </div>
                    <div class="mt-3">
                        <p class="mb-1.5 text-[10px] font-semibold uppercase tracking-wider text-zinc-500">Effetto
                            testo</p>
                        <x-carousel prev-label="Effetti testo precedenti" next-label="Effetti testo successivi">
                            <div data-story-text-effect-list data-carousel-scroll
                                class="flex flex-1 gap-2 overflow-x-auto scrollbar-none py-0.5"></div>
                        </x-carousel>
                    </div>
                </div>
            </div>
        </div>

        {{-- File inputs --}}
        <input type="file" data-story-file-input accept="image/jpeg,image/png,image/webp,image/gif"
            class="hidden">
        <input type="file" data-story-video-input accept="video/mp4,video/quicktime,video/webm" class="hidden">

        {{-- Music modal --}}
        <x-sound.story-modal :sounds="$sounds" :viralSounds="$viralSounds" :trendingSounds="$trendingSounds"
            :savedSounds="$savedSounds" :savedSoundIds="$savedSoundIds" :recentSounds="$recentSounds" />
    </div>

    {{-- Upload overlay --}}
    <div data-story-upload-overlay
        class="fixed inset-0 z-[160] hidden items-center justify-center bg-black/90 p-4 backdrop-blur-sm">
        <div class="w-full max-w-sm rounded-2xl bg-[#141417]/95 p-6 text-center shadow-2xl">
            <div class="mx-auto mb-4 h-10 w-10 animate-spin rounded-full border-2 border-white/10 border-t-(--accent)">
            </div>
            <p class="text-sm font-semibold text-white" data-story-upload-title>Pubblicazione in corso…</p>
            <p class="mt-1 text-xs text-zinc-400" data-story-upload-subtitle></p>
        </div>
    </div>
</x-layout>
