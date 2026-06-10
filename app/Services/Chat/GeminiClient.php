<?php

namespace App\Services\Chat;

use Illuminate\Support\Facades\Http;

class GeminiClient
{
    public function isConfigured(): bool
    {
        return filled(config('ai.gemini.api_key'));
    }

    /**
     * @param  array<int, array{role: string, content: string}>  $messages
     */
    public function chat(array $messages): string
    {
        $model = config('ai.gemini.model');
        $apiKey = config('ai.gemini.api_key');

        $contents = [];
        foreach ($messages as $message) {
            if ($message['role'] === 'system') {
                continue;
            }
            $contents[] = [
                'role' => $message['role'] === 'assistant' ? 'model' : 'user',
                'parts' => [['text' => $message['content']]],
            ];
        }

        $system = collect($messages)->firstWhere('role', 'system')['content'] ?? '';

        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}", [
                'contents' => $contents,
                'systemInstruction' => ['parts' => [['text' => $system]]],
                'generationConfig' => [
                    'temperature' => 0.7,
                    'maxOutputTokens' => 1024,
                ],
            ])
            ->throw();

        return trim($response->json('candidates.0.content.parts.0.text', ''));
    }
}
