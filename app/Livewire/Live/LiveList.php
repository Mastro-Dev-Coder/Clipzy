<?php

namespace App\Livewire\Live;

use App\Models\Live;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class LiveList extends Component
{
    use WithPagination;

    public $search = '';
    public $sortBy = 'started_at';

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $lives = Live::query()
            ->where('status', 'live')
            ->when($this->search, function ($q) {
                $q->where('title', 'like', "%{$this->search}%")
                  ->orWhereHas('user', fn ($q) => $q->where('username', 'like', "%{$this->search}%"));
            })
            ->with('user')
            ->orderBy($this->sortBy, 'desc')
            ->paginate(12);

        return view('livewire.live.live-list', [
            'lives' => $lives,
        ]);
    }
}
