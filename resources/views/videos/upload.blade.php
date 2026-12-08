<x-layout :title="'Nuovo Reel · ' . \App\Models\AppSetting::get('site_name')">
    <section class="h-full overflow-y-auto custom-scrollbar">
        <div class="relative mx-auto max-w-[1240px] space-y-6 px-6 py-6">
            <div class="pointer-events-none absolute -top-24 right-4 h-80 w-80 rounded-full opacity-20 blur-3xl"
                style="background: radial-gradient(circle, var(--accent), transparent 65%);"></div>
            <div class="pointer-events-none absolute -bottom-24 -left-24 h-80 w-80 rounded-full opacity-15 blur-3xl"
                style="background: radial-gradient(circle, var(--accent-2), transparent 65%);"></div>

            <div class="relative flex items-center gap-4">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl text-white shadow-lg shadow-(--accent)/25"
                    style="background: var(--accent-grad);">
                    <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="4" width="20" height="16" rx="3" />
                        <path d="m10 9 6 3-6 3Z" />
                    </svg>
                </div>
                <div class="min-w-0">
                    <h1 class="text-2xl font-bold tracking-tight text-white">{{ __('videos.upload_title') }}</h1>
                    <p class="mt-0.5 text-sm text-zinc-400">Scegli un video o delle foto, aggiungi il tuo suono
                        preferito e pubblicalo in pochi secondi.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('videos.store') }}" enctype="multipart/form-data" class="relative space-y-6"
                id="upload-reel-form">
                @csrf
                <input type="hidden" name="is_reel" value="1">

                <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_380px]">
                    <div class="space-y-6">
                        <div
                            class="relative overflow-hidden rounded-3xl border border-white/[0.08] bg-gradient-to-br from-[#1a1a1f]/95 via-[#141417]/95 to-[#101013]/95 p-6 backdrop-blur-xl sm:p-8">
                            <div class="pointer-events-none absolute -right-20 -top-24 h-72 w-72 rounded-full opacity-20 blur-3xl"
                                style="background: radial-gradient(circle, var(--accent), transparent 65%);"></div>
                            <div class="relative">
                            <div class="mb-5 flex items-center gap-3 border-b border-white/[0.06] pb-4">
                                <span
                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-(--accent)/15 text-(--accent)">
                                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="2" y="4" width="20" height="16" rx="3" />
                                        <path d="m10 9 6 3-6 3Z" />
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <h2 class="text-sm font-bold text-white">Contenuto</h2>
                                    <p class="text-[11px] text-zinc-500">Carica un video verticale o un carosello di
                                        foto</p>
                                </div>
                            </div>

                            <input type="hidden" name="media_type" id="media-type-input" value="video">

                            <div class="grid grid-cols-2 gap-3">
                                <button type="button" data-reel-type="video" aria-pressed="true"
                                    class="reel-type-btn is-active">
                                    <span class="reel-type-icon">
                                        <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="2" y="5" width="14" height="14" rx="3" />
                                            <path d="m16 10 6-3v10l-6-3" />
                                        </svg>
                                    </span>
                                    <span class="reel-type-label">
                                        <span class="block text-sm font-bold text-white">{{ __('common.video') }}</span>
                                        <span class="mt-0.5 block text-[11px] leading-tight text-zinc-500">Clip
                                            verticale con audio</span>
                                    </span>
                                    <span
                                        class="reel-type-check ml-auto flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-(--accent) text-white">
                                        <svg viewBox="0 0 24 24" class="h-3 w-3" fill="none" stroke="currentColor"
                                            stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="20 6 9 17 4 12" />
                                        </svg>
                                    </span>
                                </button>
                                <button type="button" data-reel-type="photo" aria-pressed="false"
                                    class="reel-type-btn">
                                    <span class="reel-type-icon">
                                        <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="3" width="18" height="18" rx="3" />
                                            <circle cx="8.5" cy="8.5" r="1.5" />
                                            <path d="m21 15-5-5L5 21" />
                                        </svg>
                                    </span>
                                    <span class="reel-type-label">
                                        <span class="block text-sm font-bold text-white">Foto</span>
                                        <span class="mt-0.5 block text-[11px] leading-tight text-zinc-500">Immagine o
                                            carosello</span>
                                    </span>
                                    <span
                                        class="reel-type-check ml-auto flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-(--accent) text-white">
                                        <svg viewBox="0 0 24 24" class="h-3 w-3" fill="none" stroke="currentColor"
                                            stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="20 6 9 17 4 12" />
                                        </svg>
                                    </span>
                                </button>
                            </div>

                            <div id="reel-upload-video" class="mt-4">
                                <div id="reel-video-dropzone"
                                    class="group relative flex min-h-[240px] cursor-pointer flex-col items-center justify-center overflow-hidden rounded-2xl border-2 border-dashed border-white/[0.12] bg-white/[0.02] px-4 py-8 text-center transition-colors hover:border-(--accent)/50 hover:bg-white/[0.04]">
                                    <div id="reel-video-empty"
                                        class="flex flex-col items-center justify-center text-center">
                                        <span
                                            class="mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-white/[0.05] text-zinc-400 transition-colors group-hover:bg-(--accent)/15 group-hover:text-(--accent)">
                                            <svg viewBox="0 0 24 24" class="h-7 w-7" fill="none" stroke="currentColor"
                                                stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M12 16V4m0 0 4 4m-4-4L8 8" />
                                                <path d="M20 16v2a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-2" />
                                            </svg>
                                        </span>
                                        <p class="text-sm font-semibold text-white">{{ __('videos.drop_here') }}</p>
                                        <p class="mt-1 text-xs text-zinc-500">o clicca per selezionarlo</p>
                                        <p class="mt-2 text-[10px] text-zinc-600">MP4, MOV, WebM · 9:16 consigliato</p>
                                    </div>
                                    <div id="reel-video-preview" class="hidden w-full"></div>
                                </div>
                                <input type="file" name="media" accept=".mp4,.mov,.webm" id="reel-video-input"
                                    class="hidden" required>
                            </div>

                            <div id="reel-upload-photos" class="mt-4 hidden">
                                <label for="photo-upload-input"
                                    class="flex min-h-[240px] cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-white/[0.12] bg-white/[0.02] px-4 py-8 text-center transition-colors hover:border-(--accent)/50 hover:bg-white/[0.04]">
                                    <span
                                        class="mb-3 flex h-14 w-14 items-center justify-center rounded-2xl bg-white/[0.05] text-zinc-400">
                                        <svg viewBox="0 0 24 24" class="h-7 w-7" fill="none" stroke="currentColor"
                                            stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="3" width="18" height="18" rx="3" />
                                            <circle cx="8.5" cy="8.5" r="1.5" />
                                            <path d="m21 15-5-5L5 21" />
                                        </svg>
                                    </span>
                                    <p class="text-sm font-semibold text-white">{{ __('videos.upload_photos') }}</p>
                                    <p class="mt-1 text-xs text-zinc-500">Più di una foto crea un carosello automatico</p>
                                    <p class="mt-2 text-[10px] text-zinc-600">JPEG, PNG, WebP</p>
                                </label>
                                <input type="file" name="media_items[]" multiple
                                    accept="image/jpeg,image/png,image/gif,image/webp" id="photo-upload-input"
                                    class="hidden">
                                <div id="photo-preview-list" class="mt-3 flex flex-wrap gap-2"></div>
                            </div>

                            <div class="my-6 h-px bg-white/[0.06]"></div>

                        <div class="mb-5 flex items-center gap-3 border-b border-white/[0.06] pb-4">
                                <span
                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-(--accent)/15 text-(--accent)">
                                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M4 6h16M4 12h16M4 18h10" />
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <h2 class="text-sm font-bold text-white">Dettagli</h2>
                                    <p class="text-[11px] text-zinc-500">{{ __('videos.meta_section') }}</p>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <label for="upload-title"
                                        class="mb-1.5 flex items-center gap-1.5 text-xs font-semibold text-zinc-300">
                                        <svg viewBox="0 0 24 24" class="h-3.5 w-3.5 text-zinc-500" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M4 7h16M4 12h16M4 17h10" />
                                        </svg>
                                        Titolo
                                    </label>
                                    <input type="text" name="title" id="upload-title" value="{{ old('title') }}"
                                        placeholder="Titolo del reel"
                                        class="w-full rounded-xl border border-white/[0.08] bg-white/[0.04] px-4 py-2.5 text-sm text-white placeholder:text-zinc-500 focus:border-(--accent)/40 focus:outline-none focus:ring-2 focus:ring-(--accent)/15">
                                </div>

                                <div>
                                    <label for="upload-description"
                                        class="mb-1.5 flex items-center gap-1.5 text-xs font-semibold text-zinc-300">
                                        <svg viewBox="0 0 24 24" class="h-3.5 w-3.5 text-zinc-500" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M21 8a3 3 0 0 0-3-3H6a3 3 0 0 0-3 3v8a3 3 0 0 0 3 3h12a3 3 0 0 0 3-3Z" />
                                            <path d="m3 9 6.5 4L16 9" />
                                        </svg>
                                        Descrizione
                                    </label>
                                    <textarea name="description" id="upload-description" rows="4"
                                        placeholder="{{ __("videos.desc_ph") }}"
                                        class="w-full rounded-xl border border-white/[0.08] bg-white/[0.04] px-4 py-2.5 text-sm text-white placeholder:text-zinc-500 focus:border-(--accent)/40 focus:outline-none focus:ring-2 focus:ring-(--accent)/15">{{ old('description') }}</textarea>
                                </div>

                                <div>
                                    <label
                                        class="mb-1.5 flex items-center gap-1.5 text-xs font-semibold text-zinc-300">
                                        <svg viewBox="0 0 24 24" class="h-3.5 w-3.5 text-zinc-500" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M20.59 13.41 13.42 20.6a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.58a2 2 0 0 1 0 2.83Z" />
                                            <path d="M7 7h.01" />
                                        </svg>
                                        Hashtag <span class="font-normal text-zinc-500">(max 6)</span>
                                    </label>
                                    <div
                                        class="rounded-xl border border-white/[0.08] bg-white/[0.04] px-3 py-2 focus-within:border-(--accent)/40">
                                        <div id="tags-chips" class="flex flex-wrap gap-1.5"></div>
                                        <input type="text" id="tags-input"
                                            placeholder="Scrivi e premi Invio..."
                                            class="mt-1 w-full bg-transparent text-sm text-white placeholder:text-zinc-500 focus:outline-none">
                                    </div>
                                    <input type="hidden" name="tags" id="tags-hidden-input" value="{{ old('tags') }}">
                                    <p class="mt-1 text-xs text-zinc-500">Premi Invio o Spazio per aggiungere un tag.</p>
                                </div>

                                <div>
                                    <label for="upload-visibility"
                                        class="mb-1.5 flex items-center gap-1.5 text-xs font-semibold text-zinc-300">
                                        <svg viewBox="0 0 24 24" class="h-3.5 w-3.5 text-zinc-500" fill="none"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                        Visibilità
                                    </label>
                                    <select name="visibility" id="upload-visibility"
                                        class="w-full rounded-xl border border-white/[0.08] bg-[#1c1c1c] px-4 py-2.5 text-sm text-white focus:border-(--accent)/40 focus:outline-none">
                                        <option value="public">Pubblico</option>
                                        <option value="followers">Solo follower</option>
                                        <option value="private">Privato</option>
                                    </select>
                                </div>

                                <label
                                    class="flex items-center gap-3 rounded-xl border border-white/[0.06] bg-white/[0.02] px-4 py-3 text-sm text-zinc-400">
                                    <input type="checkbox" name="monetization_enabled" value="1"
                                        class="rounded border-white/20 bg-white/10 accent-(--accent)">
                                    {{ __("videos.monetize_check") }}
                                </label>
                            </div>
                        </div>
                        </div>
                    </div>
                    <div class="flex flex-col gap-6">
                        <x-sound.selector :sounds="$sounds" :viralSounds="$viralSounds" :trendingSounds="$trendingSounds"
                            :savedSounds="$savedSounds" :savedSoundIds="$savedSoundIds" :recentSounds="$recentSounds" />

                        <input type="hidden" name="sound_stream_url" id="sound-stream-url-input" value="">
                        <input type="hidden" name="original_volume" id="original-volume-input" value="100">
                        <input type="hidden" name="sound_volume" id="sound-volume-input" value="100">

                        <div id="audio-mix-card"
                            class="hidden rounded-2xl border border-white/[0.08] bg-[#1c1c1c] p-4">
                            <div class="mb-3 flex items-center gap-2">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-(--accent)/15">
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 text-(--accent)" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <path d="M11 5 6 9H2v6h4l5 4V5z" />
                                        <path d="M15.54 8.46a5 5 0 0 1 0 7.07" />
                                        <path d="M19.07 4.93a10 10 0 0 1 0 14.14" />
                                    </svg>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-white">Mix audio</p>
                                    <p class="text-[10px] text-zinc-500">Regola il volume di ogni traccia</p>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div>
                                    <div class="mb-1.5 flex items-center justify-between">
                                        <label for="original-volume-range"
                                            class="text-[11px] font-medium text-zinc-400">Audio originale del
                                            video</label>
                                        <span id="original-volume-label"
                                            class="text-[11px] font-semibold text-(--accent)">0%</span>
                                    </div>
                                    <input type="range" id="original-volume-range" min="0" max="100" value="0"
                                        class="w-full accent-(--accent)">
                                </div>

                                <div>
                                    <div class="mb-1.5 flex items-center justify-between">
                                        <label for="sound-volume-range"
                                            class="text-[11px] font-medium text-zinc-400">Suono aggiunto</label>
                                        <span id="sound-volume-label"
                                            class="text-[11px] font-semibold text-(--accent)">100%</span>
                                    </div>
                                    <input type="range" id="sound-volume-range" min="0" max="100" value="100"
                                        class="w-full accent-(--accent)">
                                </div>

                                <p class="text-[10px] leading-relaxed text-zinc-500">{{ __("videos.audio_mix_note") }}</p>
                            </div>
                        </div>

                    <div class="flex flex-col gap-4">
                        <div class="rounded-xl border border-white/[0.06] bg-white/[0.02] px-4 py-3.5">
                            <p class="flex items-center gap-2 text-xs font-semibold text-white">
                                <svg viewBox="0 0 24 24" class="h-4 w-4 text-(--accent)" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="m22 2-7 20-4-9-9-4Z" />
                                    <path d="M22 2 11 13" />
                                </svg>
                                Pubblicazione
                            </p>
                            <ul class="mt-2.5 space-y-1.5 text-[11px] text-zinc-400">
                                <li class="flex items-center gap-2">
                                    <svg viewBox="0 0 24 24" class="h-3 w-3 shrink-0 text-(--accent)" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10" />
                                        <path d="m9 12 2 2 4-4" />
                                    </svg>
                                    Formato verticale 9:16 ottimizzato
                                </li>
                                <li class="flex items-center gap-2">
                                    <svg viewBox="0 0 24 24" class="h-3 w-3 shrink-0 text-(--accent)" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10" />
                                        <path d="m9 12 2 2 4-4" />
                                    </svg>
                                    {{ __("videos.audio_mix_label") }}
                                </li>
                                <li class="flex items-center gap-2">
                                    <svg viewBox="0 0 24 24" class="h-3 w-3 shrink-0 text-(--accent)" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="10" />
                                        <path d="m9 12 2 2 4-4" />
                                    </svg>
                                    Pubblicazione immediata
                                </li>
                            </ul>
                        </div>
                        <button type="submit"
                            class="relative flex w-full items-center justify-center gap-2 overflow-hidden rounded-xl px-8 py-3 text-sm font-bold text-white transition-all hover:opacity-90 active:scale-[0.98]"
                            style="background: var(--accent-grad); box-shadow: 0 10px 34px rgba(var(--accent-rgb), 0.4);">
                            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14m-6-6 6 6-6 6" />
                            </svg>
                            <span class="btn-label">{{ __('videos.upload_process') }}</span>
                        </button>
                    </div>
                    </div>
                </div>
                <audio id="sound-preview-player" preload="none" class="hidden"></audio>
            </form>

            <style>
                .upload-ring-fg {
                    stroke-dasharray: 326.7;
                    stroke-dashoffset: 326.7;
                    transition: stroke-dashoffset 0.25s cubic-bezier(0.4, 0, 0.2, 1);
                }

                .upload-shimmer::after { display: none; }
                .upload-pop, .upload-shake { animation: none; }

                .upload-step.is-active {
                    color: var(--accent);
                    border-color: rgba(var(--accent-rgb), 0.35);
                    background: rgba(var(--accent-rgb), 0.12);
                    box-shadow: 0 4px 14px rgba(var(--accent-rgb), 0.18);
                }

                .upload-step.is-done {
                    color: var(--accent);
                    border-color: rgba(var(--accent-rgb), 0.22);
                    background: rgba(var(--accent-rgb), 0.06);
                }

                .reel-type-btn {
                    position: relative;
                    display: flex;
                    align-items: center;
                    gap: 0.75rem;
                    border-radius: 1rem;
                    border: 1px solid rgba(255, 255, 255, 0.08);
                    background: rgba(255, 255, 255, 0.03);
                    padding: 1rem;
                    text-align: left;
                    transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease, transform 0.15s ease;
                }

                .reel-type-btn:hover {
                    background: rgba(255, 255, 255, 0.06);
                }

                .reel-type-btn.is-active {
                    border-color: rgba(var(--accent-rgb), 0.45);
                    background: rgba(var(--accent-rgb), 0.12);
                    box-shadow: 0 8px 24px rgba(var(--accent-rgb), 0.18);
                }

                .reel-type-icon {
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    height: 2.75rem;
                    width: 2.75rem;
                    flex-shrink: 0;
                    border-radius: 0.75rem;
                    background: rgba(255, 255, 255, 0.06);
                    color: #a1a1aa;
                    transition: color 0.2s ease, background-color 0.2s ease;
                }

                .reel-type-btn.is-active .reel-type-icon {
                    background: rgba(var(--accent-rgb), 0.15);
                    color: var(--accent);
                }

                .reel-type-check {
                    opacity: 0;
                    transform: scale(0.6);
                    transition: opacity 0.2s ease, transform 0.2s ease;
                }

                .reel-type-btn.is-active .reel-type-check {
                    opacity: 1;
                    transform: scale(1);
                }
            </style>

            <div id="upload-loading-overlay"
                class="fixed inset-0 z-[100] hidden items-center justify-center overflow-hidden">
                <div class="absolute inset-0 bg-black/85"></div>

                <div
                    class="relative mx-4 w-full max-w-md overflow-hidden rounded-3xl border border-white/10 bg-[#14171c] p-8 shadow-[0_24px_70px_rgba(0,0,0,0.65)]">

                    <div class="relative mb-7 flex items-center justify-center gap-2">
                        <span data-upload-step="0"
                            class="upload-step flex items-center gap-1.5 rounded-full border border-white/10 bg-white/[0.03] px-3 py-1 text-[11px] font-semibold text-zinc-400 transition-all">
                            <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                <polyline points="17 8 12 3 7 8" />
                                <line x1="12" y1="3" x2="12" y2="15" />
                            </svg>
                            Caricamento
                        </span>
                        <span class="h-px w-4 bg-white/15"></span>
                        <span data-upload-step="1"
                            class="upload-step flex items-center gap-1.5 rounded-full border border-white/10 bg-white/[0.03] px-3 py-1 text-[11px] font-semibold text-zinc-400 transition-all">
                            <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <circle cx="12" cy="12" r="10" />
                                <polyline points="12 6 12 12 16 14" />
                            </svg>
                            Elaborazione
                        </span>
                        <span class="h-px w-4 bg-white/15"></span>
                        <span data-upload-step="2"
                            class="upload-step flex items-center gap-1.5 rounded-full border border-white/10 bg-white/[0.03] px-3 py-1 text-[11px] font-semibold text-zinc-400 transition-all">
                            <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                                <polyline points="22 4 12 14.01 9 11.01" />
                            </svg>
                            Pubblicazione
                        </span>
                    </div>

                    <div class="relative mx-auto mb-6 h-24 w-24">
                        <svg class="h-24 w-24 -rotate-90" viewBox="0 0 120 120">
                            <circle cx="60" cy="60" r="52" fill="none" stroke="rgba(255,255,255,0.08)"
                                stroke-width="7" />
                            <circle id="upload-ring-fg" class="upload-ring-fg" cx="60" cy="60" r="52" fill="none"
                                stroke-width="7" stroke-linecap="round"
                                stroke="url(#upload-grad)" />
                            <defs>
                                <linearGradient id="upload-grad" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="var(--accent)" />
                                    <stop offset="100%" stop-color="var(--accent-2)" />
                                </linearGradient>
                            </defs>
                        </svg>
                        <div id="upload-ring-pct"
                            class="absolute inset-0 flex items-center justify-center text-2xl font-bold tabular-nums text-white transition-opacity duration-300">
                            0%</div>
                        <div id="upload-ring-processing"
                            class="absolute inset-0 hidden items-center justify-center">
                            <div
                                class="h-8 w-8 animate-spin rounded-full border-2 border-white/15 border-t-(--accent)">
                            </div>
                        </div>
                        <svg id="upload-success-icon" viewBox="0 0 120 120"
                            class="absolute inset-0 hidden h-24 w-24 upload-pop">
                            <circle cx="60" cy="60" r="52" fill="rgba(var(--accent-rgb),0.12)" />
                            <circle cx="60" cy="60" r="52" fill="none" stroke="var(--accent)" stroke-width="4" />
                            <path d="M40 62l14 14 26-30" fill="none" stroke="var(--accent)" stroke-width="6"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <svg id="upload-error-icon" viewBox="0 0 120 120"
                            class="absolute inset-0 hidden h-24 w-24 upload-shake">
                            <circle cx="60" cy="60" r="52" fill="rgba(244,63,94,0.12)" />
                            <circle cx="60" cy="60" r="52" fill="none" stroke="#fb7185" stroke-width="4" />
                            <path d="M60 36v28" stroke="#fb7185" stroke-width="6" stroke-linecap="round" />
                            <circle cx="60" cy="80" r="4" fill="#fb7185" />
                        </svg>
                    </div>

                    <h3 id="upload-status-title" class="text-center text-lg font-semibold text-white">Caricamento in
                        corso</h3>
                    <p id="loading-status" class="mt-1 text-center text-sm text-zinc-400">Trasferimento del file in
                        corso...</p>
                    <p id="upload-bytes" class="mt-1 text-center text-[11px] tabular-nums text-zinc-500"></p>

                    <div id="upload-bar-track" class="relative mt-6 h-1.5 w-full overflow-hidden rounded-full bg-white/10">
                        <div id="loading-bar"
                            class="h-full w-full origin-left scale-x-0 rounded-full bg-gradient-to-r from-(--accent) to-(--accent-2) transition-transform duration-200">
                        </div>
                    </div>

                    <div
                        class="mt-3 flex items-center justify-between text-[9px] font-semibold uppercase tracking-[0.18em] text-zinc-600">
                        <span id="upload-bar-label">0%</span>
                        <span>{{ __("videos.dont_close") }}</span>
                    </div>

                    <div id="upload-error-actions" class="mt-6 hidden gap-3">
                        <button type="button" data-upload-retry
                            class="flex-1 rounded-xl px-4 py-2.5 text-sm font-bold text-white transition-all hover:opacity-90 active:scale-[0.98]"
                            style="background: var(--accent-grad); box-shadow: 0 8px 24px rgba(var(--accent-rgb), 0.3);">
                            Riprova
                        </button>
                        <button type="button" data-upload-cancel
                            class="flex-1 rounded-xl border border-white/10 bg-white/[0.04] px-4 py-2.5 text-sm font-semibold text-zinc-300 transition-colors hover:bg-white/[0.08] hover:text-white">
                            Annulla
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
                const typeBtns = document.querySelectorAll('.reel-type-btn');
                const mediaTypeInput = document.getElementById('media-type-input');
                const videoSection = document.getElementById('reel-upload-video');
                const photoSection = document.getElementById('reel-upload-photos');
                const photoUploadInput = document.getElementById('photo-upload-input');
                const photoPreviewList = document.getElementById('photo-preview-list');
                const videoInput = document.getElementById('reel-video-input');
                const videoPreview = document.getElementById('reel-video-preview');
                const videoEmpty = document.getElementById('reel-video-empty');

                typeBtns.forEach(btn => {
                    btn.addEventListener('click', () => {
                        const type = btn.dataset.reelType;
                        typeBtns.forEach(b => {
                            const active = b === btn;
                            b.classList.toggle('is-active', active);
                            b.setAttribute('aria-pressed', active ? 'true' : 'false');
                        });

                        if (type === 'photo') {
                            if (videoInput) {
                                videoInput.value = '';
                                videoInput.required = false;
                            }
                            if (videoPreview) {
                                videoPreview.classList.add('hidden');
                                videoPreview.innerHTML = '';
                            }
                            if (videoEmpty) videoEmpty.classList.remove('hidden');
                            mediaTypeInput.value = 'image';
                            videoSection.classList.add('hidden');
                            photoSection.classList.remove('hidden');
                        } else {
                            if (photoUploadInput) photoUploadInput.value = '';
                            if (photoPreviewList) photoPreviewList.innerHTML = '';
                            mediaTypeInput.value = 'video';
                            videoSection.classList.remove('hidden');
                            if (videoInput) videoInput.required = true;
                            photoSection.classList.add('hidden');
                        }
                    });
                });

                const photoInput = document.getElementById('photo-upload-input');
                const previewList = document.getElementById('photo-preview-list');
                if (photoInput) {
                    photoInput.addEventListener('change', function() {
                        const files = Array.from(this.files);
                        previewList.innerHTML = '';
                        mediaTypeInput.value = files.length > 1 ? 'carousel' : 'image';
                        files.forEach((file, i) => {
                            const reader = new FileReader();
                            const wrapper = document.createElement('div');
                            wrapper.className =
                                'relative h-20 w-20 overflow-hidden rounded-lg border border-white/10';
                            const img = document.createElement('img');
                            img.className = 'h-full w-full object-cover';
                            const label = document.createElement('span');
                            label.className =
                                'absolute bottom-0 left-0 right-0 bg-black/60 text-[10px] text-white text-center py-0.5';
                            label.textContent = (i + 1) + '/' + files.length;
                            wrapper.appendChild(img);
                            wrapper.appendChild(label);
                            previewList.appendChild(wrapper);
                            reader.onload = (ev) => {
                                img.src = ev.target.result;
                            };
                            reader.readAsDataURL(file);
                        });
                    });
                }
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const savedSoundIds = @json($savedSoundIds);
            const soundIdInput = document.getElementById('sound-id-input');
            const soundTitleInput = document.getElementById('sound-title-input');
            const soundStreamInput = document.getElementById('sound-stream-url-input');
            const originalVolumeInput = document.getElementById('original-volume-input');
            const soundVolumeInput = document.getElementById('sound-volume-input');
            const audioMixCard = document.getElementById('audio-mix-card');
            const originalVolumeRange = document.getElementById('original-volume-range');
            const soundVolumeRange = document.getElementById('sound-volume-range');
            const originalVolumeLabel = document.getElementById('original-volume-label');
            const soundVolumeLabel = document.getElementById('sound-volume-label');
            const selectedBadge = document.getElementById('sound-selected-badge');
            const soundSearch = document.getElementById('sound-search');
            const searchContainer = document.getElementById('search-sounds');
            const searchSection = document.getElementById('search-section');
            const soundTabPanels = document.getElementById('sound-tab-panels');
            const useOriginalButton = document.getElementById('sound-use-original');
            const tabBtns = document.querySelectorAll('.sound-tab-btn');
            const audioEl = document.getElementById('sound-preview-player');
            const playerBar = document.getElementById('sound-player-bar');
            const playerTitle = document.getElementById('player-title');
            const playerCreator = document.getElementById('player-creator');
            const playerPlayBtn = document.getElementById('player-play-btn');
            const playerCloseBtn = document.getElementById('player-close-btn');
            const playerProgress = document.getElementById('player-progress');
            const playerCurrent = document.getElementById('player-current');
            const playerDuration = document.getElementById('player-duration');

            const tabIds = ['for-you', 'saved', 'recent'];
            const tabEls = {};
            tabIds.forEach(id => {
                tabEls[id] = document.getElementById('sound-tab-' + id);
            });

            const PREVIEW_MAX = 30;
            let currentPlayingItem = null;

            const fmt = (s) => {
                const m = Math.floor(s / 60);
                const sec = Math.floor(s % 60);
                return m + ':' + String(sec).padStart(2, '0');
            };

            const setOriginal = () => {
                soundIdInput.value = '';
                soundTitleInput.value = '';
                soundStreamInput.value = '';
                selectedBadge.textContent = 'Original sound';
                if (originalVolumeInput) originalVolumeInput.value = '100';
                if (soundVolumeInput) soundVolumeInput.value = '100';
                stopPreview();
                syncMixState();
            };

            const updateVolumeInputs = () => {
                if (originalVolumeRange) {
                    originalVolumeInput.value = originalVolumeRange.value;
                    originalVolumeLabel.textContent = originalVolumeRange.value + '%';
                }
                if (soundVolumeRange) {
                    soundVolumeInput.value = soundVolumeRange.value;
                    soundVolumeLabel.textContent = soundVolumeRange.value + '%';
                }
            };

            const resetVolumeDefaults = () => {
                if (originalVolumeRange) originalVolumeRange.value = '0';
                if (soundVolumeRange) soundVolumeRange.value = '100';
                updateVolumeInputs();
            };

            const syncMixState = () => {
                if (!audioMixCard) return;
                const hasSound = soundIdInput.value !== '' || soundTitleInput.value !== '';
                audioMixCard.classList.toggle('hidden', !hasSound);
            };

            const setSelectedSound = (id, title, streamUrl = '') => {
                soundIdInput.value = id || '';
                soundTitleInput.value = id ? '' : title;
                soundStreamInput.value = streamUrl || '';
                selectedBadge.textContent = title || 'Original sound';
                resetVolumeDefaults();
                syncMixState();
            };

            const getAudioUrl = (item) => {
                return item.dataset.previewUrl || item.dataset.streamUrl || null;
            };

            const removePlayIndicators = () => {
                document.querySelectorAll('.sound-playing').forEach(el => {
                    el.classList.remove('sound-playing');
                    const indicator = el.querySelector('.sound-play-indicator');
                    if (indicator) {
                        indicator.classList.add('hidden');
                        indicator.classList.remove('flex');
                    }
                });
            };

            const stopPreview = () => {
                audioEl.pause();
                audioEl.removeAttribute('src');
                audioEl.load();
                playerBar.classList.add('hidden');
                removePlayIndicators();
                currentPlayingItem = null;
                if (playerPlayBtn) {
                    playerPlayBtn.innerHTML =
                        '<svg viewBox="0 0 24 24" class="ml-0.5 h-4 w-4" fill="currentColor"><polygon points="5,3 19,12 5,21"/></svg>';
                }
            };

            const playPreview = (btn) => {
                const url = getAudioUrl(btn);
                if (!url) return;

                if (currentPlayingItem === btn && !audioEl.paused) {
                    audioEl.pause();
                    playerPlayBtn.innerHTML =
                        '<svg viewBox="0 0 24 24" class="ml-0.5 h-4 w-4" fill="currentColor"><polygon points="5,3 19,12 5,21"/></svg>';
                    return;
                }

                if (currentPlayingItem === btn && audioEl.paused) {
                    audioEl.play();
                    playerPlayBtn.innerHTML =
                        '<svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="3"><rect x="6" y="4" width="4" height="16"/><rect x="14" y="4" width="4" height="16"/></svg>';
                    return;
                }

                stopPreview();
                currentPlayingItem = btn;
                audioEl.src = url;
                audioEl.currentTime = 0;
                audioEl.play();

                const title = btn.dataset.title || 'Unknown';
                const artist = btn.dataset.artist || 'Unknown';

                playerTitle.textContent = title;
                playerCreator.textContent = artist;
                playerBar.classList.remove('hidden');
                playerProgress.style.width = '0%';
                playerCurrent.textContent = '0:00';
                playerDuration.textContent = '0:30';
                playerPlayBtn.innerHTML =
                    '<svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="3"><rect x="6" y="4" width="4" height="16"/><rect x="14" y="4" width="4" height="16"/></svg>';

                btn.classList.add('sound-playing');
                const indicator = btn.querySelector('.sound-play-indicator');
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
                    playerProgress.style.width = pct + '%';
                    playerCurrent.textContent = fmt(t);
                    if (audioEl.currentTime >= PREVIEW_MAX) {
                        audioEl.pause();
                        playerPlayBtn.innerHTML =
                            '<svg viewBox="0 0 24 24" class="ml-0.5 h-4 w-4" fill="currentColor"><polygon points="5,3 19,12 5,21"/></svg>';
                        audioEl.currentTime = 0;
                        playerProgress.style.width = '0%';
                        playerCurrent.textContent = '0:00';
                        removePlayIndicators();
                    }
                });
                audioEl.addEventListener('ended', () => {
                    playerPlayBtn.innerHTML =
                        '<svg viewBox="0 0 24 24" class="ml-0.5 h-4 w-4" fill="currentColor"><polygon points="5,3 19,12 5,21"/></svg>';
                    playerProgress.style.width = '0%';
                    playerCurrent.textContent = '0:00';
                    removePlayIndicators();
                });
            }

            playerPlayBtn?.addEventListener('click', () => {
                if (!audioEl.src) return;
                if (audioEl.paused) {
                    audioEl.play();
                    playerPlayBtn.innerHTML =
                        '<svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="3"><rect x="6" y="4" width="4" height="16"/><rect x="14" y="4" width="4" height="16"/></svg>';
                } else {
                    audioEl.pause();
                    playerPlayBtn.innerHTML =
                        '<svg viewBox="0 0 24 24" class="ml-0.5 h-4 w-4" fill="currentColor"><polygon points="5,3 19,12 5,21"/></svg>';
                }
            });
            playerCloseBtn?.addEventListener('click', stopPreview);

            const initSaveBtns = (root) => {
                root.querySelectorAll('.sound-save-btn').forEach(btn => {
                    if (btn.dataset.saveBound) return;
                    btn.dataset.saveBound = '1';
                    btn.addEventListener('click', async (e) => {
                        e.stopPropagation();
                        const id = btn.dataset.soundId;
                        if (!id) return;
                        const csrf = document.querySelector('input[name="_token"]')?.value;
                        try {
                            const res = await fetch('/sounds/' + id + '/toggle-save', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': csrf,
                                    'X-Requested-With': 'XMLHttpRequest'
                                },
                                body: JSON.stringify({})
                            });
                            if (!res.ok) {
                                if (res.status === 401) {
                                    alert('Devi effettuare il login');
                                }
                                return;
                            }
                            const data = await res.json();
                            const nowSaved = data.saved;
                            btn.dataset.saved = nowSaved ? '1' : '0';
                            const svg = btn.querySelector('svg');
                            if (nowSaved) {
                                btn.classList.remove('text-zinc-500');
                                btn.classList.add('text-(--accent)');
                                svg.setAttribute('fill', 'currentColor');
                            } else {
                                btn.classList.remove('text-(--accent)');
                                btn.classList.add('text-zinc-500');
                                svg.setAttribute('fill', 'none');
                            }
                        } catch (err) {
                            console.error('Save toggle failed', err);
                        }
                    });
                });
            };

            const bindSoundItemClicks = (root = document) => {
                root.querySelectorAll('.sound-item').forEach((item) => {
                    if (item.dataset.bound === '1') return;
                    item.dataset.bound = '1';
                    item.addEventListener('click', () => {
                        const id = item.dataset.soundId;
                        const title = item.dataset.title || item.dataset.artist;
                        setSelectedSound(id, title, item.dataset.streamUrl);
                        const url = getAudioUrl(item);
                        if (url) playPreview(item);
                    });
                });
            };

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
                searchContainer.innerHTML = '';
                if ((!dbItems || !dbItems.length) && (!itunesItems || !itunesItems.length)) {
                    searchContainer.innerHTML =
                        '<p class="py-4 text-center text-xs text-zinc-500 dark:text-zinc-400">{{ __('sounds.none_found') }}</p>';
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
                        <button type="button" class="sound-item group flex w-full items-center gap-3 rounded-xl border border-transparent px-3 py-2.5 text-left transition-colors hover:border-white/10 hover:bg-white/[0.08]" data-sound-id="${sound.id}" data-title="${sound.title}" data-artist="${sound.creator_name || 'Creator'}" data-preview-url="${sound.preview_url || sound.audio_url || ''}">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-white/[0.06]">
                                <svg viewBox="0 0 24 24" class="h-5 w-5 text-zinc-400" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg>
                            </span>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2">
                                    <span class="truncate text-sm font-semibold text-white">${sound.title}</span>
                                    <span class="sound-save-btn ml-auto shrink-0 cursor-pointer rounded p-0.5 transition-colors ${saved ? 'text-(--accent)' : 'text-zinc-500 hover:text-(--accent)'}" data-sound-id="${sound.id}" data-saved="${saved ? '1' : '0'}" role="button" tabindex="0">
                                        <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="${saved ? 'currentColor' : 'none'}" stroke="currentColor" stroke-width="2">
                                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z" />
                                        </svg>
                                    </span>
                                </div>
                                <span class="block truncate text-[11px] text-zinc-500">${sound.creator_name || 'Creator'}</span>
                            </div>
                            <span class="sound-play-indicator invisible group-hover:visible flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-(--accent)/15 text-(--accent)">
                                <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="currentColor"><polygon points="5,3 19,12 5,21"/></svg>
                            </span>
                        </button>`;
                    }).join('');
                }
                searchContainer.innerHTML = html;
                bindSoundItemClicks(searchContainer);
                initSaveBtns(searchContainer);
            };

            if (soundSearch) {
                let searchTimer;
                soundSearch.addEventListener('input', () => {
                    const q = soundSearch.value.trim();
                    clearTimeout(searchTimer);
                    searchTimer = setTimeout(async () => {
                        if (q === '') {
                            if (soundTabPanels) soundTabPanels.classList.remove('hidden');
                            if (searchSection) searchSection.classList.add('hidden');
                            return;
                        }
                        if (soundTabPanels) soundTabPanels.classList.add('hidden');
                        if (searchSection) searchSection.classList.remove('hidden');
                        const dbUrl = new URL('{{ route('sounds.search') }}', window.location.origin);
                        dbUrl.searchParams.set('q', q);
                        const itUrl = new URL('{{ route('music.tracks') }}', window.location.origin);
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
                        } catch (e) {}
                    }, 220);
                });
            }

            tabBtns.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const target = btn.dataset.soundTab;
                    tabBtns.forEach(b => {
                        b.classList.remove('is-active', 'border-(--accent)/40', 'bg-(--accent)/15',
                            'text-(--accent)', 'shadow-sm', 'shadow-(--accent)/10');
                        b.classList.add('border-white/[0.08]', 'bg-white/[0.04]', 'text-zinc-400');
                    });
                    btn.classList.remove('border-white/[0.08]', 'bg-white/[0.04]', 'text-zinc-400');
                    btn.classList.add('is-active', 'border-(--accent)/40', 'bg-(--accent)/15',
                        'text-(--accent)', 'shadow-sm', 'shadow-(--accent)/10');
                    tabIds.forEach(id => {
                        if (tabEls[id]) tabEls[id].classList.toggle('hidden', id !==
                            target);
                    });
                    if (soundSearch) {
                        soundSearch.value = '';
                        searchContainer.innerHTML = '';
                    }
                    if (searchSection) searchSection.classList.add('hidden');
                    if (soundTabPanels) soundTabPanels.classList.remove('hidden');
                });
            });

            useOriginalButton?.addEventListener('click', setOriginal);
            bindSoundItemClicks();
            initSaveBtns(document);

            // === INFINITE SCROLL ITUNES (tab "Per te") ===
            const itunesState = {
                'for-you': { page: 1, loading: false, hasMore: true },
            };

            const loadMoreTracks = async (tab) => {
                const state = itunesState[tab];
                if (state.loading || !state.hasMore) return;
                state.loading = true;

                const container = document.querySelector(`.sound-scroll-container[data-scroll="${tab}"]`);
                if (!container) { state.loading = false; return; }

                const spinner = document.createElement('div');
                spinner.className = 'flex justify-center py-3';
                spinner.innerHTML = '<div class="h-5 w-5 animate-spin rounded-full border-2 border-white/15 border-t-(--accent)"></div>';
                container.appendChild(spinner);

                try {
                    const params = new URLSearchParams({ type: 'trending', page: state.page + 1, limit: 20 });

                    const res = await fetch('{{ route('music.tracks') }}?' + params.toString(), {
                        headers: { Accept: 'application/json' }
                    });
                    if (!res.ok) { state.hasMore = false; return; }
                    const json = await res.json();

                    state.page++;
                    state.hasMore = json.hasMore;

                    const fragment = document.createDocumentFragment();
                    json.data.forEach(track => {
                        const wrapper = document.createElement('div');
                        wrapper.innerHTML = renderItunesTrack(track);
                        fragment.appendChild(wrapper.firstElementChild);
                    });
                    container.appendChild(fragment);
                    bindSoundItemClicks(container);
                } catch (e) {
                    state.hasMore = false;
                } finally {
                    spinner.remove();
                    state.loading = false;
                }
            };

            ['for-you'].forEach(tab => {
                const container = document.querySelector(`.sound-scroll-container[data-scroll="${tab}"]`);
                if (!container) return;
                container.addEventListener('scroll', () => {
                    const threshold = 150;
                    if (container.scrollTop + container.clientHeight >= container.scrollHeight - threshold) {
                        loadMoreTracks(tab);
                    }
                });
            });

            if (!soundIdInput.value) {
                setOriginal();
            }

            originalVolumeRange?.addEventListener('input', updateVolumeInputs);
            soundVolumeRange?.addEventListener('input', updateVolumeInputs);
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // === TAG CHIPS ===
            (() => {
                const tagsInput = document.getElementById('tags-input');
                const chipsContainer = document.getElementById('tags-chips');
                const hiddenInput = document.getElementById('tags-hidden-input');
                if (!tagsInput || !chipsContainer || !hiddenInput) return;
                const maxTags = 6;
                let tags = [];
                const existing = hiddenInput.value;
                if (existing) {
                    tags = existing.split(',').map(t => t.trim()).filter(t => t);
                    renderChips();
                }

                function renderChips() {
                    chipsContainer.innerHTML = '';
                    tags.forEach((tag, i) => {
                        const chip = document.createElement('span');
                        chip.className =
                            'inline-flex items-center gap-1 rounded-lg bg-(--accent)/15 px-2 py-1 text-xs font-medium text-(--accent)';
                        chip.innerHTML = '#' + tag.replace(/^#/, '') +
                            '<button type="button" class="remove-tag ml-0.5 rounded-full p-0.5 text-(--accent)/70 hover:bg-(--accent)/20 hover:text-(--accent)" data-index="' +
                            i +
                            '"><svg viewBox="0 0 24 24" class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="3"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>';
                        chipsContainer.appendChild(chip);
                    });
                    hiddenInput.value = tags.join(',');
                    document.querySelectorAll('.remove-tag').forEach(btn => {
                        btn.addEventListener('click', () => {
                            const idx = parseInt(btn.dataset.index);
                            tags.splice(idx, 1);
                            renderChips();
                            tagsInput.focus();
                        });
                    });
                }
                tagsInput.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        addTag();
                    }
                    if (e.key === 'Backspace' && tagsInput.value === '' && tags.length > 0) {
                        tags.pop();
                        renderChips();
                    }
                });

                function addTag() {
                    let val = tagsInput.value.replace(/^#+/, '').trim();
                    if (!val || tags.length >= maxTags) return;
                    if (val.length > 30) val = val.substring(0, 30);
                    if (!tags.includes(val)) {
                        tags.push(val);
                        renderChips();
                    }
                    tagsInput.value = '';
                }
                tagsInput.addEventListener('blur', addTag);
            })();
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const setupDropzone = (inputId, dropzoneId, emptyId, previewId) => {
                const input = document.getElementById(inputId);
                const dropzone = document.getElementById(dropzoneId);
                const empty = document.getElementById(emptyId);
                const preview = document.getElementById(previewId);
                if (!input || !dropzone || !empty || !preview) return;

                dropzone.addEventListener('click', (e) => {
                    if (e.target.closest('[data-clear-video]')) return;
                    input.click();
                });

                let dragDepth = 0;
                dropzone.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    dropzone.classList.add('border-(--accent)/60', 'bg-white/[0.06]');
                });
                dropzone.addEventListener('dragleave', () => {
                    dragDepth--;
                    if (dragDepth <= 0) {
                        dragDepth = 0;
                        dropzone.classList.remove('border-(--accent)/60', 'bg-white/[0.06]');
                    }
                });
                dropzone.addEventListener('dragenter', () => dragDepth++);
                dropzone.addEventListener('drop', (e) => {
                    e.preventDefault();
                    dragDepth = 0;
                    dropzone.classList.remove('border-(--accent)/60', 'bg-white/[0.06]');
                    if (e.dataTransfer.files && e.dataTransfer.files.length) {
                        input.files = e.dataTransfer.files;
                        input.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                });

                let objectUrl = null;
                const showPreview = (file) => {
                    if (!file || !file.type.startsWith('video/')) return;
                    if (objectUrl) URL.revokeObjectURL(objectUrl);
                    objectUrl = URL.createObjectURL(file);

                    preview.innerHTML = '';
                    preview.classList.remove('hidden');
                    empty.classList.add('hidden');

                    const wrap = document.createElement('div');
                    wrap.className = 'relative w-full overflow-hidden rounded-xl border border-white/10 bg-black';

                    const video = document.createElement('video');
                    video.controls = true;
                    video.playsInline = true;
                    video.preload = 'metadata';
                    video.src = objectUrl;
                    video.className = 'max-h-[260px] w-full bg-black object-contain';

                    const bar = document.createElement('div');
                    bar.className =
                        'flex items-center justify-between gap-2 bg-white/[0.03] px-3 py-2';

                    const name = document.createElement('span');
                    name.className = 'truncate text-xs font-medium text-zinc-300';
                    const mb = (file.size / 1024 / 1024).toFixed(1);
                    name.textContent = file.name + ' · ' + mb + ' MB';

                    const clear = document.createElement('button');
                    clear.type = 'button';
                    clear.dataset.clearVideo = '1';
                    clear.className =
                        'shrink-0 rounded-lg border border-white/10 bg-white/[0.06] px-2.5 py-1 text-[11px] font-semibold text-zinc-300 transition-colors hover:border-red-400/40 hover:text-red-400';
                    clear.textContent = 'Rimuovi';
                    clear.addEventListener('click', (e) => {
                        e.preventDefault();
                        e.stopPropagation();
                        input.value = '';
                        preview.classList.add('hidden');
                        preview.innerHTML = '';
                        empty.classList.remove('hidden');
                        if (objectUrl) {
                            URL.revokeObjectURL(objectUrl);
                            objectUrl = null;
                        }
                    });

                    bar.appendChild(name);
                    bar.appendChild(clear);
                    wrap.appendChild(video);
                    wrap.appendChild(bar);
                    preview.appendChild(wrap);
                };

                input.addEventListener('change', () => {
                    showPreview(input.files && input.files[0]);
                });
            };

            setupDropzone('reel-video-input', 'reel-video-dropzone', 'reel-video-empty', 'reel-video-preview');

            const form = document.getElementById('upload-reel-form');
            if (!form) return;

            const overlay = document.getElementById('upload-loading-overlay');
            const statusEl = document.getElementById('loading-status');
            const titleEl = document.getElementById('upload-status-title');
            const barEl = document.getElementById('loading-bar');
            const barTrack = document.getElementById('upload-bar-track');
            const barLabel = document.getElementById('upload-bar-label');
            const ringEl = document.getElementById('upload-ring-fg');
            const pctEl = document.getElementById('upload-ring-pct');
            const spinnerEl = document.getElementById('upload-ring-processing');
            const bytesEl = document.getElementById('upload-bytes');
            const successIcon = document.getElementById('upload-success-icon');
            const errorIcon = document.getElementById('upload-error-icon');
            const errorActions = document.getElementById('upload-error-actions');
            const retryBtn = document.querySelector('[data-upload-retry]');
            const cancelBtn = document.querySelector('[data-upload-cancel]');
            const stepEls = document.querySelectorAll('[data-upload-step]');
            const RING = 326.7;

            let submitting = false;
            let pendingFormData = null;

            const fmtBytes = (b) => b >= 1048576
                ? (b / 1048576).toFixed(1) + ' MB'
                : Math.max(1, Math.round(b / 1024)) + ' KB';

            const setStep = (n) => {
                stepEls.forEach((el, i) => {
                    el.classList.toggle('is-active', i === n);
                    el.classList.toggle('is-done', i < n);
                });
            };

            const showPhase = (phase, payload = {}) => {
                overlay.classList.remove('hidden');
                overlay.classList.add('flex');

                successIcon.classList.add('hidden');
                errorIcon.classList.add('hidden');
                errorActions.classList.add('hidden');
                spinnerEl.classList.add('hidden');
                spinnerEl.classList.remove('flex');
                pctEl.classList.remove('hidden');
                barTrack.classList.remove('upload-shimmer');

                if (phase === 'upload') {
                    titleEl.textContent = payload.title || 'Caricamento in corso';
                    statusEl.textContent = payload.status || 'Trasferimento del file in corso...';
                    setStep(0);
                } else if (phase === 'processing') {
                    titleEl.textContent = @json(__('videos.processing_title'));
                    statusEl.textContent = @json(__('videos.processing_status'));
                    setStep(1);
                    barEl.style.transform = 'scaleX(1)';
                    barTrack.classList.add('upload-shimmer');
                    barLabel.textContent = payload.label || 'Elaborazione';
                    pctEl.classList.add('hidden');
                    spinnerEl.classList.remove('hidden');
                    spinnerEl.classList.add('flex');
                } else if (phase === 'success') {
                    titleEl.textContent = 'Pubblicato!';
                    statusEl.textContent = payload.status || 'Il tuo reel è pronto.';
                    setStep(2);
                    barEl.style.transform = 'scaleX(1)';
                    barLabel.textContent = '100%';
                    pctEl.classList.add('hidden');
                    successIcon.classList.remove('hidden');
                } else if (phase === 'error') {
                    titleEl.textContent = 'Ops, qualcosa è andato storto';
                    statusEl.textContent = payload.status || 'Riprova tra qualche istante.';
                    barEl.style.transform = 'scaleX(1)';
                    barLabel.textContent = 'Errore';
                    pctEl.classList.add('hidden');
                    spinnerEl.classList.add('hidden');
                    spinnerEl.classList.remove('flex');
                    errorIcon.classList.remove('hidden');
                    errorActions.classList.remove('hidden');
                    errorActions.classList.add('flex');
                }
            };

            const doSubmit = (formData) => {
                const xhr = new XMLHttpRequest();
                xhr.open('POST', form.action, true);
                xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
                xhr.setRequestHeader('Accept', 'application/json');
                xhr.setRequestHeader('X-CSRF-TOKEN',
                    document.querySelector('input[name="_token"]')?.value || '');

                showPhase('upload');

                xhr.upload.onprogress = (ev) => {
                    if (!ev.lengthComputable) return;
                    const pct = Math.max(0, Math.min(99, Math.floor((ev.loaded / ev.total) * 100)));
                    ringEl.style.strokeDashoffset = String(RING * (1 - pct / 100));
                    barEl.style.transform = 'scaleX(' + (pct / 100) + ')';
                    pctEl.textContent = pct + '%';
                    barLabel.textContent = pct + '%';
                    bytesEl.textContent = fmtBytes(ev.loaded) + ' / ' + fmtBytes(ev.total);
                };

                xhr.upload.onload = () => {
                    showPhase('processing', { label: 'Elaborazione' });
                    bytesEl.textContent = '';
                };

                xhr.onload = () => {
                    if (xhr.status >= 200 && xhr.status < 300) {
                        let data = {};
                        try { data = JSON.parse(xhr.responseText); } catch (e) { data = {}; }
                        if (data.redirect) {
                            showPhase('success', { status: data.message || 'Pubblicato con successo.' });
                            setTimeout(() => { window.location.href = data.redirect; }, 1500);
                        } else {
                            showPhase('error', { status: 'Risposta inattesa dal server.' });
                            onErrorEnd();
                        }
                    } else {
                        let message = 'Si è verificato un errore durante il caricamento.';
                        try {
                            const data = JSON.parse(xhr.responseText);
                            if (data.message) message = data.message;
                            if (data.errors) {
                                const first = Object.values(data.errors)[0];
                                if (Array.isArray(first) && first[0]) message = first[0];
                            }
                        } catch (e) {}
                        showPhase('error', { status: message });
                        onErrorEnd();
                    }
                };

                xhr.onerror = () => {
                    showPhase('error', { status: 'Errore di rete. Controlla la connessione e riprova.' });
                    onErrorEnd();
                };

                xhr.send(formData);
            };

            const onErrorEnd = () => {
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('opacity-70', 'pointer-events-none', 'cursor-not-allowed');
                    const label = submitBtn.querySelector('.btn-label');
                    if (label) label.textContent = '{{ __('videos.upload_process') }}';
                }
            };

            retryBtn?.addEventListener('click', () => {
                if (pendingFormData) doSubmit(pendingFormData);
            });

            cancelBtn?.addEventListener('click', () => {
                overlay.classList.add('hidden');
                overlay.classList.remove('flex');
                submitting = false;
                pendingFormData = null;
                onErrorEnd();
            });

            form.addEventListener('submit', (e) => {
                if (submitting) {
                    e.preventDefault();
                    return;
                }

                const anyFile = Array.from(form.querySelectorAll('input[type="file"]'))
                    .some(i => i.files && i.files.length > 0);
                if (!anyFile) return;

                e.preventDefault();
                submitting = true;
                pendingFormData = new FormData(form);

                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.classList.add('opacity-70', 'pointer-events-none', 'cursor-not-allowed');
                    const label = submitBtn.querySelector('.btn-label');
                    if (label) label.textContent = 'Caricamento...';
                }

                doSubmit(pendingFormData);
            });
        });
    </script>
</x-layout>
