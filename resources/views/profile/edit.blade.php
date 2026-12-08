<x-layout :title="__('profile.edit_title') . ' · ' . \App\Models\AppSetting::get('site_name')">
    @php($user = auth()->user())
    <section class="mx-auto max-w-4xl space-y-5">
        <div class="rounded-[28px] border border-zinc-700/30 bg-zinc-900/50 p-6 shadow-lg backdrop-blur-xl">
            <h1 class="inline-flex items-center gap-2 text-2xl font-semibold text-zinc-100"><x-icon.solar name="pen-2" class="h-6 w-6" />{{ __('profile.edit_title') }}</h1>
            <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">{{ __('profile.edit_subtitle') }}</p>
        </div>

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="rounded-[28px] border border-zinc-700/30 bg-zinc-900/50 p-6 backdrop-blur-xl">
            @csrf
            @method('PUT')

            <div class="grid gap-6 lg:grid-cols-[340px_1fr]">
                <div class="space-y-4">
                    <div class="overflow-hidden rounded-2xl border border-zinc-700/30 bg-zinc-900/40">
                        <div id="cover-preview" class="h-36 w-full bg-cover bg-center" style="background-image:url('{{ $user->cover_url ?: asset('apple-touch-icon.png') }}')"></div>
                        <div class="p-3">
                            <p class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-[0.2em] text-zinc-500 dark:text-zinc-400"><x-icon.solar name="gallery" class="h-3.5 w-3.5" />Cover</p>
                            <input type="file" name="cover" accept="image/*" id="cover-input" class="mt-2 block w-full text-xs text-zinc-700 dark:text-zinc-300">
                        </div>
                    </div>

                    <div class="rounded-2xl border border-zinc-700/30 bg-zinc-900/40 p-4">
                        <div class="mx-auto mb-3 h-24 w-24 overflow-hidden rounded-3xl border-4 border-zinc-700/30 bg-[linear-gradient(135deg,#fb7185,#38bdf8)] text-center text-2xl font-bold leading-[88px] text-zinc-800 dark:text-white" id="avatar-preview-box">
                            @if ($user->avatar_url)
                                <img id="avatar-preview" src="{{ $user->avatar_url }}" alt="Avatar" class="h-full w-full object-cover">
                            @else
                                <span id="avatar-fallback">{{ $user->initials() }}</span>
                                <img id="avatar-preview" src="" alt="Avatar" class="hidden h-full w-full object-cover">
                            @endif
                        </div>
                        <p class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-[0.2em] text-zinc-500 dark:text-zinc-400"><x-icon.solar name="user" class="h-3.5 w-3.5" />Avatar</p>
                        <input type="file" name="avatar" accept="image/*" id="avatar-input" class="mt-2 block w-full text-xs text-zinc-700 dark:text-zinc-300">
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-[0.2em] text-zinc-500 dark:text-zinc-400">Nome</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="mt-1 w-full rounded-xl border border-zinc-600/30 bg-zinc-800/40 px-4 py-2.5 text-sm text-zinc-200">
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-[0.2em] text-zinc-500 dark:text-zinc-400">Username</label>
                            <input type="text" name="username" value="{{ old('username', $user->username) }}" class="mt-1 w-full rounded-xl border border-zinc-600/30 bg-zinc-800/40 px-4 py-2.5 text-sm text-zinc-200">
                        </div>
                    </div>

                    <div>
                        <label class="text-xs font-semibold uppercase tracking-[0.2em] text-zinc-500 dark:text-zinc-400">Bio</label>
                        <textarea name="bio" rows="4" class="mt-1 w-full rounded-xl border border-zinc-600/30 bg-zinc-800/40 px-4 py-2.5 text-sm text-zinc-200">{{ old('bio', $user->bio) }}</textarea>
                    </div>

                    <div>
                        <label class="text-xs font-semibold uppercase tracking-[0.2em] text-zinc-500 dark:text-zinc-400">Website</label>
                        <input type="url" name="website_url" value="{{ old('website_url', $user->website_url) }}" class="mt-1 w-full rounded-xl border border-zinc-600/30 bg-zinc-800/40 px-4 py-2.5 text-sm text-zinc-200">
                    </div>

                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-[0.2em] text-zinc-500 dark:text-zinc-400">Instagram</label>
                            <input type="text" name="social_links[instagram]" value="{{ old('social_links.instagram', $user->social_links['instagram'] ?? '') }}" class="mt-1 w-full rounded-xl border border-zinc-600/30 bg-zinc-800/40 px-4 py-2.5 text-sm text-zinc-200">
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-[0.2em] text-zinc-500 dark:text-zinc-400">YouTube</label>
                            <input type="text" name="social_links[youtube]" value="{{ old('social_links.youtube', $user->social_links['youtube'] ?? '') }}" class="mt-1 w-full rounded-xl border border-zinc-600/30 bg-zinc-800/40 px-4 py-2.5 text-sm text-zinc-200">
                        </div>
                        <div>
                            <label class="text-xs font-semibold uppercase tracking-[0.2em] text-zinc-500 dark:text-zinc-400">TikTok</label>
                            <input type="text" name="social_links[tiktok]" value="{{ old('social_links.tiktok', $user->social_links['tiktok'] ?? '') }}" class="mt-1 w-full rounded-xl border border-zinc-600/30 bg-zinc-800/40 px-4 py-2.5 text-sm text-zinc-200">
                        </div>
                    </div>

                    <label class="flex items-center gap-3 rounded-xl border border-zinc-700/30 bg-zinc-900/40 px-4 py-3 text-sm text-zinc-200">
                        <input type="checkbox" name="liked_videos_public" value="1" @checked(old('liked_videos_public', $user->liked_videos_public)) class="rounded border-zinc-600/30 bg-zinc-800/40">
                        Rendi pubblica la tab liked
                    </label>

                    <div class="flex items-center justify-end gap-3 pt-2">
                        <a href="{{ route('profile.show', $user) }}" class="inline-flex items-center gap-2 rounded-lg border border-zinc-700/30 bg-zinc-800/40 px-4 py-2 text-sm font-semibold text-zinc-200 hover:bg-zinc-800/30"><x-icon.solar name="close-circle" class="h-4 w-4" />{{ __('common.cancel') }}</a>
                        <button class="inline-flex items-center gap-2 rounded-lg bg-pink-500 px-5 py-2.5 text-sm font-semibold text-zinc-800 dark:text-white"><x-icon.solar name="check-circle" class="h-4 w-4" />{{ __('profile.save_profile') }}</button>
                    </div>
                </div>
            </div>
        </form>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const avatarInput = document.getElementById('avatar-input');
            const coverInput = document.getElementById('cover-input');
            const avatarPreview = document.getElementById('avatar-preview');
            const avatarFallback = document.getElementById('avatar-fallback');
            const coverPreview = document.getElementById('cover-preview');

            avatarInput?.addEventListener('change', (event) => {
                const file = event.target.files?.[0];
                if (!file) return;
                const url = URL.createObjectURL(file);
                avatarPreview.src = url;
                avatarPreview.classList.remove('hidden');
                avatarFallback?.classList.add('hidden');
            });

            coverInput?.addEventListener('change', (event) => {
                const file = event.target.files?.[0];
                if (!file) return;
                const url = URL.createObjectURL(file);
                coverPreview.style.backgroundImage = `url('${url}')`;
            });
        });
    </script>
</x-layout>
