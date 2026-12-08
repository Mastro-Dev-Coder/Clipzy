@props([
    'target' => '',
    'active' => false,
])

<button type="button"
    class="sound-tab-btn rounded-full border px-3 py-1.5 text-[11px] font-bold whitespace-nowrap transition-all {{ $active ? 'border-(--accent)/40 bg-(--accent)/15 text-(--accent) shadow-sm shadow-(--accent)/10' : 'border-white/[0.08] bg-white/[0.04] text-zinc-400 hover:bg-white/[0.08] hover:text-zinc-200' }}"
    data-sound-tab="{{ $target }}">
    {{ $slot }}
</button>
