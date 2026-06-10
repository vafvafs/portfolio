<?php

namespace App\Services\Chat;

use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Facades\Log;

class ChatBotService
{
    public function __construct(
        private PortfolioKnowledgeBase $knowledge,
        private GroqClient $groq,
        private GeminiClient $gemini,
        private LocalChatResponder $local,
    ) {}

    public function reply(string $message, Session $session): string
    {
        $message = trim($message);
        $history = $session->get('chat_history', []);

        $history[] = ['role' => 'user', 'content' => $message];

        try {
            $reply = $this->callAi($history);
        } catch (\Throwable $e) {
            Log::warning('AI chat failed, using local fallback', ['error' => $e->getMessage()]);
            $reply = $this->local->reply($message);
        }

        if ($reply === '') {
            $reply = $this->local->reply($message);
        }

        $history[] = ['role' => 'assistant', 'content' => $reply];
        $session->put('chat_history', array_slice($history, -config('ai.max_history') * 2));

        return $reply;
    }

    public function clearHistory(Session $session): void
    {
        $session->forget('chat_history');
    }

    /**
     * @param  array<int, array{role: string, content: string}>  $history
     */
    private function callAi(array $history): string
    {
        $provider = config('ai.provider', 'groq');

        $messages = [
            ['role' => 'system', 'content' => $this->knowledge->systemPrompt()],
            ...$history,
        ];

        if ($provider === 'local') {
            $last = end($history);

            return $this->local->reply($last['content'] ?? '');
        }

        if ($provider === 'gemini' && $this->gemini->isConfigured()) {
            return $this->gemini->chat($messages);
        }

        if ($this->groq->isConfigured()) {
            return $this->groq->chat($messages);
        }

        if ($this->gemini->isConfigured()) {
            return $this->gemini->chat($messages);
        }

        $last = end($history);

        return $this->local->reply($last['content'] ?? '');
    }
}
