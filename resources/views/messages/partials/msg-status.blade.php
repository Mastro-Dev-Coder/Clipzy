<span data-msg-status data-msg-time="{{ $msgTimeIso }}"
    class="msg-status {{ $msgRead ? 'msg-read' : '' }}"
    title="{{ $msgRead && $message->read_at ? 'Visto alle ' . $message->read_at->format('H:i') : ($msgRead ? 'Visto' : 'Inviato') }}">
    <svg class="msg-tick h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
        stroke-linecap="round" stroke-linejoin="round">
        <path d="M18 6 7 17l-5-5" />
        <path class="msg-tick-2" d="m22 10-7.5 7.5L13 16" />
    </svg>
</span>
