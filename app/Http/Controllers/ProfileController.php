<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show(User $user)
    {
        $tab = request('tab', 'videos');
        $viewer = request()->user();

        $videos = match ($tab) {
            'reels' => $user->videos()->published(),
            'saved' => $viewer && $viewer->is($user) ? $user->savedVideos()->published() : $user->videos()->whereRaw('1 = 0'),
            'liked' => $viewer && $viewer->is($user) ? $user->likedVideos()->published() : ($user->liked_videos_public ? $user->likedVideos()->published() : $user->videos()->whereRaw('1 = 0')),
            default => $user->videos()->published(),
        };

        $profileUser = $user->loadCount(['followers', 'following', 'videos']);
        $profileUser->setAttribute(
            'is_following_creator',
            $viewer && ! $viewer->is($user)
                ? $viewer->following()->where('followed_id', $user->id)->exists()
                : false,
        );

        return view('profile.show', [
            'profileUser' => $profileUser,
            'videos' => $videos->with('user')->latest('published_at')->paginate(12),
            'tab' => $tab,
        ]);
    }

    public function edit()
    {
        return view('profile.edit');
    }

    public function update(UpdateProfileRequest $request)
    {
        $user = $request->user();
        $payload = $request->safe()->except(['avatar', 'cover']);
        $payload['liked_videos_public'] = $request->boolean('liked_videos_public');

        if ($request->hasFile('avatar')) {
            if ($user->avatar_path) {
                Storage::disk('public')->delete($user->avatar_path);
            }

            $payload['avatar_path'] = $request->file('avatar')->store('avatars', 'public');
        }

        if ($request->hasFile('cover')) {
            if ($user->cover_path) {
                Storage::disk('public')->delete($user->cover_path);
            }

            $payload['cover_path'] = $request->file('cover')->store('covers', 'public');
        }

        $user->update($payload);

        return redirect()->route('profile.show', $user)->with('success', __('messages.profile_updated'));
    }
}
