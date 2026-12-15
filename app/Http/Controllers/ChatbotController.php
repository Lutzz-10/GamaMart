<?php

namespace App\Http\Controllers;

use App\Services\ChatbotService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChatbotController extends Controller
{
    public function __construct(
        private readonly ChatbotService $chatbotService,
    ) {}

    /**
     * Handle an incoming customer chatbot message or template quick-reply selection.
     */
    public function message(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required_without:template_id', 'nullable', 'string', 'max:500'],
            'template_id' => ['nullable', 'string', 'max:64'],
            'history' => ['nullable', 'array', 'max:10'],
            'history.*.role' => ['required_with:history', 'string', 'in:user,assistant'],
            'history.*.content' => ['required_with:history', 'string', 'max:500'],
        ], [
            'message.required_without' => 'Silakan tulis pertanyaan atau pilih salah satu topik template.',
            'message.max' => 'Pertanyaan maksimal 500 karakter.',
        ]);

        $message = trim((string) ($validated['message'] ?? ''));
        $templateId = isset($validated['template_id']) ? trim((string) $validated['template_id']) : null;
        $history = $validated['history'] ?? [];

        $result = $this->chatbotService->reply($message, $templateId, $history);

        return response()->json([
            'reply' => $result['reply'],
            'source' => $result['source'],
            'suggestions' => $result['suggestions'],
        ]);
    }
}
