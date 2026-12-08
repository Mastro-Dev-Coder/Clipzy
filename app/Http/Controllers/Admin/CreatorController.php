<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CreatorController extends Controller
{
    public function index()
    {
        $creators = User::query()
            ->withCount(['videos', 'followers'])
            ->whereIn('role', ['creator', 'admin'])
            ->latest()
            ->paginate(25);

        return view('admin.creators.index', compact('creators'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'monetization_enabled' => ['required', 'boolean'],
        ]);

        $user->update(['monetization_enabled' => (bool) $validated['monetization_enabled']]);

        return back()->with('success', __('admin.creator_monetization_flash'));
    }
}
