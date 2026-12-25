<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChatMessageRequest;
use App\Models\ChatMessage;
use App\Models\ChatSession;
use App\Services\DeepSeekChatService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class ChatController extends Controller
{
    /**
     * How many recent turns to replay as conversation context.
     */
    private const HISTORY_LIMIT = 12;

    public function __construct(private readonly DeepSeekChatService $chatService) {}

    /**
     * Answer a customer chat message within a persisted session.
     */
    public function message(ChatMessageRequest $request): JsonResponse
    {
        $session = $this->resolveSession((string) $request->validated('session_id'));

        $message = (string) $request->validated('message');

        $history = $this->loadHistory($session);

        $reply = $this->chatService->answer($message, $history);

        /* Persist the exchange after a successful reply. */
        $session->messages()->createMany([
            ['role' => 'user', 'content' => $message],
            ['role' => 'assistant', 'content' => $reply],
        ]);

        return response()->json([
            'reply' => $reply,
            'session_id' => $session->session_uuid,
        ]);
    }

    /**
     * Return the full message history for a session (to restore the thread).
     */
    public function history(string $sessionUuid): JsonResponse
    {
        $session = ChatSession::query()
            ->where('session_uuid', $sessionUuid)
            ->first();

        if ($session === null) {
            return response()->json(['messages' => []]);
        }

        $messages = $session->messages()
            ->get(['role', 'content'])
            ->map(fn (ChatMessage $message) => [
                'role' => $message->role,
                'content' => $message->content,
            ]);

        return response()->json([
            'session_id' => $session->session_uuid,
            'messages' => $messages,
        ]);
    }

    /**
     * Load an existing session by UUID, or create a new one.
     */
    private function resolveSession(string $sessionUuid): ChatSession
    {
        if ($sessionUuid !== '') {
            $session = ChatSession::query()->where('session_uuid', $sessionUuid)->first();

            if ($session !== null) {
                return $session;
            }
        }

        return ChatSession::create([
            'session_uuid' => (string) Str::uuid(),
        ]);
    }

    /**
     * Load recent conversation turns, oldest first, as role/content pairs.
     *
     * @return list<array{role: string, content: string}>
     */
    private function loadHistory(ChatSession $session): array
    {
        return $session->messages()
            ->latest()
            ->limit(self::HISTORY_LIMIT)
            ->get(['role', 'content'])
            ->reverse()
            ->values()
            ->map(fn (ChatMessage $message) => [
                'role' => $message->role,
                'content' => $message->content,
            ])
            ->all();
    }
}
