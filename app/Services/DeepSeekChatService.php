<?php

namespace App\Services;

use App\Agents\TechwiziAgent;
use App\Models\KnowledgeBaseEntry;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Answers customer questions through the Laravel AI SDK's DeepSeek provider,
 * grounded exclusively in knowledge-base data retrieved from the database.
 *
 * Guard rails: a restrictive system prompt (agent "techwizi"), a bounded
 * context window, input length caps (enforced in ChatMessageRequest) and a
 * safe fallback when no API key is configured or the provider fails.
 */
class DeepSeekChatService
{
    /**
     * Return the assistant's reply for a customer message.
     *
     * @param  list<array{role: string, content: string}>  $conversation  Prior turns, oldest first.
     */
    public function answer(string $message, array $conversation = []): string
    {
        $context = $this->groundingContext();

        return $this->requestCompletion($context, $message, $conversation);
    }

    /**
     * Build the grounding context as a formatted string from the database.
     */
    protected function groundingContext(): string
    {
        $entries = KnowledgeBaseEntry::query()
            ->active()
            ->select(['question', 'answer', 'category'])
            ->limit((int) config('deepseek.max_context_entries', 20))
            ->get();

        return $entries
            ->map(fn (KnowledgeBaseEntry $entry) => '- ['.$entry->category.'] Q: '.$entry->question."\n".'  A: '.$entry->answer)
            ->implode("\n");
    }

    /**
     * Invoke the DeepSeek provider via the Laravel AI SDK and extract the reply.
     *
     * @param  list<array{role: string, content: string}>  $conversation
     */
    protected function requestCompletion(string $context, string $message, array $conversation): string
    {
        if (blank(config('ai.providers.deepseek.key'))) {
            Log::warning('DeepSeek chat requested but DEEPSEEK_API_KEY is not configured.');

            return $this->fallbackMessage();
        }

        try {
            $agent = new TechwiziAgent($context, $conversation);

            $response = $agent->prompt(
                "CUSTOMER QUESTION: {$message}\nAnswer only from the provided business data.",
                provider: 'deepseek',
                model: (string) config('deepseek.model', 'deepseek-chat'),
                timeout: (int) config('deepseek.timeout', 30),
            );

            $reply = trim((string) $response->text);

            return $reply !== '' ? $reply : $this->fallbackMessage();
        } catch (Throwable $e) {
            Log::error('DeepSeek request failed: '.$e->getMessage());

            return $this->fallbackMessage();
        }
    }

    /**
     * Shown when the assistant cannot produce a grounded answer (no key, API
     * failure or unusable reply).
     */
    protected function fallbackMessage(): string
    {
        return 'I\'m sorry, I cannot answer that right now. '
            .'Please email techwiziofficial@gmail.com or call +91-9919823355 and our team will help you.';
    }
}
