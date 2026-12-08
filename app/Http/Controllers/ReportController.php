<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Report;
use App\Models\User;
use App\Models\Video;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'reportable_type' => 'required|string|in:video,comment,user',
            'reportable_id' => 'required|integer',
            'reason' => 'required|string|max:100',
            'message' => 'nullable|string|max:1000',
        ]);

        $modelClass = match ($validated['reportable_type']) {
            'video' => Video::class,
            'comment' => Comment::class,
            'user' => User::class,
        };

        $reportable = $modelClass::findOrFail($validated['reportable_id']);

        if ($reportable->user_id === auth()->id()) {
            return $request->expectsJson()
                ? response()->json(['success' => false, 'message' => __('messages.cannot_report_own')], 422)
                : abort(422, __('messages.cannot_report_own'));
        }

        $existing = Report::where('user_id', auth()->id())
            ->where('reportable_type', $modelClass)
            ->where('reportable_id', $validated['reportable_id'])
            ->where('status', 'pending')
            ->exists();

        if ($existing) {
            return $request->expectsJson()
                ? response()->json(['success' => false, 'message' => __('messages.already_reported')], 422)
                : back()->with('error', __('messages.already_reported'));
        }

        Report::create([
            'user_id' => auth()->id(),
            'reportable_type' => $modelClass,
            'reportable_id' => $reportable->id,
            'reason' => $validated['reason'],
            'message' => $validated['message'] ?? null,
            'status' => 'pending',
        ]);

        return $request->expectsJson()
            ? response()->json(['success' => true, 'message' => __('messages.report_sent')])
            : back()->with('success', __('messages.report_sent'));
    }
}
