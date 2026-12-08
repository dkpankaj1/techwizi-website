<?php

namespace App\Services;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class TelegramService
{
    /**
     * The Telegram Bot API base URL.
     */
    private const BASE_URL = 'https://api.telegram.org/bot';

    public function __construct(
        private readonly string $botToken,
        private readonly ?string $chatId,
    ) {}

    /**
     * Send a plain text message to the configured chat.
     *
     * @param  array<string, mixed>  $options
     */
    public function sendMessage(string $message, array $options = []): Response
    {
        $payload = array_merge([
            'chat_id' => $this->chatId,
            'text' => $message,
        ], $options);

        return $this->client()
            ->post('sendMessage', $payload);
    }

    /**
     * Send an arbitrary payload to a specific Telegram method.
     *
     * @param  array<string, mixed>  $payload
     */
    public function send(string $method, array $payload = []): Response
    {
        if (! isset($payload['chat_id'])) {
            $payload['chat_id'] = $this->chatId;
        }

        return $this->client()->post($method, $payload);
    }

    /**
     * Build the authenticated HTTP client for the Telegram API.
     */
    private function client(): PendingRequest
    {
        return Http::baseUrl(self::BASE_URL.$this->botToken)
            ->timeout(30)
            ->retry(3, 1000)
            ->asJson();
    }
}
