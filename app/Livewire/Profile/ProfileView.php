<?php

namespace App\Livewire\Profile;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class ProfileView extends Component
{
    public User $user;
    public $stats = [];
    public $isFollowing = false;

    public function mount(User $user)
    {
        $this->user = $user;
        $this->isFollowing = Auth::check() && Auth::user()->following()->where('followed_id', $user->id)->exists();
        
        $this->stats = [
            'videos_count' => $user->videos()->count(),
            'followers_count' => $user->followers_count ?? 0,
            'following_count' => $user->following_count ?? 0,
            'likes_count' => $user->likedVideos()->count(),
            'total_views' => $user->videos()->sum('views_count') ?? 0,
        ];
    }

    public function toggleFollow()
    {
        $authUser = Auth::user();
        
        if ($this->isFollowing) {
            $authUser->following()->detach($this->user->id);
            $this->user->decrement('followers_count');
            $this->isFollowing = false;
        } else {
            $authUser->following()->attach($this->user->id);
            $this->user->increment('followers_count');
            $this->isFollowing = true;
        }
    }

    public function render()
    {
        return view('livewire.profile.profile-view', [
            'videos' => $this->user->videos()->latest()->limit(9)->get(),
        ]);
    }
}
