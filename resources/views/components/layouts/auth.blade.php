<!DOCTYPE html>
<html lang="{{ str_replace("_", "-", app()->getLocale()) }}" class="theme-dark dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title . " - " . \App\Models\AppSetting::get('site_name') }}</title>
    <link rel="shortcut icon" href="{{ asset('storage/' . \App\Models\AppSetting::get('site_favicon')) }}"
        type="image/x-icon">
    <script>
        (function() {
            const saved = localStorage.getItem('theme') || 'dark';
            const root = document.documentElement;
            root.classList.toggle('dark', saved === 'dark');
            root.classList.toggle('theme-dark', saved === 'dark');
            root.classList.toggle('theme-light', saved !== 'dark');
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-zinc-50 text-zinc-900 dark:bg-zinc-950 dark:text-zinc-100">
    <div
        class="pointer-events-none fixed inset-0 bg-[radial-gradient(circle_at_top,_rgba(56,189,248,0.16),_transparent_28%),radial-gradient(circle_at_bottom_right,_rgba(251,191,36,0.10),_transparent_24%)] dark:bg-[radial-gradient(circle_at_top,_rgba(56,189,248,0.16),_transparent_28%),radial-gradient(circle_at_bottom_right,_rgba(251,191,36,0.10),_transparent_24%)]">
    </div>

    <div class="relative flex min-h-screen items-center justify-center px-4 py-12">
        <div class="w-full max-w-md">
            <div class="text-center mb-8">
                <a href="{{ route('home') }}"
                    class="inline-flex items-center gap-3 text-xl font-semibold tracking-[0.2em] text-zinc-800 dark:text-white uppercase">
                    Clipzy
                </a>
            </div>

            <div
                class="rounded-2xl border border-zinc-200/60 bg-white/70 p-8 backdrop-blur dark:border-white/10 dark:bg-zinc-900/50">
                {{ $slot }}
            </div>
        </div>
    </div>
</body>

</html>
