@props(['title', 'description' => null])

<div class="space-y-2 text-center">
    <h1 class="text-3xl font-semibold text-white">{{ $title }}</h1>
    @if ($description)
        <p class="text-sm text-zinc-400">{{ $description }}</p>
    @endif
</div>
