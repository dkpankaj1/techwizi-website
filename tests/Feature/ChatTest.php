<?php

use App\Models\ChatMessage;
use App\Models\ChatSession;
use App\Models\KnowledgeBaseEntry;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(LazilyRefreshDatabase::class);

beforeEach(function () {
    config()->set('ai.providers.deepseek.key', 'test-key');
});

function fakeDeepSeekReply(string $content): void
{
    Http::fake([
        'api.deepseek.com/*' => Http::response([
            'id' => 'chatcmpl-test',
            'object' => 'chat.completion',
            'model' => 'deepseek-chat',
            'choices' => [
                [
                    'index' => 0,
                    'message' => ['role' => 'assistant', 'content' => $content],
                    'finish_reason' => 'stop',
                ],
            ],
            'usage' => [
                'prompt_tokens' => 10,
                'completion_tokens' => 10,
                'total_tokens' => 20,
            ],
        ], 200),
    ]);

    Http::preventStrayRequests();
}

it('validates the message field is required', function () {
    $this->postJson('/chat', [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('message');
});

it('rejects messages longer than 500 characters', function () {
    $this->postJson('/chat', ['message' => str_repeat('a', 501)])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('message');
});

it('answers a customer question and persists a session', function () {
    KnowledgeBaseEntry::factory()->create([
        'category' => 'contact',
        'question' => 'What is your phone number?',
        'answer' => 'Our phone number is +91-9919823355.',
    ]);

    fakeDeepSeekReply('Our phone number is +91-9919823355.');

    $response = $this->postJson('/chat', ['message' => 'What is your phone number?'])
        ->assertOk()
        ->assertJson([
            'reply' => 'Our phone number is +91-9919823355.',
        ]);

    $sessionUuid = $response->json('session_id');
    expect($sessionUuid)->toBeString()->not->toBeEmpty();

    $this->assertDatabaseHas('chat_sessions', ['session_uuid' => $sessionUuid]);
    $this->assertDatabaseHas('chat_messages', [
        'role' => 'user',
        'content' => 'What is your phone number?',
    ]);
    $this->assertDatabaseHas('chat_messages', [
        'role' => 'assistant',
        'content' => 'Our phone number is +91-9919823355.',
    ]);
});

it('reuses the supplied session_id across turns', function () {
    fakeDeepSeekReply('First reply.');

    $first = $this->postJson('/chat', ['message' => 'Hello'])->assertOk();
    $sessionUuid = $first->json('session_id');

    fakeDeepSeekReply('Second reply.');
    $second = $this->postJson('/chat', [
        'session_id' => $sessionUuid,
        'message' => 'Tell me more',
    ])->assertOk();

    expect($second->json('session_id'))->toBe($sessionUuid);
    expect(ChatSession::count())->toBe(1);
    expect(ChatMessage::count())->toBe(4); // user + assistant, twice
});

it('restores message history for a session', function () {
    fakeDeepSeekReply('Hi there.');

    $response = $this->postJson('/chat', ['message' => 'Hello'])->assertOk();
    $sessionUuid = $response->json('session_id');

    $this->getJson("/chat/session/{$sessionUuid}")
        ->assertOk()
        ->assertJsonPath('messages.0.role', 'user')
        ->assertJsonPath('messages.0.content', 'Hello')
        ->assertJsonPath('messages.1.role', 'assistant')
        ->assertJsonPath('messages.1.content', 'Hi there.');
});

it('returns an empty history for an unknown session', function () {
    $this->getJson('/chat/session/does-not-exist')
        ->assertOk()
        ->assertJson(['messages' => []]);
});

it('returns a safe fallback when the API key is missing', function () {
    config()->set('ai.providers.deepseek.key', '');

    $this->postJson('/chat', ['message' => 'Hello'])
        ->assertOk()
        ->assertJsonStructure(['reply', 'session_id'])
        ->assertJsonPath('reply', function (string $reply) {
            return str_contains($reply, 'techwiziofficial@gmail.com')
                || str_contains($reply, '+91-9919823355');
        });
});
