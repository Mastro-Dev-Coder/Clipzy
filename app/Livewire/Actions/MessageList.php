<?php

namespace App\Livewire\Actions;

use App\Models\Message;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class MessageList extends Component
{
    public $messages = [];

    public function mount()
    {
        $this->loadMessages();
    }

    public function loadMessages()
    {
        $authUser = Auth::user();
        
        $this->messages = Message::query()
            ->where(function ($q) use ($authUser) {
                $q->where('sender_id', $authUser->id)
                  ->orWhere('recipient_id', $authUser->id);
            })
            ->with(['sender', 'recipient'])
            ->latest()
            ->limit(20)
            ->get()
            ->toArray();
    }

    public function markAsRead($messageId)
    {
        $message = Message::findOrFail($messageId);
        
        if ($message->recipient_id === Auth::id()) {
            $message->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
        }
    }

    public function render()
    {
        return view('livewire.actions.message-list');
    }
}
