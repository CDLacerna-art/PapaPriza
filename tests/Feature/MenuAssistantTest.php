<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MenuAssistantTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'services.gemini.key' => 'test-gemini-key-do-not-log',
            'services.gemini.model' => 'gemini-3.8-flash',
        ]);
    }

    /**
     * Test that a valid public menu question returns an assistant reply
     * and injects menu data without sending customer personal information.
     */
    public function test_valid_question_returns_answer_from_gemini(): void
    {
        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => 'We have Creamy Spinach Pizza (₱299) and All Meat Pizza (₱349) with no seafood!'],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        // Even if a user is logged in, personal info must never be sent to Gemini.
        $customer = User::create([
            'name' => 'Secret Customer Name',
            'email' => 'secret.customer@example.com',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->actingAs($customer)->postJson(route('assistant.ask'), [
            'message' => 'Which pizza has no seafood?',
            'history' => [
                ['role' => 'user', 'text' => 'Hi!'],
                ['role' => 'assistant', 'text' => 'Hello! How can I help with the PapaPriza menu?'],
            ],
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'reply' => 'We have Creamy Spinach Pizza (₱299) and All Meat Pizza (₱349) with no seafood!',
            ]);

        Http::assertSent(function ($request) {
            $body = $request->data();
            $encoded = json_encode($body);

            return str_contains($request->url(), 'models/gemini-3.8-flash:generateContent')
                && $request->hasHeader('x-goog-api-key', 'test-gemini-key-do-not-log')
                && str_contains($encoded, 'Creamy Spinach Pizza')
                && str_contains($encoded, 'All Meat Pizza')
                && str_contains($encoded, 'Garlic Shrimp')
                && ! str_contains($encoded, 'Secret Customer Name')
                && ! str_contains($encoded, 'secret.customer@example.com');
        });
    }

    /**
     * Test that an empty or overly long message fails validation.
     */
    public function test_empty_or_too_long_message_fails_validation(): void
    {
        Http::fake();

        $emptyResponse = $this->postJson(route('assistant.ask'), [
            'message' => '   ',
        ]);
        $emptyResponse->assertStatus(422)
            ->assertJsonValidationErrors('message');

        $tooLongResponse = $this->postJson(route('assistant.ask'), [
            'message' => str_repeat('a', 301),
        ]);
        $tooLongResponse->assertStatus(422)
            ->assertJsonValidationErrors('message');

        Http::assertNothingSent();
    }

    /**
     * Test that Gemini API errors, exceptions, or missing keys return HTTP 503 with a friendly message.
     */
    public function test_api_failure_returns_friendly_503_message(): void
    {
        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'error' => ['message' => 'Quota exceeded'],
            ], 429),
        ]);

        $response = $this->postJson(route('assistant.ask'), [
            'message' => "What's on the menu?",
        ]);

        $response->assertStatus(503)
            ->assertJson([
                'message' => 'The assistant is busy right now. You can still browse the menu or contact us.',
            ]);
    }

    /**
     * Test that a network timeout or connection failure returns HTTP 503 with a friendly message.
     */
    public function test_api_connection_exception_returns_friendly_503_message(): void
    {
        Http::fake(function () {
            throw new ConnectionException('Connection timed out');
        });

        $response = $this->postJson(route('assistant.ask'), [
            'message' => 'How do I order?',
        ]);

        $response->assertStatus(503)
            ->assertJson([
                'message' => 'The assistant is busy right now. You can still browse the menu or contact us.',
            ]);
    }

    /**
     * Test that a missing API key returns HTTP 503 without calling Gemini.
     */
    public function test_missing_api_key_returns_friendly_503_message(): void
    {
        config(['services.gemini.key' => '']);
        Http::fake();

        $response = $this->postJson(route('assistant.ask'), [
            'message' => 'How much is Garlic Shrimp?',
        ]);

        $response->assertStatus(503)
            ->assertJson([
                'message' => 'The assistant is busy right now. You can still browse the menu or contact us.',
            ]);

        Http::assertNothingSent();
    }

    /**
     * Test that the public menu page includes the Vue mount container and CSRF meta tag.
     */
    public function test_menu_page_renders_assistant_mount_and_csrf_meta(): void
    {
        $response = $this->get('/menu');

        $response->assertStatus(200)
            ->assertSee('<meta name="csrf-token"', false)
            ->assertSee('<div id="menu-assistant"></div>', false);
    }
}
