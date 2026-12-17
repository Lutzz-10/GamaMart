<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class ChatbotService
{
    /**
     * Generate a chatbot response using template selection, Groq AI, or template fallback.
     *
     * @param  array<int, array{role: string, content: string}>  $history
     * @return array{
     *     reply: string,
     *     source: string,
     *     suggestions: array<int, array{id: string, question: string}>
     * }
     */
    public function reply(string $message, ?string $templateId = null, array $history = []): array
    {
        if ($templateId !== null && $templateId !== '') {
            $template = $this->findTemplateById($templateId);

            if ($template !== null) {
                return [
                    'reply' => $template['answer'],
                    'source' => 'template',
                    'suggestions' => $this->getSuggestions($template['id']),
                ];
            }
        }

        $aiReply = $this->askGroq($message, $history);

        if ($aiReply !== null) {
            return [
                'reply' => $aiReply,
                'source' => 'ai',
                'suggestions' => $this->getSuggestions(),
            ];
        }

        $matchedTemplate = $this->matchTemplateByKeywords($message);

        if ($matchedTemplate !== null) {
            return [
                'reply' => $matchedTemplate['answer'],
                'source' => 'template',
                'suggestions' => $this->getSuggestions($matchedTemplate['id']),
            ];
        }

        return [
            'reply' => (string) config('chatbot.fallback_message'),
            'source' => 'fallback',
            'suggestions' => $this->getSuggestions(),
        ];
    }

    /**
     * Return all configured quick-reply template questions.
     *
     * @return array<int, array{id: string, question: string}>
     */
    public function getSuggestions(?string $excludeId = null): array
    {
        $templates = config('chatbot.templates', []);
        $suggestions = [];

        foreach ($templates as $template) {
            if (! is_array($template) || empty($template['id']) || empty($template['question'])) {
                continue;
            }

            if ($excludeId !== null && $template['id'] === $excludeId) {
                continue;
            }

            $suggestions[] = [
                'id' => (string) $template['id'],
                'question' => (string) $template['question'],
            ];
        }

        return $suggestions;
    }

    /**
     * Call the Groq Chat Completions API and return the assistant reply, or null on failure.
     *
     * @param  array<int, array{role: string, content: string}>  $history
     */
    private function askGroq(string $message, array $history = []): ?string
    {
        $apiKey = (string) config('chatbot.groq.api_key', '');

        if ($apiKey === '') {
            return null;
        }

        $endpoint = (string) config('chatbot.groq.endpoint', 'https://api.groq.com/openai/v1/chat/completions');
        $model = (string) config('chatbot.groq.model', 'llama-3.1-8b-instant');
        $timeout = max(3, (int) config('chatbot.groq.timeout', 10));
        $maxTokens = max(100, (int) config('chatbot.groq.max_tokens', 450));
        $temperature = (float) config('chatbot.groq.temperature', 0.4);

        $messages = [
            [
                'role' => 'system',
                'content' => $this->buildSystemPrompt(),
            ],
        ];

        foreach (array_slice($history, -6) as $item) {
            $role = $item['role'] ?? '';
            $content = trim((string) ($item['content'] ?? ''));

            if (! in_array($role, ['user', 'assistant'], true) || $content === '') {
                continue;
            }

            $messages[] = [
                'role' => $role,
                'content' => mb_substr($content, 0, 500),
            ];
        }

        $messages[] = [
            'role' => 'user',
            'content' => $message,
        ];

        try {
            $response = $this->sendGroqCompletion($endpoint, $apiKey, $model, $messages, $maxTokens, $temperature, $timeout);

            if ($response->status() === 404) {
                $fallbackModel = $this->resolveAvailableGroqModel($apiKey, $endpoint, $timeout, $model);

                if ($fallbackModel !== null) {
                    $response = $this->sendGroqCompletion($endpoint, $apiKey, $fallbackModel, $messages, $maxTokens, $temperature, $timeout);

                    if (! $response->successful()) {
                        Cache::forget('chatbot.groq.discovered_model');
                    }
                }
            }

            if (! $response->successful()) {
                Log::warning('Chatbot Groq API returned non-success status.', [
                    'status' => $response->status(),
                    'model' => $model,
                    'body' => mb_substr($response->body(), 0, 500),
                ]);

                return null;
            }

            $content = $response->json('choices.0.message.content');

            if (! is_string($content) || trim($content) === '') {
                return null;
            }

            return $this->cleanReplyText($content);
        } catch (Throwable $exception) {
            Log::warning('Chatbot Groq API request failed.', [
                'error' => $exception->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * Send a chat completion request to Groq.
     *
     * @param  array<int, array{role: string, content: string}>  $messages
     */
    private function sendGroqCompletion(
        string $endpoint,
        string $apiKey,
        string $model,
        array $messages,
        int $maxTokens,
        float $temperature,
        int $timeout,
    ): Response {
        return Http::withToken($apiKey)
            ->timeout($timeout)
            ->acceptJson()
            ->post($endpoint, [
                'model' => $model,
                'messages' => $messages,
                'max_tokens' => $maxTokens,
                'temperature' => $temperature,
            ]);
    }

    /**
     * Discover an accessible chat model from Groq /models when the configured model returns 404.
     */
    private function resolveAvailableGroqModel(string $apiKey, string $endpoint, int $timeout, string $failedModel): ?string
    {
        $modelsUrl = preg_replace('#/chat/completions$#', '/models', $endpoint);

        if (! is_string($modelsUrl) || $modelsUrl === $endpoint) {
            return null;
        }

        try {
            return Cache::remember('chatbot.groq.discovered_model', 3600, function () use ($apiKey, $modelsUrl, $timeout, $failedModel): ?string {
                $response = Http::withToken($apiKey)
                    ->timeout($timeout)
                    ->acceptJson()
                    ->get($modelsUrl);

                if (! $response->successful()) {
                    return null;
                }

                $preferred = [
                    'qwen/qwen3.8-27b',
                    'openai/gpt-oss-20b',
                    'openai/gpt-oss-120b',
                    'llama-3.1-8b-instant',
                    'llama-3.3-70b-versatile',
                    'meta-llama/llama-4-scout-17b-16e-instruct',
                    'qwen/qwen3-32b',
                    'allam-2-7b',
                ];

                $availableIds = collect($response->json('data', []))
                    ->pluck('id')
                    ->filter(fn ($id): bool => is_string($id) && $id !== $failedModel)
                    ->filter(fn (string $id): bool => ! str_contains($id, 'whisper') && ! str_contains($id, 'guard') && ! str_contains($id, 'tts'))
                    ->values();

                foreach ($preferred as $candidate) {
                    if ($availableIds->contains($candidate)) {
                        return $candidate;
                    }
                }

                return $availableIds->first();
            });
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * Build a grounded system prompt describing GAMA MART and current catalog highlights.
     */
    private function buildSystemPrompt(): string
    {
        $storeContext = $this->getStoreContext();

        return implode("\n", [
            'Kamu adalah asisten virtual toko online GAMA MART.',
            'Aturan gaya bahasa:',
            '- Jawab dengan bahasa Indonesia yang ramah, natural, singkat, dan langsung ke inti (cukup 2-4 kalimat atau poin pendek).',
            '- DILARANG menggunakan format Markdown apa pun seperti **tebal**, *miring*, # judul, atau `kode`. Gunakan teks biasa saja.',
            '- Jangan menulis path URL mentah seperti (/products) atau (/account/orders), cukup sebut nama halamannya seperti "halaman Katalog" atau "menu Riwayat Pesanan".',
            'Informasi toko GAMA MART:',
            '- Produk Sendiri: dibeli lewat keranjang dan checkout di website ini dengan pembayaran Transfer Bank Manual dan unggah bukti transfer.',
            '- Produk Affiliate: produk pilihan dari marketplace terpercaya, saat diklik pembeli diarahkan ke toko resmi di marketplace tersebut.',
            '- Cek status pesanan: setelah login, buka menu Akun > Riwayat Pesanan.',
            '- Produk fashion memiliki info stok per ukuran dan panduan ukuran (size chart) jika tersedia di halaman produk.',
            '- Jika pertanyaan di luar info toko atau soal stok/promo spesifik yang tidak tercantum, sampaikan singkat dan arahkan ke halaman Katalog.',
            $storeContext,
        ]);
    }

    /**
     * Strip residual Markdown formatting so replies render cleanly as plain text.
     */
    private function cleanReplyText(string $text): string
    {
        $cleaned = preg_replace('/\*\*(.*?)\*\*/s', '$1', $text) ?? $text;
        $cleaned = preg_replace('/__(.*?)__/s', '$1', $cleaned) ?? $cleaned;
        $cleaned = preg_replace('/`([^`]*)`/', '$1', $cleaned) ?? $cleaned;
        $cleaned = preg_replace('/^\s{0,3}#{1,6}\s+/m', '', $cleaned) ?? $cleaned;
        $cleaned = preg_replace('/\n{3,}/', "\n\n", $cleaned) ?? $cleaned;

        return trim($cleaned);
    }

    /**
     * Load a lightweight cached summary of active categories and products.
     */
    private function getStoreContext(): string
    {
        try {
            return Cache::remember('chatbot.store_context', 300, function (): string {
                $categories = Category::query()
                    ->orderBy('name')
                    ->limit(10)
                    ->pluck('name')
                    ->all();

                $products = Product::active()
                    ->withActivePromotions()
                    ->latest()
                    ->limit(8)
                    ->get()
                    ->map(function (Product $product): string {
                        $price = number_format($product->effectivePrice(), 0, ',', '.');
                        $label = $product->type === Product::TYPE_AFFILIATE ? 'Affiliate' : 'GAMA MART';

                        return "{$product->name} (Rp{$price}, {$label})";
                    })
                    ->all();

                $parts = [];

                if ($categories !== []) {
                    $parts[] = 'Kategori tersedia: '.implode(', ', $categories).'.';
                }

                if ($products !== []) {
                    $parts[] = 'Contoh produk aktif: '.implode('; ', $products).'.';
                }

                return implode("\n", $parts);
            });
        } catch (Throwable) {
            return '';
        }
    }

    /**
     * @return array{id: string, question: string, keywords: array<int, string>, answer: string}|null
     */
    private function findTemplateById(string $id): ?array
    {
        foreach (config('chatbot.templates', []) as $template) {
            if (is_array($template) && ($template['id'] ?? null) === $id) {
                return $template;
            }
        }

        return null;
    }

    /**
     * @return array{id: string, question: string, keywords: array<int, string>, answer: string}|null
     */
    private function matchTemplateByKeywords(string $message): ?array
    {
        $normalized = mb_strtolower(trim($message));

        if ($normalized === '') {
            return null;
        }

        $bestTemplate = null;
        $bestScore = 0;

        foreach (config('chatbot.templates', []) as $template) {
            if (! is_array($template)) {
                continue;
            }

            $score = 0;

            foreach ($template['keywords'] ?? [] as $keyword) {
                $kw = mb_strtolower((string) $keyword);

                if ($kw !== '' && str_contains($normalized, $kw)) {
                    $score += mb_strlen($kw);
                }
            }

            if ($score > $bestScore) {
                $bestScore = $score;
                $bestTemplate = $template;
            }
        }

        return $bestTemplate;
    }
}
