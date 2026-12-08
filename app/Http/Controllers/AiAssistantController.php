<?php

namespace App\Http\Controllers;

use App\Http\Requests\AiAssistantPromptRequest;
use App\Models\AiGeneration;
use App\Services\AiCreatorAssistantService;

class AiAssistantController extends Controller
{
    public function __construct(private readonly AiCreatorAssistantService $assistant) {}

    public function index()
    {
        $history = auth()->user()->aiGenerations()->latest()->limit(10)->get();

        return view('ai.assistant', compact('history'));
    }

    public function generateVideoMeta(AiAssistantPromptRequest $request)
    {
        $result = $this->assistant->generate($request->prompt);

        $generation = AiGeneration::create([
            'user_id' => $request->user()->id,
            'provider' => $result['provider'],
            'prompt' => $request->prompt,
            'generated_title' => $result['title'],
            'generated_description' => $result['description'],
            'generated_hashtags' => $result['hashtags'],
            'generated_hook' => $result['hook'],
            'retention_tips' => $result['retention_tips'],
            'raw_response' => $result['raw'],
        ]);

        return back()->with('ai_result_id', $generation->id);
    }
}
