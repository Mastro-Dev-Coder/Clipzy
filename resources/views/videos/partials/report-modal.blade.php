@auth
    @if (!auth()->user()->is($video->user))
        <div id="report-modal-{{ $video->id }}" data-report-modal
            class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/60 backdrop-blur-sm"
            onclick="if (event.target === this) { this.classList.add('hidden'); this.classList.remove('flex'); }">
            <div
                class="w-full max-w-md rounded-2xl border border-white/[0.1] bg-[#161616]/95 p-6 shadow-2xl backdrop-blur-2xl"
                onclick="event.stopPropagation()">
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-white">{{ __('videos.report_video') }}</h3>
                    <button type="button" data-close-report-modal
                        class="text-zinc-500 transition hover:text-zinc-300">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <form method="POST" action="{{ route('report.store') }}" data-async-form class="space-y-3">
                    @csrf
                    <input type="hidden" name="reportable_type" value="video">
                    <input type="hidden" name="reportable_id" value="{{ $video->id }}">
                    <div>
                        <label class="text-xs font-semibold uppercase tracking-wide text-zinc-400">Motivo</label>
                        <select name="reason" required
                            class="mt-1 w-full rounded-lg border border-white/[0.08] bg-white/[0.04] px-3 py-2.5 text-sm text-zinc-200 focus:border-(--accent)/40 focus:outline-none">
                            <option value="inappropriate">Contenuto inappropriato</option>
                            <option value="harassment">Molestie</option>
                            <option value="hate_speech">Discorso d'odio</option>
                            <option value="violence">Violenza</option>
                            <option value="nudity">Nudità/Contenuto sessuale</option>
                            <option value="spam">Spam</option>
                            <option value="copyright">Violazione copyright</option>
                            <option value="misinformation">Disinformazione</option>
                            <option value="other">Altro</option>
                        </select>
                    </div>
                    <div>
                        <label
                            class="text-xs font-semibold uppercase tracking-wide text-zinc-400">Dettagli
                            (opzionale)</label>
                        <textarea name="message" rows="3"
                            class="mt-1 w-full rounded-lg border border-white/[0.08] bg-white/[0.04] px-3 py-2 text-sm text-zinc-200 placeholder:text-zinc-500 focus:border-(--accent)/40 focus:outline-none"
                            placeholder="Aggiungi dettagli..."></textarea>
                    </div>
                    <div class="flex gap-2 pt-2">
                        <button type="button" data-close-report-modal
                            class="flex-1 rounded-lg border border-white/[0.08] px-4 py-2.5 text-sm font-semibold text-zinc-400 transition-colors hover:bg-white/[0.06]">{{ __('common.cancel') }}</button>
                        <button type="submit"
                            class="flex-1 rounded-lg bg-red-500/15 px-4 py-2.5 text-sm font-bold text-red-400 transition-colors hover:bg-red-500/25 active:scale-[0.98]">Invia
                            segnalazione</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endauth
