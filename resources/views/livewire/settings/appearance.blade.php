<section class="w-full" x-data="{ theme: $wire.entangle('theme'), apply(v) {
        const root = document.documentElement;
        root.classList.toggle('dark', v !== 'light');
        root.classList.toggle('theme-dark', v !== 'light');
        root.classList.toggle('theme-light', v === 'light');
        localStorage.setItem('theme', v);
    } }"
    x-init="$watch('theme', (val) => apply(val))"
    @theme-changed.window="apply($event.detail.theme)">

    @include('partials.settings-heading')

    <div class="rounded-[2rem] border border-(--border-medium) bg-(--bg-card) p-8">
        <h2 class="text-lg font-bold text-(--text-primary)">{{ __('settings.appearance') }}</h2>
        <p class="mt-1 text-sm text-(--text-secondary)">{{ __('settings.appearance_hint') }}</p>

        <div class="mt-6 grid gap-3 sm:grid-cols-2">
            {{-- LIGHT --}}
            <button type="button" wire:click="$set('theme', 'light')"
                class="group relative flex flex-col items-center gap-3 rounded-2xl border-2 p-5 transition-all duration-200"
                :class="theme === 'light'
                    ? 'border-(--accent) bg-(--accent)/10 shadow-lg shadow-(--accent)/10'
                    : 'border-(--bg-card-border) bg-(--bg-hover) hover:border-(--border-strong) hover:bg-(--bg-hover-strong)'">
                <div class="flex h-14 w-14 items-center justify-center rounded-xl transition-colors"
                    :class="theme === 'light' ? 'bg-(--accent)/15 text-(--accent)' : 'bg-(--bg-hover-strong) text-(--text-secondary) group-hover:text-(--text-primary)'">
                    <x-icon.solar name="sun-1" class="h-7 w-7" />
                </div>
                <div class="text-center">
                    <p class="text-sm font-semibold"
                        :class="theme === 'light' ? 'text-(--accent)' : 'text-(--text-primary)'">{{ __('settings.light') }}</p>
                    <p class="mt-0.5 text-xs text-(--text-muted)">{{ __('settings.light_hint') }}</p>
                </div>
                <div x-show="theme === 'light'" x-transition
                    class="absolute right-3 top-3 flex h-5 w-5 items-center justify-center rounded-full bg-(--accent) text-white">
                    <x-icon.solar name="check-read" class="h-3 w-3" />
                </div>
            </button>

            {{-- DARK --}}
            <button type="button" wire:click="$set('theme', 'dark')"
                class="group relative flex flex-col items-center gap-3 rounded-2xl border-2 p-5 transition-all duration-200"
                :class="theme === 'dark'
                    ? 'border-(--accent) bg-(--accent)/10 shadow-lg shadow-(--accent)/10'
                    : 'border-(--bg-card-border) bg-(--bg-hover) hover:border-(--border-strong) hover:bg-(--bg-hover-strong)'">
                <div class="flex h-14 w-14 items-center justify-center rounded-xl transition-colors"
                    :class="theme === 'dark' ? 'bg-(--accent)/15 text-(--accent)' : 'bg-(--bg-hover-strong) text-(--text-secondary) group-hover:text-(--text-primary)'">
                    <x-icon.solar name="moon" class="h-7 w-7" />
                </div>
                <div class="text-center">
                    <p class="text-sm font-semibold"
                        :class="theme === 'dark' ? 'text-(--accent)' : 'text-(--text-primary)'">{{ __('settings.dark') }}</p>
                    <p class="mt-0.5 text-xs text-(--text-muted)">{{ __('settings.dark_hint') }}</p>
                </div>
                <div x-show="theme === 'dark'" x-transition
                    class="absolute right-3 top-3 flex h-5 w-5 items-center justify-center rounded-full bg-(--accent) text-white">
                    <x-icon.solar name="check-read" class="h-3 w-3" />
                </div>
            </button>
        </div>

        <div class="mt-6 rounded-xl border border-(--bg-card-border) bg-(--bg-hover) p-4">
            <div class="flex items-center gap-3">
                <x-icon.solar name="info-circle" class="h-5 w-5 shrink-0 text-(--text-muted)" />
                <p class="text-xs text-(--text-muted)">{{ __('settings.appearance_note') }}</p>
            </div>
        </div>
    </div>
</section>
