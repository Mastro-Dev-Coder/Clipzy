@props(['heading', 'subheading' => null])

<div class="rounded-[2rem] border border-white/10 bg-white/5 p-8">
    <div class="mb-6">
        <h2 class="text-2xl font-semibold text-white">{{ $heading }}</h2>
        @if ($subheading)
            <p class="mt-2 text-sm text-zinc-400">{{ $subheading }}</p>
        @endif
    </div>

    {{ $slot }}
</div>
