<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\Request;

class SegnalazioniController extends Controller
{
    private function predefinedMessages(): array
    {
        return [
            'Thank you for your report. We reviewed the content and took the necessary action.',
            'Thank you for your report. After careful review, we removed the content because it violated our guidelines.',
            'Thank you for your report. We reviewed the content and found no guideline violations.',
            'Thank you for your report. The user was warned and the content was removed.',
            'Thank you for your report. The account was suspended for violating our guidelines.',
        ];
    }

    public function index(Request $request)
    {
        $query = Report::with(['user', 'admin', 'reportable']);

        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        if ($request->has('type') && $request->type !== '') {
            $modelClass = match ($request->type) {
                'video' => 'App\Models\Video',
                'comment' => 'App\Models\Comment',
                'user' => 'App\Models\User',
                default => null,
            };
            if ($modelClass) {
                $query->where('reportable_type', $modelClass);
            }
        }

        $reports = $query->latest()->paginate(25);

        $stats = [
            'total' => Report::count(),
            'pending' => Report::where('status', 'pending')->count(),
            'action_taken' => Report::where('status', 'action_taken')->count(),
            'dismissed' => Report::where('status', 'dismissed')->count(),
        ];

        $predefinedMessages = [
            'Grazie per la segnalazione. Abbiamo esaminato il contenuto e abbiamo preso i provvedimenti necessari.',
            'Grazie per la segnalazione. Dopo attenta revisione, abbiamo rimosso il contenuto perché viola le nostre linee guida.',
            'Grazie per la segnalazione. Abbiamo esaminato il contenuto ma non abbiamo riscontrato violazioni delle linee guida.',
            'Grazie per la segnalazione. L\'utente è stato avvertito e il contenuto è stato rimosso.',
            'Grazie per la segnalazione. L\'account è stato sospeso per violazione delle linee guida.',
        ];

        return view('admin.segnalazioni.index', compact('reports', 'stats', 'predefinedMessages'));
    }

    public function show(Report $report)
    {
        $report->load(['user', 'admin', 'reportable']);

        $report->loadMorph('reportable', [
            'App\Models\Video' => ['user'],
            'App\Models\Comment' => ['user', 'video'],
            'App\Models\User' => [],
        ]);

        return view('admin.segnalazioni.show', [
            'report' => $report,
            'predefinedMessages' => $this->predefinedMessages(),
        ]);
    }

    public function respond(Request $request, Report $report)
    {
        $validated = $request->validate([
            'admin_message' => 'required|string|max:2000',
            'status' => 'required|string|in:reviewed,action_taken,dismissed',
        ]);

        $report->update([
            'admin_message' => $validated['admin_message'],
            'status' => $validated['status'],
            'admin_id' => auth()->id(),
        ]);

        Notification::create([
            'user_id' => $report->user_id,
            'actor_id' => auth()->id(),
            'type' => 'report_response',
            'notifiable_type' => get_class($report),
            'notifiable_id' => $report->id,
            'message' => 'notifications.report_response|'.json_encode(['text' => $validated['admin_message']], JSON_UNESCAPED_UNICODE),
            'is_read' => false,
        ]);

        return redirect()->route('admin.segnalazioni.index')->with('success', __('admin.response_sent_flash'));
    }

    public function dismiss(Report $report)
    {
        $report->update([
            'status' => 'dismissed',
            'admin_id' => auth()->id(),
        ]);

        return back()->with('success', __('messages.report_archived'));
    }

    public function destroy(Report $report)
    {
        $report->delete();

        return back()->with('success', __('messages.report_deleted'));
    }
}
