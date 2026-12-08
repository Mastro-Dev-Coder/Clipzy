<x-layout :title="'@' . $profileUser->username . ' · ' . \App\Models\AppSetting::get('site_name')">
    <section class="h-full overflow-y-auto custom-scrollbar px-6 py-6 space-y-6">
        <div class="overflow-hidden rounded-2xl border border-white/[0.08] bg-[#1a1a1a]/80 backdrop-blur-xl">
            <div class="h-48 bg-cover bg-center" style="background-image: linear-gradient(180deg, rgba(0,0,0,0.08), rgba(0,0,0,0.6)), url('{{ $profileUser->cover_url ?: asset('apple-touch-icon.png') }}')"></div>
            <div class="p-6 lg:p-8">
                <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
                    <div class="flex items-start gap-4">
                        <div data-story-avatar="{{ $profileUser->id }}" class="-mt-16 flex h-24 w-24 items-center justify-center overflow-hidden rounded-2xl border-4 border-[#0f0f0f] bg-gradient-to-br from-rose-400 to-cyan-400 text-2xl font-bold text-white shadow-2xl">
                            @if ($profileUser->avatar_url)
                                <img src="{{ $profileUser->avatar_url }}" alt="Avatar" class="h-full w-full object-cover">
                            @else
                                {{ $profileUser->initials() }}
                            @endif
                        </div>
                        <div>
                            <h1 class="text-3xl font-semibold text-white">{{ '@' . $profileUser->username }}</h1>
                            <p class="mt-1 text-sm text-zinc-400">{{ $profileUser->name }}</p>
                            <p class="mt-3 max-w-2xl text-sm text-zinc-300">{{ $profileUser->bio ?: 'Nessuna bio impostata.' }}</p>
                            <div class="mt-3 flex flex-wrap gap-2 text-xs">
                                <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-4 py-2 text-zinc-300">
                                    <svg class="h-3.5 w-3.5 text-zinc-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                    <span data-followers-count>{{ $profileUser->followers_count }}</span> follower
                                </span>
                                <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-4 py-2 text-zinc-300">
                                    <svg class="h-3.5 w-3.5 text-zinc-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z"/></svg>
                                    {{ number_format($profileUser->following_count) }} following
                                </span>
                                <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-4 py-2 text-zinc-300">
                                    <svg class="h-3.5 w-3.5 text-zinc-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5l4.72-4.72a.75.75 0 011.28.53v11.38a.75.75 0 01-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25h-9A2.25 2.25 0 002.25 7.5v9a2.25 2.25 0 002.25 2.25z"/></svg>
                                    {{ number_format($profileUser->videos_count) }} video
                                </span>
                            </div>
                        </div>
                    </div>
                    @auth
                        @if (auth()->id() === $profileUser->id)
                            <a href="{{ route('profile.edit') }}" class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-5 py-3 text-sm font-semibold text-white hover:bg-white/10 transition">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/></svg>
                                {{ __("profile.edit_btn") }}
                            </a>
                        @else
                            <div class="flex items-center gap-2">
                                <form method="POST" action="{{ route('follow.toggle', $profileUser) }}" data-async-form
                                    data-follow-label-target="#profile-follow-label"
                                    data-count-target="[data-followers-count]"
                                    data-follow-off="bg-(--accent) hover:opacity-90 shadow-lg shadow-(--accent)/30"
                                    data-follow-on="bg-white/10 hover:bg-white/[0.15]">@csrf
                                    <button type="submit"
                                        class="inline-flex items-center gap-2 rounded-full px-5 py-3 text-sm font-semibold text-white transition {{ $profileUser->is_following_creator ? 'bg-white/10 hover:bg-white/[0.15]' : 'bg-(--accent) hover:opacity-90 shadow-lg shadow-(--accent)/30' }}">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM4 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 0110.374 21c-2.331 0-4.512-.645-6.374-1.766z"/></svg>
                                        <span id="profile-follow-label">{{ $profileUser->is_following_creator ? 'Following' : 'Subscribe' }}</span>
                                    </button>
                                </form>
                                <button type="button" onclick="document.getElementById('report-user-modal').classList.remove('hidden')"
                                    class="inline-flex items-center justify-center rounded-full border border-white/10 bg-white/5 p-3 text-zinc-400 hover:text-red-400 hover:border-red-400/30 transition-colors">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3v1.5M3 21v-6m0 0l2.77-.693a9 9 0 016.208.682l.108.054a9 9 0 006.086.71l3.114-.732a48.524 48.524 0 01-.005-10.499l-3.11.732a9 9 0 01-6.085-.711l-.108-.054a9 9 0 00-6.208-.682L3 4.5M3 15V4.5"/></svg>
                                </button>
                            </div>
                        @endif
                    @endauth
                </div>
            </div>
        </div>

        <div class="flex flex-wrap gap-2 text-sm">
            <a href="{{ route('profile.show', $profileUser) }}" class="inline-flex items-center gap-2 rounded-full px-4 py-2 {{ $tab === 'videos' || $tab === 'reels' ? 'bg-white/10 text-white border border-white/20' : 'border border-white/10 bg-white/5 text-zinc-400 hover:bg-white/10 hover:text-white' }}">
                <x-icon.solar name="video-frame" class="h-4 w-4" />
                <span>{{ __('common.video') }}</span>
            </a>
            @auth
                @if (auth()->id() === $profileUser->id)
                    <a href="{{ route('profile.show', ['user' => $profileUser, 'tab' => 'saved']) }}" class="inline-flex items-center gap-2 rounded-full px-4 py-2 {{ $tab === 'saved' ? 'bg-white/10 text-white border border-white/20' : 'border border-white/10 bg-white/5 text-zinc-400 hover:bg-white/10 hover:text-white' }}">
                        <x-icon.solar name="bookmark" class="h-4 w-4" />Salvati
                    </a>
                    <a href="{{ route('profile.show', ['user' => $profileUser, 'tab' => 'liked']) }}" class="inline-flex items-center gap-2 rounded-full px-4 py-2 {{ $tab === 'liked' ? 'bg-white/10 text-white border border-white/20' : 'border border-white/10 bg-white/5 text-zinc-400 hover:bg-white/10 hover:text-white' }}">
                        <x-icon.solar name="heart" class="h-4 w-4" />Liked
                    </a>
                @endif
            @endauth
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @forelse ($videos as $video)
                @if ($video->is_reel)
                    @include('videos.partials.reel-card', ['video' => $video])
                @else
                    @include('videos.partials.grid-card', ['video' => $video])
                @endif
            @empty
                <div class="col-span-full rounded-2xl border border-white/10 bg-white/5 p-8 text-center text-zinc-500">{{ __('profile.section_none') }}</div>
            @endforelse
        </div>

        {{ $videos->links() }}
    </section>

    @auth
        @if (auth()->id() !== $profileUser->id)
            <div id="report-user-modal" class="fixed inset-0 z-[100] hidden flex items-center justify-center bg-black/60 backdrop-blur-sm" onclick="if (event.target === this) this.classList.add('hidden')">
                <div class="w-full max-w-md rounded-2xl border border-white/10 bg-[#1a1a1a]/95 p-6 shadow-2xl backdrop-blur-xl" onclick="event.stopPropagation()">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-bold text-white">Segnala <span class="bold">{{ $profileUser->username }}</span>
                            </h3>
                        <button type="button" onclick="this.closest('#report-user-modal').classList.add('hidden')" class="text-zinc-500 hover:text-white transition-colors">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                    <form method="POST" action="{{ route('report.store') }}" class="space-y-3">
                        @csrf
                        <input type="hidden" name="reportable_type" value="user">
                        <input type="hidden" name="reportable_id" value="{{ $profileUser->id }}">
                        <div>
                            <label class="text-xs font-semibold text-zinc-400 uppercase tracking-wide">Motivo</label>
                            <select name="reason" required
                                class="mt-1 w-full rounded-lg border border-white/10 bg-white/5 px-3 py-2.5 text-sm text-white focus:border-rose-500/40 focus:outline-none focus:ring-1 focus:ring-rose-500/20">
                                <option value="harassment">Molestie</option>
                                <option value="hate_speech">Discorso d'odio</option>
                                <option value="inappropriate">Contenuto inappropriato</option>
                                <option value="spam">{{ __("profile.report_spam") }}</option>
                                <option value="violence">Violenza</option>
                                <option value="other">Altro</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-xs font-semibold text-zinc-400 uppercase tracking-wide">Dettagli (opzionale)</label>
                            <textarea name="message" rows="3"
                                class="mt-1 w-full rounded-lg border border-white/10 bg-white/5 px-3 py-2 text-sm text-white placeholder:text-zinc-500 focus:border-rose-500/40 focus:outline-none focus:ring-1 focus:ring-rose-500/20"
                                placeholder="Aggiungi dettagli..."></textarea>
                        </div>
                        <div class="flex gap-2 pt-2">
                            <button type="button" onclick="this.closest('#report-user-modal').classList.add('hidden')"
                                class="flex-1 rounded-lg border border-white/10 px-4 py-2.5 text-sm font-semibold text-zinc-400 hover:bg-white/5 transition-colors">
                                Annulla
                            </button>
                            <button type="submit"
                                class="flex-1 rounded-lg bg-rose-500/15 px-4 py-2.5 text-sm font-bold text-rose-400 hover:bg-rose-500/25 transition-colors active:scale-[0.98]">
                                Invia segnalazione
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    @endauth
</x-layout>
