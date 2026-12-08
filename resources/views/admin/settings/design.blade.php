<x-admin-layout :title="__('admin.design')">
    <div class="mb-8">
        <p class="text-[11px] font-bold tracking-[.26em] uppercase text-amber-600 dark:text-amber-400">{{ __('admin.design') }}</p>
        <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">{{ __('admin.design_subtitle') }}</p>
    </div>

    <form method="POST" action="{{ route('admin.settings.design.update') }}" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-6 backdrop-blur-xl">
            <h3 class="mb-5 flex items-center gap-2 text-sm font-bold text-zinc-800 dark:text-zinc-100">
                <svg class="h-4 w-4 text-amber-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3a9 9 0 100 18 9 9 0 000-18zm0 0v18m-4.5-9h9" />
                </svg>
                {{ __('admin.color_palette') }}
            </h3>
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-zinc-500 dark:text-zinc-400">{{ __('admin.theme_preset') }}</label>
                    <select name="theme_preset" id="theme-preset" class="w-full rounded-xl bg-white dark:bg-zinc-800/40 border border-zinc-300/50 dark:border-zinc-600/30 px-4 py-2.5 text-sm backdrop-blur-xl focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-500/20">
                        @foreach ($themePresets as $key => $preset)
                            <option value="{{ $key }}" {{ $theme['preset'] === $key ? 'selected' : '' }}>{{ $preset['label'] }}</option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-xs text-zinc-400">{{ __('admin.preset_hint') }}</p>
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-zinc-500 dark:text-zinc-400">{{ __('admin.gradient_preview') }}</label>
                    <div id="theme-gradient" class="h-14 w-full rounded-xl ring-1 ring-black/10 dark:ring-white/10 transition-all duration-300" style="background: linear-gradient(135deg, {{ $theme['primary'] }}, {{ $theme['secondary'] }});"></div>
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-zinc-500 dark:text-zinc-400">{{ __('admin.primary_color') }}</label>
                    <div class="flex items-center gap-3 rounded-xl bg-white dark:bg-zinc-800/40 border border-zinc-300/50 dark:border-zinc-600/30 px-3 py-2 backdrop-blur-xl">
                        <input type="color" name="theme_primary" id="theme-primary" value="{{ $theme['primary'] }}" class="h-9 w-12 cursor-pointer rounded-lg border-0 bg-transparent p-0">
                        <span id="theme-primary-hex" class="text-xs font-mono text-zinc-600 dark:text-zinc-300">{{ $theme['primary'] }}</span>
                    </div>
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-zinc-500 dark:text-zinc-400">{{ __('admin.secondary_color') }}</label>
                    <div class="flex items-center gap-3 rounded-xl bg-white dark:bg-zinc-800/40 border border-zinc-300/50 dark:border-zinc-600/30 px-3 py-2 backdrop-blur-xl">
                        <input type="color" name="theme_secondary" id="theme-secondary" value="{{ $theme['secondary'] }}" class="h-9 w-12 cursor-pointer rounded-lg border-0 bg-transparent p-0">
                        <span id="theme-secondary-hex" class="text-xs font-mono text-zinc-600 dark:text-zinc-300">{{ $theme['secondary'] }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-zinc-200/60 dark:border-zinc-700/30 bg-white/80 dark:bg-zinc-900/40 p-6 backdrop-blur-xl">
            <h3 class="mb-5 flex items-center gap-2 text-sm font-bold text-zinc-800 dark:text-zinc-100">
                <svg class="h-4 w-4 text-amber-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A1.5 1.5 0 0021.75 19.5V4.5A1.5 1.5 0 0020.25 3H3.75A1.5 1.5 0 002.25 4.5v15A1.5 1.5 0 003.75 21z" />
                </svg>
                {{ __('admin.live_preview') }}
            </h3>
            <div id="theme-preview" class="space-y-6 rounded-xl border border-zinc-200/60 dark:border-zinc-700/30 bg-zinc-50 dark:bg-zinc-950/50 p-6">
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div class="space-y-3">
                        <p class="text-[11px] font-bold tracking-wider uppercase text-zinc-400">{{ __('admin.buttons_links') }}</p>
                        <button type="button" class="rounded-full px-5 py-2.5 text-sm font-bold text-white transition-all" style="background: var(--acc); box-shadow: 0 8px 20px rgba(var(--acc-rgb), 0.35);">{{ __('admin.create_video') }}</button>
                        <button type="button" class="ml-3 rounded-full border-2 px-5 py-2.5 text-sm font-bold transition-all" style="border-color: var(--acc); color: var(--acc);">{{ __('nav.following') }}</button>
                        <div class="pt-2">
                            <a href="#" class="text-sm font-semibold" style="color: var(--acc);">@mastronzo</a>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <p class="text-[11px] font-bold tracking-wider uppercase text-zinc-400">{{ __('admin.menu_badges') }}</p>
                        <div class="inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium text-white" style="background: rgba(var(--acc-rgb), 0.14);">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" style="color: var(--acc);"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1h3a1 1 0 001-1V10" /></svg>
                            <span>For You</span>
                            <span class="flex items-center gap-1.5">
                                <span class="relative h-2.5 w-2.5">
                                    <span class="absolute inset-0 animate-ping rounded-full opacity-50" style="background: var(--acc);"></span>
                                    <span class="absolute inset-0 rounded-full" style="background: var(--acc);"></span>
                                </span>
                                <span class="min-w-[18px] rounded-full px-1.5 py-0.5 text-center text-[10px] font-bold leading-none text-white" style="background: var(--acc); box-shadow: 0 2px 10px rgba(var(--acc-rgb), 0.45);">3</span>
                            </span>
                        </div>
                        <div class="relative inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-xs font-bold text-white" style="background: var(--acc);">
                            <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2a10 10 0 011.41 19.89v-4.05h2.87l.55-3.14h-3.42V12.5c0-.86.42-1.7 1.77-1.7h1.37V8.12s-1.24-.21-2.43-.21c-2.48 0-4.1 1.5-4.1 4.23v1.63H7.66v3.14h2.93V21.9A10 10 0 0112 2z"/></svg>
                            LIVE
                        </div>
                    </div>
                    <div class="sm:col-span-2 space-y-3">
                        <p class="text-[11px] font-bold tracking-wider uppercase text-zinc-400">{{ __('admin.glow_banner') }}</p>
                        <div class="relative overflow-hidden rounded-xl p-5 text-white" style="background: var(--grad);">
                            <div class="absolute inset-0" style="background: radial-gradient(circle at 20% 20%, rgba(255,255,255,0.25), transparent 45%);"></div>
                            <p class="relative text-sm font-bold">{{ __('admin.featured_banner') }}</p>
                            <p class="relative mt-0.5 text-xs text-white/85">{{ __('admin.featured_banner_hint') }}</p>
                        </div>
                        <div class="h-16 rounded-xl" style="background: radial-gradient(ellipse at top, color-mix(in srgb, var(--acc) 45%, transparent), transparent 70%);"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="rounded-xl bg-amber-600 px-8 py-3 text-sm font-semibold text-white transition-colors hover:bg-amber-700">{{ __('admin.save_design') }}</button>
        </div>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const presetSel = document.getElementById('theme-preset');
            const themePrimary = document.getElementById('theme-primary');
            const themeSecondary = document.getElementById('theme-secondary');
            const primaryHex = document.getElementById('theme-primary-hex');
            const secondaryHex = document.getElementById('theme-secondary-hex');
            const gradient = document.getElementById('theme-gradient');
            const preview = document.getElementById('theme-preview');
            const PRESETS = @json($themePresets);

            function hexToRgb(hex) {
                const m = /^#([0-9a-f]{2})([0-9a-f]{2})([0-9a-f]{2})$/i.exec(hex);
                return m ? parseInt(m[1], 16) + ', ' + parseInt(m[2], 16) + ', ' + parseInt(m[3], 16) : '254, 44, 85';
            }

            function syncTheme() {
                const p = themePrimary.value;
                const s = themeSecondary.value;
                const grad = 'linear-gradient(135deg, ' + p + ', ' + s + ')';
                if (gradient) gradient.style.background = grad;
                if (primaryHex) primaryHex.textContent = p;
                if (secondaryHex) secondaryHex.textContent = s;
                if (preview) {
                    preview.style.setProperty('--acc', p);
                    preview.style.setProperty('--acc-rgb', hexToRgb(p));
                    preview.style.setProperty('--acc-2', s);
                    preview.style.setProperty('--acc-2-rgb', hexToRgb(s));
                    preview.style.setProperty('--grad', grad);
                }
            }

            if (presetSel && themePrimary && themeSecondary) {
                presetSel.addEventListener('change', function() {
                    const pr = PRESETS[presetSel.value];
                    if (pr) {
                        themePrimary.value = pr.primary;
                        themeSecondary.value = pr.secondary;
                        syncTheme();
                    }
                });
                themePrimary.addEventListener('input', syncTheme);
                themeSecondary.addEventListener('input', syncTheme);
                syncTheme();
            }
        });
    </script>
</x-admin-layout>
