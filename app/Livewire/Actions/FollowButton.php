<?php

namespace App\Livewire\Actions;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class FollowButton extends Component
{
    public User $user;

    public function mount(User $user)
    {
        $this->user = $user;
    }

    public function toggleFollow()
    {
        $authUser = Auth::user();

        if ($authUser->following()->where('followed_id', $this->user->id)->exists()) {
            $authUser->following()->detach($this->user->id);
            $this->user->decrement('followers_count');
        } else {
            $authUser->following()->attach($this->user->id);
            $this->user->increment('followers_count');
        }

        $this->dispatch('follow-toggled', userId: $this->user->id);
    }

    public function isFollowing(): bool
    {
        return Auth::check() && Auth::user()->following()->where('followed_id', $this->user->id)->exists();
    }

    public function render()
    {
        return view('livewire.actions.follow-button', [
            'isFollowing' => $this->isFollowing(),
        ]);
    }
}
