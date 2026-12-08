<div class="space-y-6">
    <!-- Cover & Header -->
    <div class="rounded-xl border border-zinc-700/30 bg-zinc-900/50 backdrop-blur-xl overflow-hidden">
        <!-- Cover -->
        @if ($user->cover_url)
            <img src="{{ $user->cover_url }}" alt="Cover" class="w-full h-32 object-cover">
        @else
            <div class="w-full h-32" style="background:var(--accent-grad)"></div>
        @endif

        <!-- Profile Info -->
        <div class="px-6 pb-6">
            <div class="flex items-start gap-4 -mt-12 mb-4">
                <div class="h-24 w-24 rounded-full overflow-hidden border-4 border-zinc-700/30 bg-zinc-800/40 flex items-center justify-center flex-shrink-0">
                    @if ($user->avatar_url)
                        <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="h-full w-full object-cover">
                    @else
                        <span class="text-3xl font-bold text-white">{{ $user->initials() }}</span>
                    @endif
                </div>
                <div class="flex-1">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-2xl font-bold text-zinc-800 dark:text-zinc-100">{{ $user->name }}</h1>
                            <p class="text-sm text-zinc-500 dark:text-zinc-400">@{{ $user->username }}</p>
                        </div>
                        @auth
                            @if (auth()->user()->id !== $user->id)
                                <button wire:click="toggleFollow" type="button" 
                                    class="px-6 py-2 rounded-full font-semibold transition {{ $isFollowing ? 'bg-white/20 hover:bg-white/30 text-white border border-white/30' : 'bg-cyan-500 hover:bg-cyan-600 text-white' }}">
                                    {{ $isFollowing ? __('profile.unfollow') : __('profile.follow') }}
                                </button>
                            @else
                                <a href="{{ route('profile.edit') }}" type="button" 
                                    class="px-6 py-2 rounded-full font-semibold bg-zinc-800/40 hover:bg-zinc-800/30 text-zinc-800 dark:text-zinc-100 transition">
                                    {{ __("profile.edit_short") }}
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>

            <!-- Bio -->
            @if ($user->bio)
                <p class="text-zinc-200 mb-3">{{ $user->bio }}</p>
            @endif

            @if ($user->website_url)
                <a href="{{ $user->website_url }}" target="_blank" class="text-cyan-500 hover:text-cyan-600 text-sm font-semibold">
                    {{ parse_url($user->website_url, PHP_URL_HOST) }}
                </a>
            @endif

            <!-- Stats -->
            <div class="grid grid-cols-4 gap-4 mt-6 pt-6 border-t border-zinc-700/30">
                <div class="text-center">
                    <p class="text-2xl font-bold text-zinc-800 dark:text-zinc-100">{{ number_format($stats['videos_count']) }}</p>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400">{{ __('common.video') }}</p>
                </div>
                <div class="text-center">
                    <p class="text-2xl font-bold text-zinc-800 dark:text-zinc-100">{{ number_format($stats['followers_count']) }}</p>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400">Follower</p>
                </div>
                <div class="text-center">
                    <p class="text-2xl font-bold text-zinc-800 dark:text-zinc-100">{{ number_format($stats['following_count']) }}</p>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400">Seguendo</p>
                </div>
                <div class="text-center">
                    <p class="text-2xl font-bold text-zinc-800 dark:text-zinc-100">{{ number_format($stats['likes_count']) }}</p>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400">Like</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Videos Grid -->
    <div class="rounded-xl border border-zinc-700/30 bg-zinc-900/50 backdrop-blur-xl p-6">
        <h2 class="text-lg font-bold text-zinc-800 dark:text-zinc-100 mb-4">{{ __('common.video') }}</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse ($videos as $video)
                <a href="{{ route('videos.show', $video) }}" class="group relative overflow-hidden rounded-lg">
                    <img src="{{ $video->thumbnail_url }}" alt="{{ $video->title }}" class="w-full aspect-video object-cover group-hover:scale-105 transition duration-300">
                    <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition flex items-end">
                        <div class="w-full p-2 bg-gradient-to-t from-black/80 to-transparent text-white text-sm font-semibold">
                            {{ \Illuminate\Support\Str::limit($video->title, 40) }}
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-full py-8 text-center text-zinc-500">
                    {{ __("profile.no_videos_yet") }}
                </div>
            @endforelse
        </div>
    </div>
</div>
