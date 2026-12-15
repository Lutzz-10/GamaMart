<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ChatbotTest extends TestCase
{
    use RefreshDatabase;

    public function test_chatbot_returns_ai_response_when_groq_succeeds(): void
    {
        Config::set('chatbot.groq.api_key', 'test-groq-key');

        Http::fake([
            'https://api.groq.com/*' => Http::response([
                'choices' => [
                    [
                        'message' => [
                            'content' => 'Halo! Anda bisa langsung memilih produk di halaman Katalog GAMA MART.',
                        ],
                    ],
                ],
            ], 200),
        ]);

        $response = $this->postJson(route('chatbot.message'), [
            'message' => 'Produk apa saja yang dijual di sini?',
        ]);

        $response->assertOk()
            ->assertJson([
                'reply' => 'Halo! Anda bisa langsung memilih produk di halaman Katalog GAMA MART.',
                'source' => 'ai',
            ])
            ->assertJsonStructure(['reply', 'source', 'suggestions']);
    }

    public function test_chatbot_falls_back_to_matching_template_when_groq_errors(): void
    {
        Config::set('chatbot.groq.api_key', 'test-groq-key');

        Http::fake([
            'https://api.groq.com/*' => Http::response(['error' => 'rate_limit_exceeded'], 429),
        ]);

        $response = $this->postJson(route('chatbot.message'), [
            'message' => 'Bagaimana metode pembayaran transfer bank?',
        ]);

        $response->assertOk()
            ->assertJsonPath('source', 'template');

        $this->assertStringContainsString('Transfer Bank Manual', (string) $response->json('reply'));
    }

    public function test_chatbot_returns_default_fallback_when_groq_errors_and_no_keyword_matches(): void
    {
        Config::set('chatbot.groq.api_key', 'test-groq-key');

        Http::fake([
            'https://api.groq.com/*' => Http::response(['error' => 'server_error'], 500),
        ]);

        $response = $this->postJson(route('chatbot.message'), [
            'message' => 'Cuaca hari ini bagaimana?',
        ]);

        $response->assertOk()
            ->assertJson([
                'reply' => config('chatbot.fallback_message'),
                'source' => 'fallback',
            ]);

        $this->assertNotEmpty($response->json('suggestions'));
    }

    public function test_chatbot_returns_template_directly_when_template_id_is_selected(): void
    {
        Config::set('chatbot.groq.api_key', 'test-groq-key');
        Http::fake();

        $response = $this->postJson(route('chatbot.message'), [
            'template_id' => 'cara_belanja',
        ]);

        $response->assertOk()
            ->assertJsonPath('source', 'template');

        $this->assertStringContainsString('Cara belanja di GAMA MART', (string) $response->json('reply'));
        Http::assertNothingSent();
    }

    public function test_chatbot_validates_empty_request(): void
    {
        $response = $this->postJson(route('chatbot.message'), []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['message']);
    }

    public function test_home_page_renders_chatbot_widget(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('id="gamamart-chatbot"', false)
            ->assertSee('Asisten GAMA MART', false)
            ->assertSee('Bagaimana cara belanja di GAMA MART?', false);
    }
}
