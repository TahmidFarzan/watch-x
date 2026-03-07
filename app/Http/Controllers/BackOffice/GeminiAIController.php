<?php

namespace App\Http\Controllers\BackOffice;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Services\BackOffice\GeminiAIService;

class GeminiAIController extends Controller
{
    protected GeminiAIService $geminiAIService;

    public function __construct(GeminiAIService $geminiAIService)
    {
        $this->geminiAIService = $geminiAIService;
        $this->middleware(['auth', 'verified', 'administrator.only']);
    }

    public function generate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string',],
            'released_date' => ['nullable',],
        ]);

        $result = $this->geminiAIService->generate($validated);

        $statusCode = ($result['status'] ?? 'error') === 'success' ? 200 : 422;

        return response()->json($result, $statusCode);
    }
}
