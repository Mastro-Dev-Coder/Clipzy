<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MonetizationController extends Controller
{
    public function dashboard(Request $request)
    {
        $user = $request->user()->load(['earnings', 'payouts']);
        $earnings = $user->earnings()->latest('earning_date')->limit(30)->get();

        return view('monetization.dashboard', compact('user', 'earnings'));
    }

    public function earnings(Request $request)
    {
        $earnings = $request->user()->earnings()->latest('earning_date')->paginate(30);

        return view('monetization.earnings', compact('earnings'));
    }

    public function settings(Request $request)
    {
        return view('monetization.settings', ['user' => $request->user()]);
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'monetization_requested' => ['nullable', 'boolean'],
        ]);

        $request->user()->update([
            'monetization_requested' => (bool) ($validated['monetization_requested'] ?? false),
        ]);

        return back()->with('success', __('messages.monetization_updated'));
    }
}
