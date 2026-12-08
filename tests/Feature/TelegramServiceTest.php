<?php

use App\Services\TelegramService;

test('it sends a real message to the configured telegram chat', function () {
    $service = app(TelegramService::class);

    $response = $service->sendMessage('Real message test from TechWizi');

    $body = $response->json();

    expect($response->ok())->toBeTrue()
        ->and($body['ok'])->toBeTrue()
        ->and($body['result']['message_id'])->toBeInt()
        ->and($body['result']['from']['is_bot'])->toBeTrue();
})->skip(fn () => empty(config('services.telegram.bot_token')), 'TELEGRAM_BOT_TOKEN is not set.');
