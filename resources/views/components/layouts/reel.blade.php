<!DOCTYPE html>
<html lang="{{ str_replace("_", "-", app()->getLocale()) }}" class="theme-dark dark">
@php
    $siteName = \App\Models\AppSetting::get('site_name');
    $siteFavicon = \App\Models\AppSetting::get('site_favicon');
    $theme = \App\Services\ThemeService::colors();
@endphp

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? $siteName }}</title>
    @if ($siteFavicon)
        <link rel="shortcut icon" href="{{ asset('storage/' . $siteFavicon) }}" type="image/x-icon">
    @endif
    <script>
        (function() {
            const saved = localStorage.getItem('theme') || 'dark';
            const isDark = saved === 'dark' || (saved === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
            document.documentElement.classList.toggle('dark', isDark);
            document.documentElement.classList.toggle('theme-dark', isDark);
            document.documentElement.classList.toggle('theme-light', !isDark);
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('components.i18n-js')
    <script>
        window.GIPHY_KEY = '{{ \App\Models\AppSetting::get('giphy_api_key', config('services.giphy.key')) }}';
    </script>
    @livewireStyles
    <style>
        :root {
            --accent: {{ $theme['primary'] }};
            --accent-2: {{ $theme['secondary'] }};
            --accent-rgb: {{ $theme['primary_rgb'] }};
            --accent-2-rgb: {{ $theme['secondary_rgb'] }};
            --accent-grad: linear-gradient(135deg, {{ $theme['primary'] }}, {{ $theme['secondary'] }});
        }

        html,
        body {
            height: 100%;
            overflow: hidden;
        }

        html {
            background: var(--bg-primary);
        }

        body {
            margin: 0;
            background: var(--bg-primary);
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: var(--scrollbar-thumb);
            border-radius: 9999px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: var(--scrollbar-thumb-hover);
        }

        /* Transizione fluida reel: overlay snap */
        .reel-snap-wrapper {
            position: absolute;
            inset: 0;
            z-index: 90;
            overflow: hidden;
            background: var(--bg-primary);
        }

        .reel-snap-old,
        .reel-snap-new {
            position: absolute;
            inset: 0;
            overflow: hidden;
        }
    </style>
    <script>
        var _reelBusy = false;

        function reelNav(url, dir) {
            if (!url || _reelBusy) return;
            _reelBusy = true;

            var contentWrap = document.querySelector('[data-reel-content]');
            if (!contentWrap) { window.location.href = url; return; }

            var sep = url.indexOf('?') === -1 ? '?' : '&';
            var newUrl = url + sep + 'reeldir=' + dir;

            fetch(newUrl, { credentials: 'same-origin' })
                .then(function(r) { return r.text(); })
                .then(function(html) {
                    var doc = new DOMParser().parseFromString(html, 'text/html');
                    var newWrap = doc.querySelector('[data-reel-content]');
                    if (!newWrap) { window.location.href = url; return; }

                    var wrapper = document.createElement('div');
                    wrapper.className = 'reel-snap-wrapper';

                    var oldSnap = document.createElement('div');
                    oldSnap.className = 'reel-snap-old';
                    oldSnap.innerHTML = contentWrap.innerHTML;

                    var newSnap = document.createElement('div');
                    newSnap.className = 'reel-snap-new';
                    newSnap.innerHTML = newWrap.innerHTML;

                    wrapper.appendChild(oldSnap);
                    wrapper.appendChild(newSnap);
                    document.body.appendChild(wrapper);

                    var exitDir = dir === 'next' ? 'up' : 'down';
                    var enterDir = dir === 'next' ? 'up' : 'down';

                    newSnap.style.transform = enterDir === 'up'
                        ? 'translateY(18%) scale(0.96)'
                        : 'translateY(-18%) scale(0.96)';
                    newSnap.style.opacity = '0';
                    newSnap.style.filter = 'blur(4px)';
                    newSnap.style.transition = 'transform 0.42s cubic-bezier(0.05,0.7,0.1,1), opacity 0.42s cubic-bezier(0.05,0.7,0.1,1), filter 0.42s cubic-bezier(0.05,0.7,0.1,1)';

                    oldSnap.style.transition = 'transform 0.36s cubic-bezier(0.4,0,0.2,1), opacity 0.36s cubic-bezier(0.4,0,0.2,1), filter 0.36s cubic-bezier(0.4,0,0.2,1)';

                    requestAnimationFrame(function() {
                        requestAnimationFrame(function() {
                            oldSnap.style.transform = exitDir === 'up'
                                ? 'translateY(-12%) scale(0.96)'
                                : 'translateY(12%) scale(0.96)';
                            oldSnap.style.opacity = '0';
                            oldSnap.style.filter = 'blur(6px)';

                            newSnap.style.transform = 'translateY(0) scale(1)';
                            newSnap.style.opacity = '1';
                            newSnap.style.filter = 'blur(0px)';
                        });
                    });

                    setTimeout(function() {
                        contentWrap.innerHTML = newWrap.innerHTML;
                        wrapper.remove();
                        _reelBusy = false;
                        history.pushState({ reel: true }, '', newUrl);
                    }, 440);
                })
                .catch(function() {
                    window.location.href = url;
                });
        }

        window.addEventListener('popstate', function() {
            if (history.state && history.state.reel) {
                window.location.reload();
            }
        });
    </script>
</head>

<body class="h-screen w-screen select-none overflow-hidden bg-(--bg-primary) text-(--text-primary) antialiased">
    <div class="relative flex h-full w-full items-stretch">

        {{-- SOTTILE LUME AMBIENTALE DI SFONDO --}}
        <div class="pointer-events-none absolute inset-0"
            style="background:
                radial-gradient(1200px 800px at 28% 18%, rgba(254,44,85,0.07), transparent 60%),
                radial-gradient(1000px 700px at 82% 82%, rgba(37,244,238,0.06), transparent 60%),
                radial-gradient(900px 600px at 50% 110%, rgba(168,85,247,0.05), transparent 55%);">
        </div>

        {{-- SFUMATURA SUPERIORE (leggibilità del tasto chiudi) --}}
        <div
            class="pointer-events-none absolute inset-x-0 top-0 z-40 h-24 bg-gradient-to-b from-black/60 to-transparent">
        </div>

        {{-- CHIUDI E TORNA ALLA HOME --}}
        <a href="{{ route('home') }}" aria-label="Chiudi e torna alla home" title="Chiudi e torna alla home"
            class="absolute left-5 top-5 z-50 flex h-11 w-11 items-center justify-center rounded-full border border-(--border-strong) bg-(--bg-overlay) text-(--text-secondary) shadow-[0_8px_30px_rgba(0,0,0,0.45)] backdrop-blur-xl transition-all duration-200 hover:border-(--border-medium) hover:bg-(--bg-hover-strong) hover:text-(--text-primary) active:scale-90">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24">
                <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5">
                    <path d="m14.5 9.5-5 5" />
                    <path d="m9.5 9.5 5 5" opacity=".6" />
                </g>
            </svg>
        </a>

        {{-- CONTENUTO REEL --}}
        <div class="relative z-10 h-full w-full" data-reel-content>
            @yield('content', $slot ?? '')
        </div>
    </div>

    <script>
        document.addEventListener('click', function(e) {
            var btn = e.target.closest('.carousel-prev, .carousel-next, [data-carousel-dot]');
            if (!btn) return;
            var carousel = btn.closest('[data-photo-carousel]');
            if (!carousel) return;
            setTimeout(function() {
                var active = carousel.querySelector('.carousel-slide.opacity-100');
                if (!active) return;
                var img = active.querySelector('img');
                if (!img) return;
                var url = img.getAttribute('src');
                var blurs = carousel.closest('[data-player-stage]').querySelectorAll(
                    '[data-carousel-blur]');
                blurs.forEach(function(el) {
                    el.style.backgroundImage = "url('" + url + "')";
                });
                document.querySelectorAll('[data-ambient-blur]').forEach(function(el) {
                    el.style.backgroundImage = "url('" + url + "')";
                });
            }, 50);
        });
    </script>

    {{-- TOAST DI SISTEMA --}}
    <div id="toast-container"
        class="pointer-events-none fixed right-4 top-4 z-[200] flex flex-col items-end gap-2"></div>

    {{-- FLOATING PLAYER --}}
    <div id="floating-player" data-floating-player
        class="fixed bottom-5 right-5 z-[140] flex-col gap-2"
        style="display:none">
        <a data-floating-link href="#" target="_self" class="group relative block" aria-label="Apri il reel">
            <video data-floating-video playsinline
                class="h-52 w-32 rounded-2xl bg-black object-cover shadow-[0_12px_40px_rgba(0,0,0,0.6)] ring-1 ring-white/20"></video>
            <span data-floating-play-state class="pointer-events-none absolute inset-0 flex items-center justify-center text-white/80 opacity-0 transition-opacity group-hover:opacity-100"><span class="rounded-full bg-black/45 p-2 backdrop-blur-sm">▶</span></span>
            <span
                class="pointer-events-none absolute inset-0 rounded-2xl bg-black/20 opacity-0 transition-opacity group-hover:opacity-100"></span>
        </a>
        <button type="button" data-close-floating-player aria-label="Chiudi floating player"
            class="absolute -right-2 -top-2 flex h-7 w-7 items-center justify-center rounded-full bg-(--bg-tertiary) text-(--text-primary) shadow-lg ring-1 ring-(--border-strong) transition-colors hover:bg-(--bg-hover-strong)">
            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24">
                <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.6">
                    <path d="m6 6 12 12M18 6 6 18" />
                </g>
            </svg>
        </button>
    </div>
    @livewireScripts
</body>

</html>
