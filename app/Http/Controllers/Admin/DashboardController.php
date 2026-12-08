<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Live;
use App\Models\Sound;
use App\Models\CreatorPayout;
use App\Models\User;
use App\Models\Video;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $rangeStart = now()->subDays(6)->startOfDay();

        $totalUsers = User::count();
        $totalVideos = Video::count();
        $totalCreators = User::whereIn('role', ['creator', 'admin'])->count();
        $totalComments = Comment::count();
        $liveNow = Live::query()->live()->count();

        $totalViews = (int) Video::sum('views_count');
        $totalLikes = (int) Video::sum('likes_count');
        $totalEarnings = (float) CreatorPayout::where('status', 'completed')->sum('amount');

        $stats = [
            'total_users' => $totalUsers,
            'total_videos' => $totalVideos,
            'total_creators' => $totalCreators,
            'total_sounds' => Sound::count(),
            'total_comments' => $totalComments,
            'live_now' => $liveNow,
            'total_views' => $totalViews,
            'total_likes' => $totalLikes,
            'total_earnings' => $totalEarnings,
            'pending_payouts' => CreatorPayout::where('status', 'pending')->count(),
            'videos_this_week' => Video::where('created_at', '>=', now()->startOfWeek())->count(),
            'users_this_week' => User::where('created_at', '>=', now()->startOfWeek())->count(),
            'approved_videos' => Video::where('is_approved', true)->count(),
            'pending_videos' => Video::where('is_approved', false)->count(),
            'total_admins' => User::where('role', 'admin')->count(),
            'total_viewer_role' => User::where('role', 'user')->count(),
        ];

        $recentUsers = User::latest()->limit(5)->get();
        $recentVideos = Video::with('user')->latest()->limit(5)->get();
        $pendingPayouts = CreatorPayout::with('user')->where('status', 'pending')->latest()->limit(5)->get();
        $topSounds = Sound::query()->orderByDesc('uses_count')->limit(5)->get();
        $topCreators = User::query()->withCount('followers')->whereIn('role', ['creator', 'admin'])->orderByDesc('followers_count')->limit(5)->get();

        $videosByDay = Video::query()
            ->where('created_at', '>=', $rangeStart)
            ->get()
            ->groupBy(fn (Video $video) => $video->created_at->format('Y-m-d'));

        $usersByDay = User::query()
            ->where('created_at', '>=', $rangeStart)
            ->get()
            ->groupBy(fn (User $user) => $user->created_at->format('Y-m-d'));

        $viewsByDay = Video::query()
            ->selectRaw('DATE(created_at) as day, SUM(views_count) as total_views')
            ->where('created_at', '>=', $rangeStart)
            ->groupBy('day')
            ->pluck('total_views', 'day');

        $chartLabels = collect(range(0, 6))
            ->map(fn ($i) => now()->subDays(6 - $i)->format('d M'));

        $chartVideos = collect(range(0, 6))
            ->map(fn ($i) => $videosByDay->get(now()->subDays(6 - $i)->format('Y-m-d'), collect())->count());

        $chartUsers = collect(range(0, 6))
            ->map(fn ($i) => $usersByDay->get(now()->subDays(6 - $i)->format('Y-m-d'), collect())->count());

        $chartViews = collect(range(0, 6))
            ->map(fn ($i) => (int) $viewsByDay->get(now()->subDays(6 - $i)->format('Y-m-d'), 0));

        $topVideo = Video::query()
            ->with('user')
            ->where('is_approved', true)
            ->orderByDesc('views_count')
            ->limit(1)
            ->first();

        return view('admin.dashboard', compact(
            'stats',
            'recentUsers',
            'recentVideos',
            'pendingPayouts',
            'topSounds',
            'topCreators',
            'chartLabels',
            'chartVideos',
            'chartUsers',
            'chartViews',
            'topVideo'
        ));
    }
}
