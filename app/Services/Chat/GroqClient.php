<?php

namespace App\Services\Chat;

use Illuminate\Support\Facades\Http;

class GroqClient
{
    public function isConfigured(): bool
    {
        return filled(config('ai.groq.api_key'));
    }

    /**
     * @param  array<int, array{role: string, content: string}>  $messages
     */
    public function chat(array $messages): string
    {
        $response = Http::withToken(config('ai.groq.api_key'))
            ->timeout(30)
            ->post(config('ai.groq.base_url').'/chat/completions', [
                'model' => config('ai.groq.model'),
                'messages' => $messages,
                'temperature' => 0.7,
                'max_tokens' => 1024,
            ])
            ->throw();

        return trim($response->json('choices.0.message.content', ''));
    }
}
