<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChatMessageRequest;
use App\Services\Chat\ChatBotService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function store(ChatMessageRequest $request, ChatBotService $chat): JsonResponse
    {
        $reply = $chat->reply($request->validated('message'), $request->session());

        return response()->json([
            'reply' => $reply,
            'mode' => $this->resolveMode(),
        ]);
    }

    public function destroy(Request $request, ChatBotService $chat): JsonResponse
    {
        $chat->clearHistory($request->session());

        return response()->json(['ok' => true]);
    }

    private function resolveMode(): string
    {
        if (config('ai.provider') === 'local') {
            return 'local';
        }

        if (filled(config('ai.groq.api_key')) || filled(config('ai.gemini.api_key'))) {
            return 'ai';
        }

        return 'local';
    }
}
