<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CreatorPayout;
use Illuminate\Http\Request;

class PayoutController extends Controller
{
    public function index()
    {
        $payouts = CreatorPayout::query()->with('user')->latest()->paginate(25);

        return view('admin.payouts.index', compact('payouts'));
    }

    public function update(Request $request, CreatorPayout $payout)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,approved,paid,rejected'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $payout->update([
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? null,
            'reviewed_at' => now(),
            'paid_at' => $validated['status'] === 'paid' ? now() : null,
        ]);

        if ($validated['status'] === 'rejected') {
            $payout->user()->increment('available_balance', $payout->amount);
        }

        return back()->with('success', __('messages.payout_updated'));
    }
}
