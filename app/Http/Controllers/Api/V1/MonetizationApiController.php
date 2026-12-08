<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\RequestPayoutRequest;
use App\Models\CreatorPayout;
use App\Services\SettingsService;
use App\Support\Api\MobileResource;
use Illuminate\Http\Request;

class MonetizationApiController extends Controller
{
    public function __construct(private readonly SettingsService $settings) {}

    public function dashboard(Request $request)
    {
        $user = $request->user()->load(['earnings', 'payouts']);
        $earnings = $user->earnings()->latest('earning_date')->limit(30)->get();

        return response()->json([
            'user' => MobileResource::user($user, $user),
            'earnings' => $earnings->map(fn ($earning) => [
                'id' => $earning->id,
                'amount' => $earning->amount,
                'earning_date' => $earning->earning_date?->toIso8601String(),
                'video_id' => $earning->video_id,
                'video_title' => $earning->video?->title,
            ]),
            'available_balance' => $user->available_balance,
            'total_earnings' => $user->earnings()->sum('amount'),
            'pending_payouts' => $user->payouts()->where('status', 'pending')->sum('amount'),
        ]);
    }

    public function earnings(Request $request)
    {
        $earnings = $request->user()->earnings()->latest('earning_date')->paginate(30);

        return response()->json(
            MobileResource::paginated($earnings, fn ($earning) => [
                'id' => $earning->id,
                'amount' => $earning->amount,
                'earning_date' => $earning->earning_date?->toIso8601String(),
                'video_id' => $earning->video_id,
                'video_title' => $earning->video?->title,
            ])
        );
    }

    public function payouts(Request $request)
    {
        $payouts = $request->user()->payouts()->latest()->paginate(20);
        $minimum = $this->settings->payoutMinimum();

        return response()->json([
            'data' => $payouts->getCollection()->map(fn ($payout) => [
                'id' => $payout->id,
                'amount' => $payout->amount,
                'status' => $payout->status,
                'requested_at' => $payout->requested_at?->toIso8601String(),
                'processed_at' => $payout->processed_at?->toIso8601String(),
            ])->values()->all(),
            'meta' => [
                'current_page' => $payouts->currentPage(),
                'last_page' => $payouts->lastPage(),
                'per_page' => $payouts->perPage(),
                'total' => $payouts->total(),
                'has_more_pages' => $payouts->hasMorePages(),
            ],
            'minimum_payout' => $minimum,
            'available_balance' => $request->user()->available_balance,
        ]);
    }

    public function requestPayout(RequestPayoutRequest $request)
    {
        $minimum = $this->settings->payoutMinimum();
        $amount = (float) $request->amount;

        if ($amount < $minimum) {
            return response()->json(['message' => 'Importo inferiore alla soglia minima.'], 422);
        }

        if ($amount > (float) $request->user()->available_balance) {
            return response()->json(['message' => 'Saldo insufficiente.'], 422);
        }

        $payout = CreatorPayout::create([
            'user_id' => $request->user()->id,
            'amount' => $amount,
            'status' => 'pending',
            'requested_at' => now(),
        ]);

        $request->user()->decrement('available_balance', $amount);

        return response()->json([
            'id' => $payout->id,
            'amount' => $payout->amount,
            'status' => $payout->status,
            'requested_at' => $payout->requested_at?->toIso8601String(),
            'message' => 'Richiesta payout inviata.',
        ], 201);
    }

    public function settings(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'monetization_enabled' => (bool) $user->monetization_enabled,
            'monetization_requested' => (bool) $user->monetization_requested,
            'available_balance' => $user->available_balance,
            'minimum_payout' => $this->settings->payoutMinimum(),
        ]);
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'monetization_requested' => ['nullable', 'boolean'],
        ]);

        $request->user()->update([
            'monetization_requested' => (bool) ($validated['monetization_requested'] ?? false),
        ]);

        return response()->json([
            'monetization_requested' => (bool) $request->user()->monetization_requested,
            'message' => 'Impostazioni aggiornate.',
        ]);
    }
}
