<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;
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
                && str_contains($encoded, 'Bottled Water (₱15)')
                && str_contains($encoded, 'Juice (₱20)')
                && str_contains($encoded, 'Soft Drinks (₱25)')
                && ! str_contains($encoded, 'Secret Customer Name')
                && ! str_contains($encoded, 'secret.customer@example.com');
        });

        Http::assertSentCount(1);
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
     * Test that a quota rejection falls through to the next configured model.
     */
    public function test_quota_rejection_falls_back_to_the_next_model(): void
    {
        Log::spy();
        $requestedModels = [];
        Http::fake(function ($request) use (&$requestedModels) {
            preg_match('~/models/([^:]+):generateContent$~', $request->url(), $matches);
            $requestedModels[] = $matches[1] ?? '';

            return count($requestedModels) === 1
                ? Http::response(['error' => ['message' => 'Quota exceeded']], 429)
                : Http::response([
                    'candidates' => [[
                        'content' => ['parts' => [['text' => 'Fallback reply.']]],
                    ]],
                ], 200);
        });

        $response = $this->postJson(route('assistant.ask'), [
            'message' => "What's on the menu?",
        ]);

        $response->assertOk()->assertJson(['reply' => 'Fallback reply.']);
        $this->assertSame(['gemini-3.8-flash', 'gemini-3.5-flash-lite'], $requestedModels);

        $this->assertFailureLogged('provider_quota');
    }

    public function test_all_models_failing_returns_a_friendly_quota_message(): void
    {
        Log::spy();
        $requestedModels = [];
        Http::fake(function ($request) use (&$requestedModels) {
            preg_match('~/models/([^:]+):generateContent$~', $request->url(), $matches);
            $requestedModels[] = $matches[1] ?? '';

            return Http::response(['error' => ['message' => 'Quota exceeded']], 429);
        });

        $response = $this->postJson(route('assistant.ask'), [
            'message' => 'What is on the menu?',
        ]);

        $response->assertStatus(503)
            ->assertJson([
                'message' => 'The assistant has reached a request limit. Please try again later.',
            ]);
        $this->assertSame([
            'gemini-3.8-flash',
            'gemini-3.5-flash-lite',
            'gemini-3.1-flash-lite',
            'gemini-2.5-flash-lite',
            'gemini-3.6-flash',
            'gemini-4-hydrogen',
            'gemini-3-flash-preview',
        ], $requestedModels);

        $this->assertFailureLogged('provider_quota');
    }

    public function test_provider_overload_returns_a_distinct_temporary_message(): void
    {
        Log::spy();
        $requestedModels = [];
        Http::fake(function ($request) use (&$requestedModels) {
            preg_match('~/models/([^:]+):generateContent$~', $request->url(), $matches);
            $requestedModels[] = $matches[1] ?? '';

            return count($requestedModels) === 1
                ? Http::response(['error' => ['message' => 'Provider detail must not reach the customer.']], 503)
                : Http::response([
                    'candidates' => [[
                        'content' => ['parts' => [['text' => 'Fallback reply.']]],
                    ]],
                ], 200);
        });

        $response = $this->postJson(route('assistant.ask'), [
            'message' => 'What is on the menu?',
        ]);

        $response->assertOk()
            ->assertJson(['reply' => 'Fallback reply.'])
            ->assertDontSee('Provider detail must not reach the customer.');
        $this->assertSame(['gemini-3.8-flash', 'gemini-3.5-flash-lite'], $requestedModels);

        $this->assertFailureLogged('provider_overload');
    }

    public function test_connection_exception_falls_back_to_the_next_model(): void
    {
        Log::spy();
        $requestedModels = [];
        Http::fake(function ($request) use (&$requestedModels) {
            preg_match('~/models/([^:]+):generateContent$~', $request->url(), $matches);
            $requestedModels[] = $matches[1] ?? '';

            if (count($requestedModels) === 1) {
                throw new ConnectionException('Connection timed out');
            }

            return Http::response([
                'candidates' => [[
                    'content' => ['parts' => [['text' => 'Fallback reply.']]],
                ]],
            ], 200);
        });

        $response = $this->postJson(route('assistant.ask'), [
            'message' => 'What is on the menu?',
        ]);

        $response->assertOk()->assertJson(['reply' => 'Fallback reply.']);
        $this->assertSame(['gemini-3.8-flash', 'gemini-3.5-flash-lite'], $requestedModels);
        $this->assertFailureLogged('connection_timeout');
    }

    public function test_connection_exceptions_for_all_models_return_generic_503(): void
    {
        Log::spy();
        $requestedModels = [];
        Http::fake(function ($request) use (&$requestedModels) {
            preg_match('~/models/([^:]+):generateContent$~', $request->url(), $matches);
            $requestedModels[] = $matches[1] ?? '';

            throw new ConnectionException('Private connection detail must not reach the customer.');
        });

        $response = $this->postJson(route('assistant.ask'), [
            'message' => 'What is on the menu?',
        ]);

        $response->assertStatus(503)
            ->assertJson([
                'message' => 'The assistant is busy right now. You can still browse the menu or contact us.',
            ])
            ->assertDontSee('Private connection detail must not reach the customer.');
        $this->assertSame([
            'gemini-3.8-flash',
            'gemini-3.5-flash-lite',
            'gemini-3.1-flash-lite',
            'gemini-2.5-flash-lite',
            'gemini-3.6-flash',
            'gemini-4-hydrogen',
            'gemini-3-flash-preview',
        ], $requestedModels);
        $this->assertFailureLogged('connection_failure');
    }

    public function test_temporary_server_errors_fall_back_to_the_next_model(): void
    {
        foreach ([500, 502, 504] as $status) {
            $requestedModels = [];
            Http::fake(function ($request) use (&$requestedModels, $status) {
                preg_match('~/models/([^:]+):generateContent$~', $request->url(), $matches);
                $requestedModels[] = $matches[1] ?? '';

                return count($requestedModels) === 1
                    ? Http::response(['error' => ['message' => 'Provider detail stays private.']], $status)
                    : Http::response([
                        'candidates' => [[
                            'content' => ['parts' => [['text' => 'Fallback reply.']]],
                        ]],
                    ], 200);
            });

            $response = $this->postJson(route('assistant.ask'), [
                'message' => 'What is on the menu?',
            ]);

            $response->assertOk()->assertJson(['reply' => 'Fallback reply.']);
            $this->assertSame(['gemini-3.8-flash', 'gemini-3.5-flash-lite'], $requestedModels);
        }
    }

    public function test_other_provider_errors_keep_the_generic_message(): void
    {
        Log::spy();
        $requestedModels = [];
        Http::fake(function ($request) use (&$requestedModels) {
            preg_match('~/models/([^:]+):generateContent$~', $request->url(), $matches);
            $requestedModels[] = $matches[1] ?? '';

            return Http::response([
                'error' => ['message' => 'Provider detail must not reach the customer.'],
            ], 400);
        });

        $response = $this->postJson(route('assistant.ask'), [
            'message' => 'What is on the menu?',
        ]);

        $response->assertStatus(503)
            ->assertJson([
                'message' => 'The assistant is busy right now. You can still browse the menu or contact us.',
            ])
            ->assertDontSee('Provider detail must not reach the customer.');

        $this->assertSame(['gemini-3.8-flash'], $requestedModels);
        $this->assertFailureLogged('provider_error');
    }

    public function test_authentication_error_does_not_trigger_model_fallback(): void
    {
        Log::spy();
        $requestedModels = [];
        Http::fake(function ($request) use (&$requestedModels) {
            preg_match('~/models/([^:]+):generateContent$~', $request->url(), $matches);
            $requestedModels[] = $matches[1] ?? '';

            return Http::response(['error' => ['message' => 'Authentication detail must stay private.']], 401);
        });

        $response = $this->postJson(route('assistant.ask'), [
            'message' => 'What is on the menu?',
        ]);

        $response->assertStatus(503)
            ->assertJson([
                'message' => 'The assistant is busy right now. You can still browse the menu or contact us.',
            ])
            ->assertDontSee('Authentication detail must stay private.');
        $this->assertSame(['gemini-3.8-flash'], $requestedModels);
        $this->assertFailureLogged('provider_error');
    }

    public function test_api_key_is_not_exposed_in_success_or_failure_logs(): void
    {
        Log::spy();
        $attempt = 0;
        Http::fake(function () use (&$attempt) {
            $attempt++;

            return $attempt === 1
                ? Http::response(['error' => ['message' => 'Quota detail stays private.']], 429)
                : Http::response([
                    'candidates' => [[
                        'content' => ['parts' => [['text' => 'Safe reply.']]],
                    ]],
                ], 200);
        });

        $response = $this->postJson(route('assistant.ask'), [
            'message' => 'What is on the menu?',
        ]);

        $response->assertOk();
        Log::shouldHaveReceived('info')
            ->once()
            ->withArgs(function (string $message, array $context): bool {
                return $message === 'Menu assistant provider request succeeded.'
                    && ! str_contains(json_encode([$message, $context]), 'test-gemini-key-do-not-log');
            });
        Log::shouldHaveReceived('warning')
            ->once()
            ->withArgs(function (string $message, array $context): bool {
                return $message === 'Menu assistant provider request failed.'
                    && ! str_contains(json_encode([$message, $context]), 'test-gemini-key-do-not-log');
            });
    }

    /**
     * Test that a network timeout or connection failure returns HTTP 503 with a friendly message.
     */
    public function test_api_connection_exception_returns_friendly_503_message(): void
    {
        Log::spy();
        Http::fake(function () {
            throw new ConnectionException('Connection timed out');
        });

        $response = $this->postJson(route('assistant.ask'), [
            'message' => 'How do I order?',
        ]);

        $response->assertStatus(503)
            ->assertJson([
                'message' => 'The assistant cannot connect right now. Please try again shortly.',
            ]);

        $this->assertFailureLogged('connection_timeout');
    }

    public function test_non_timeout_connection_failure_is_logged_as_connection_failure(): void
    {
        Log::spy();
        Http::fake(function () {
            throw new ConnectionException('Could not resolve host');
        });

        $response = $this->postJson(route('assistant.ask'), [
            'message' => 'How do I order?',
        ]);

        $response->assertStatus(503)
            ->assertJson([
                'message' => 'The assistant cannot connect right now. Please try again shortly.',
            ]);

        $this->assertFailureLogged('connection_failure');
    }

    public function test_unexpected_request_exception_uses_generic_failure_handling(): void
    {
        Log::spy();
        Http::fake(function () {
            throw new RuntimeException('Internal detail must not reach the customer.');
        });

        $response = $this->postJson(route('assistant.ask'), [
            'message' => 'How do I order?',
        ]);

        $response->assertStatus(503)
            ->assertJson([
                'message' => 'The assistant is busy right now. You can still browse the menu or contact us.',
            ])
            ->assertDontSee('Internal detail must not reach the customer.');

        $this->assertFailureLogged('provider_error');
    }

    public function test_empty_provider_reply_is_logged_and_keeps_the_generic_message(): void
    {
        Log::spy();
        Http::fake([
            'https://generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [],
            ], 200),
        ]);

        $response = $this->postJson(route('assistant.ask'), [
            'message' => 'What is on the menu?',
        ]);

        $response->assertStatus(503)
            ->assertJson([
                'message' => 'The assistant is busy right now. You can still browse the menu or contact us.',
            ]);

        $this->assertFailureLogged('empty_response');
    }

    /**
     * Test that a missing API key returns HTTP 503 without calling Gemini.
     */
    public function test_missing_api_key_returns_friendly_503_message(): void
    {
        Log::spy();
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

        $this->assertFailureLogged('missing_api_key', false);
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

    private function assertFailureLogged(string $category, bool $hasDuration = true): void
    {
        Log::shouldHaveReceived('warning')
            ->atLeast()
            ->once()
            ->withArgs(function (string $message, array $context) use ($category, $hasDuration): bool {
                return $message === 'Menu assistant request failed.'
                    || $message === 'Menu assistant provider request failed.'
                    ? ($context['category'] ?? null) === $category
                        && (! $hasDuration || is_int($context['duration_ms'] ?? null))
                        && ! array_key_exists('error', $context)
                    : false;
            });
    }
}
