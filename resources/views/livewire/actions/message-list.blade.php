<div class="space-y-2">
    @forelse ($messages as $msg)
        <a href="#" wire:click.prevent="markAsRead({{ $msg['id'] }})" 
            class="block rounded-lg px-2 py-2 hover:bg-white/10 transition {{ !$msg['is_read'] ? 'bg-white/5' : '' }}">
            <p class="text-xs font-semibold">{{ $msg['sender']['username'] ?? $msg['recipient']['username'] }}</p>
            <p class="truncate text-xs text-zinc-700 dark:text-zinc-300">{{ \Illuminate\Support\Str::limit($msg['body'], 70) }}</p>
            <p class="text-[10px] text-zinc-500 mt-1">{{ $msg['created_at'] }}</p>
        </a>
    @empty
        <p class="text-sm text-zinc-500 dark:text-zinc-400 p-2">{{ __('chat.none') }}</p>
    @endforelse
</div>
