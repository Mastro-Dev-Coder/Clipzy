<?php

namespace App\Livewire\Admin;

use App\Models\User;
use App\Models\Video;
use App\Models\Comment;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Dashboard extends Component
{
    public function mount()
    {
        if (!Auth::user()?->is_admin) {
            abort(403);
        }
    }

    public function getStats()
    {
        return [
            'total_users' => User::count(),
            'total_creators' => User::whereIn('role', ['creator', 'admin'])->count(),
            'total_videos' => Video::count(),
            'published_videos' => Video::where('status', 'published')->where('is_approved', true)->count(),
            'pending_videos' => Video::where('status', 'published')->where('is_approved', false)->count(),
            'total_comments' => Comment::count(),
            'total_likes' => DB::table('video_likes')->count(),
            'total_earnings' => DB::table('creator_earnings')->sum('amount'),
            'this_month_earnings' => DB::table('creator_earnings')
                ->where('created_at', '>=', now()->startOfMonth())
                ->sum('amount'),
            'active_lives' => DB::table('lives')->where('status', 'live')->count(),
        ];
    }

    public function render()
    {
        return view('livewire.admin.dashboard', [
            'stats' => $this->getStats(),
            'recent_users' => User::latest()->limit(5)->get(),
            'recent_videos' => Video::latest()->limit(5)->get(),
            'pending_approvals' => Video::where('status', 'published')
                ->where('is_approved', false)
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }
}
