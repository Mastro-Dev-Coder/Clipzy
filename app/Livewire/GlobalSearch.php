<?php

namespace App\Livewire;

use App\Models\Sound;
use App\Models\User;
use App\Models\Video;
use Livewire\Component;

class GlobalSearch extends Component
{
    public $query = '';

    public $results = [];

    public $activeTab = 'videos';

    public function updatedQuery()
    {
        if (strlen($this->query) < 2) {
            $this->results = [];

            return;
        }

        $this->search();
    }

    public function search()
    {
        if (strlen($this->query) < 2) {
            return;
        }

        $query = $this->query;

        $this->results = [
            'videos' => Video::query()
                ->where('status', 'published')
                ->where('is_approved', true)
                ->where(function ($q) use ($query) {
                    $q->where('title', 'like', "%{$query}%")
                        ->orWhere('description', 'like', "%{$query}%");
                })
                ->with('user')
                ->limit(8)
                ->get(),

            'creators' => User::query()
                ->where(function ($q) use ($query) {
                    $q->where('username', 'like', "%{$query}%")
                        ->orWhere('name', 'like', "%{$query}%");
                })
                ->whereIn('role', ['creator', 'admin'])
                ->limit(6)
                ->get(),

            'sounds' => Sound::query()
                ->where('title', 'like', "%{$query}%")
                ->limit(6)
                ->get(),
        ];
    }

    public function render()
    {
        return view('livewire.global-search');
    }
}
