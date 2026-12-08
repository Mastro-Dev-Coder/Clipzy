<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Live;
use Illuminate\Http\Request;

class LiveController extends Controller
{
    public function index()
    {
        $lives = Live::query()
            ->with('user')
            ->latest('started_at')
            ->paginate(25);

        return view('admin.live.index', compact('lives'));
    }

    public function update(Request $request, Live $live)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:live,scheduled,ended'],
        ]);

        $live->update([
            'status' => $validated['status'],
            'ended_at' => $validated['status'] === 'ended' ? now() : $live->ended_at,
        ]);

        return back()->with('success', __('admin.live_status_flash'));
    }
}
