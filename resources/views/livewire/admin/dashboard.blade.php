<div class="space-y-6">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-zinc-800 dark:text-zinc-100">Admin Dashboard</h1>
        <p class="text-zinc-500 dark:text-zinc-400">Benvenuto nel pannello di amministrazione</p>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <div class="rounded-lg border border-zinc-700/30 bg-zinc-900/50 backdrop-blur-xl p-4">
            <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Utenti Totali</p>
            <p class="text-3xl font-bold text-zinc-800 dark:text-zinc-100 mt-2">{{ number_format($stats['total_users']) }}</p>
            <p class="text-xs text-zinc-500 mt-2">{{ number_format($stats['total_creators']) }} creator</p>
        </div>

        <div class="rounded-lg border border-zinc-700/30 bg-zinc-900/50 backdrop-blur-xl p-4">
            <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Video Pubblicati</p>
            <p class="text-3xl font-bold text-zinc-800 dark:text-zinc-100 mt-2">{{ number_format($stats['published_videos']) }}</p>
            <p class="text-xs text-orange-500 mt-2">{{ number_format($stats['pending_videos']) }} in attesa</p>
        </div>

        <div class="rounded-lg border border-zinc-700/30 bg-zinc-900/50 backdrop-blur-xl p-4">
            <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Engagement</p>
            <p class="text-3xl font-bold text-zinc-800 dark:text-zinc-100 mt-2">{{ number_format($stats['total_likes']) }}</p>
            <p class="text-xs text-zinc-500 mt-2">{{ number_format($stats['total_comments']) }} commenti</p>
        </div>

        <div class="rounded-lg border border-zinc-700/30 bg-zinc-900/50 backdrop-blur-xl p-4">
            <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Live Attive</p>
            <p class="text-3xl font-bold text-zinc-800 dark:text-zinc-100 mt-2">{{ $stats['active_lives'] }}</p>
            <p class="text-xs text-cyan-500 mt-2">Ora</p>
        </div>

        <div class="rounded-lg border border-zinc-700/30 bg-zinc-900/50 backdrop-blur-xl p-4">
            <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Guadagni Totali</p>
            <p class="text-3xl font-bold text-zinc-800 dark:text-zinc-100 mt-2">€ {{ number_format($stats['total_earnings'], 2) }}</p>
        </div>

        <div class="rounded-lg border border-zinc-700/30 bg-zinc-900/50 backdrop-blur-xl p-4">
            <p class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Questo Mese</p>
            <p class="text-3xl font-bold text-zinc-800 dark:text-zinc-100 mt-2">€ {{ number_format($stats['this_month_earnings'], 2) }}</p>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Pending Approvals -->
        <div class="lg:col-span-2 rounded-lg border border-zinc-700/30 bg-zinc-900/50 backdrop-blur-xl p-6">
            <h2 class="text-lg font-bold text-zinc-800 dark:text-zinc-100 mb-4">Video in Attesa di Approvazione</h2>
            <div class="space-y-3">
                @forelse ($pending_approvals as $video)
                    <div class="flex gap-3 p-3 rounded-lg border border-zinc-700/30 hover:bg-zinc-800/40">
                        <img src="{{ $video->thumbnail_url }}" alt="{{ $video->title }}" class="h-12 w-12 rounded object-cover flex-shrink-0">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-zinc-800 dark:text-zinc-100 line-clamp-1">{{ $video->title }}</p>
                            <p class="text-xs text-zinc-500">{{ $video->user->username }} • {{ $video->created_at->diffForHumans() }}</p>
                        </div>
                        <div class="flex gap-1 flex-shrink-0">
                            <button type="button" class="px-2 py-1 text-xs rounded bg-green-500 text-white hover:bg-green-600">
                                Approva
                            </button>
                            <button type="button" class="px-2 py-1 text-xs rounded bg-red-500 text-white hover:bg-red-600">
                                Rifiuta
                            </button>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-zinc-500">Nessun video in attesa</p>
                @endforelse
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Recent Users -->
            <div class="rounded-lg border border-zinc-700/30 bg-zinc-900/50 backdrop-blur-xl p-6">
                <h2 class="text-lg font-bold text-zinc-800 dark:text-zinc-100 mb-4">Ultimi Utenti</h2>
                <div class="space-y-3">
                    @foreach ($recent_users as $user)
                        <a href="{{ route('profile.show', $user) }}" class="flex gap-3 p-2 rounded-lg hover:bg-zinc-800/40">
                            <div class="h-8 w-8 rounded-full overflow-hidden flex-shrink-0 bg-gradient-to-br from-cyan-400 to-rose-500 flex items-center justify-center text-[10px] font-bold text-white">
                                @if ($user->avatar_url)
                                    <img src="{{ $user->avatar_url }}" alt="" class="h-full w-full object-cover">
                                @else
                                    {{ $user->initials() }}
                                @endif
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-semibold text-zinc-800 dark:text-zinc-100 line-clamp-1">{{ $user->name }}</p>
                                <p class="text-xs text-zinc-500">@{{ $user->username }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="rounded-lg border border-zinc-700/30 bg-zinc-900/50 backdrop-blur-xl p-6">
                <h2 class="text-lg font-bold text-zinc-800 dark:text-zinc-100 mb-4">Azioni Rapide</h2>
                <div class="space-y-2">
                    <a href="{{ route('admin.users') }}" class="block px-4 py-2 rounded-lg bg-cyan-500 text-white hover:bg-cyan-600 text-sm font-semibold text-center transition">
                        Gestisci Utenti
                    </a>
                    <a href="{{ route('admin.videos') }}" class="block px-4 py-2 rounded-lg bg-rose-500 text-white hover:bg-rose-600 text-sm font-semibold text-center transition">
                        Gestisci Video
                    </a>
                    <a href="{{ route('admin.settings') }}" class="block px-4 py-2 rounded-lg bg-purple-500 text-white hover:bg-purple-600 text-sm font-semibold text-center transition">
                        Impostazioni
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
