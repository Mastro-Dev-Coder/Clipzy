<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\CreatorEarning;
use App\Models\CreatorPayout;
use App\Models\Live;
use App\Models\Sound;
use App\Models\User;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->has('role') && $request->role !== '') {
            $query->where('role', $request->role);
        }

        $users = $query->latest()->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        $user->load(['videos', 'earnings', 'payouts', 'following', 'followers']);

        return view('admin.users.show', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:users,username,'.$user->id],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'role' => ['required', 'in:user,creator,admin'],
            'bio' => ['nullable', 'string', 'max:500'],
            'website_url' => ['nullable', 'url'],
            'monetization_enabled' => ['boolean'],
            'is_banned' => ['boolean'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        unset($validated['avatar']);

        if ($request->hasFile('avatar')) {
            if ($user->avatar_path) {
                Storage::disk('public')->delete($user->avatar_path);
            }

            $validated['avatar_path'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($validated);

        return back()->with('success', __('messages.user_updated'));
    }

    public function reports(Request $request)
    {
        $totalUsers = User::count();
        $totalCreators = User::whereIn('role', ['creator', 'admin'])->count();
        $totalAdmins = User::where('role', 'admin')->count();
        $totalCreatorRole = User::where('role', 'creator')->count();
        $totalUserRole = User::where('role', 'user')->count();
        $totalVideos = Video::count();
        $totalViews = Video::sum('views_count');
        $totalLikes = Video::sum('likes_count');
        $totalComments = Comment::count();
        $totalSounds = Sound::count();
        $totalLiveNow = Live::where('status', 'live')->count();
        $totalEarnings = CreatorPayout::where('status', 'paid')->sum('amount');
        $totalPayouts = CreatorPayout::where('status', 'paid')->count();

        $monthlyReports = [];
        for ($i = 5; $i >= 0; $i--) {
            $start = now()->subMonths($i)->startOfMonth();
            $end = now()->subMonths($i)->endOfMonth();
            $monthlyReports[] = [
                'period' => $start->format('M Y'),
                'users' => User::whereBetween('created_at', [$start, $end])->count(),
                'videos' => Video::whereBetween('created_at', [$start, $end])->count(),
                'views' => Video::whereBetween('created_at', [$start, $end])->sum('views_count'),
                'likes' => Video::whereBetween('created_at', [$start, $end])->sum('likes_count'),
                'comments' => Comment::whereBetween('created_at', [$start, $end])->count(),
                'earnings' => CreatorEarning::whereBetween('created_at', [$start, $end])->sum('amount'),
            ];
        }

        return view('admin.reports.index', compact(
            'totalUsers', 'totalCreators', 'totalAdmins', 'totalCreatorRole', 'totalUserRole',
            'totalVideos', 'totalViews', 'totalLikes', 'totalComments', 'totalSounds',
            'totalLiveNow', 'totalEarnings', 'totalPayouts', 'monthlyReports'
        ));
    }
}
