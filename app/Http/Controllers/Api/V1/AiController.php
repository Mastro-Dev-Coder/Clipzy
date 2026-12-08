<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\AiAssistantPromptRequest;
use App\Models\AiGeneration;
use App\Services\AiCreatorAssistantService;
use App\Support\Api\MobileResource;
use Illuminate\Http\Request;

class AiController extends Controller
{
    public function __construct(private readonly AiCreatorAssistantService $assistant) {}

    public function index(Request $request)
    {
        $generations = $request->user()->aiGenerations()->latest()->paginate(20);

        return response()->json(
            MobileResource::paginated($generations, fn ($generation) => [
                'id' => $generation->id,
                'prompt' => $generation->prompt,
                'generated_title' => $generation->generated_title,
                'generated_description' => $generation->generated_description,
                'generated_hashtags' => $generation->generated_hashtags,
                'generated_hook' => $generation->generated_hook,
                'retention_tips' => $generation->retention_tips,
                'created_at' => $generation->created_at?->toIso8601String(),
            ])
        );
    }

    public function generate(AiAssistantPromptRequest $request)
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

        return response()->json([
            'id' => $generation->id,
            'prompt' => $generation->prompt,
            'generated_title' => $generation->generated_title,
            'generated_description' => $generation->generated_description,
            'generated_hashtags' => $generation->generated_hashtags,
            'generated_hook' => $generation->generated_hook,
            'retention_tips' => $generation->retention_tips,
            'created_at' => $generation->created_at?->toIso8601String(),
        ], 201);
    }
}
