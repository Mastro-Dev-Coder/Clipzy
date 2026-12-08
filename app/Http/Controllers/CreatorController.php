<?php

namespace App\Http\Controllers;

use App\Models\User;

class CreatorController extends Controller
{
    public function index()
    {
        $creators = User::query()
            ->withCount(['followers', 'following', 'videos'])
            ->whereIn('role', ['creator', 'admin'])
            ->orderByDesc('followers_count')
            ->paginate(24);

        return view('creators.index', compact('creators'));
    }
}
