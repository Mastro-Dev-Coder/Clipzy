<?php

namespace App\Http\Controllers;

use App\Http\Requests\RequestPayoutRequest;
use App\Models\CreatorPayout;
use App\Services\SettingsService;
use Illuminate\Http\Request;

class PayoutController extends Controller
{
    public function __construct(private readonly SettingsService $settings) {}

    public function index(Request $request)
    {
        $payouts = $request->user()->payouts()->latest()->paginate(20);
        $minimum = $this->settings->payoutMinimum();

        return view('payouts.index', compact('payouts', 'minimum'));
    }

    public function request(RequestPayoutRequest $request)
    {
        $minimum = $this->settings->payoutMinimum();
        $amount = (float) $request->amount;

        abort_if($amount < $minimum, 422, 'Importo inferiore alla soglia minima.');
        abort_if($amount > (float) $request->user()->available_balance, 422, 'Saldo insufficiente.');

        CreatorPayout::create([
            'user_id' => $request->user()->id,
            'amount' => $amount,
            'status' => 'pending',
            'requested_at' => now(),
        ]);

        $request->user()->decrement('available_balance', $amount);

        return back()->with('success', 'Richiesta payout inviata.');
    }
}
