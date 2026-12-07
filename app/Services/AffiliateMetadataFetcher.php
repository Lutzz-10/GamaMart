<?php

namespace App\Services;

use DOMDocument;
use DOMXPath;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

class AffiliateMetadataFetcher
{
    /**
     * Fetch product metadata (name, price, description, image_url, store) from an affiliate URL.
     *
     * @return array{
     *     success: bool,
     *     partial: bool,
     *     message: string,
     *     data: array{
     *         name: ?string,
     *         price: ?int,
     *         description: ?string,
     *         image_url: ?string,
     *         affiliate_store: ?string
     *     }
     * }
     */
    public function fetch(string $url): array
    {
        $emptyData = [
            'name' => null,
            'price' => null,
            'description' => null,
            'image_url' => null,
            'affiliate_store' => $this->detectStoreFromUrl($url),
        ];

        try {
            $response = Http::timeout(8)
                ->withOptions(['allow_redirects' => ['max' => 5, 'track_redirects' => true]])
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36',
                    'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                    'Accept-Language' => 'id-ID,id;q=0.9,en-US;q=0.8,en;q=0.7',
                ])
                ->get($url);
        } catch (Throwable) {
            return [
                'success' => false,
                'partial' => false,
                'message' => 'Gagal terhubung ke tautan affiliate (timeout atau koneksi ditolak). Silakan isi data produk secara manual.',
                'data' => $emptyData,
            ];
        }

        $effectiveUri = (string) ($response->effectiveUri() ?? $url);
        $store = $this->detectStoreFromUrl($effectiveUri) ?? $emptyData['affiliate_store'];

        if ($response->failed()) {
            return [
                'success' => false,
                'partial' => false,
                'message' => 'Marketplace memblokir pengambilan data otomatis (HTTP '.$response->status().'). Silakan isi nama, harga, dan foto secara manual.',
                'data' => [...$emptyData, 'affiliate_store' => $store],
            ];
        }

        $html = $response->body();
        if (trim($html) === '') {
            return [
                'success' => false,
                'partial' => false,
                'message' => 'Halaman tautan tidak mengembalikan konten yang dapat dibaca. Silakan isi data produk secara manual.',
                'data' => [...$emptyData, 'affiliate_store' => $store],
            ];
        }

        $extracted = $this->parseHtml($html, $effectiveUri);
        $data = [
            'name' => $extracted['name'],
            'price' => $extracted['price'],
            'description' => $extracted['description'],
            'image_url' => $extracted['image_url'],
            'affiliate_store' => $store,
        ];

        $hasAnyCoreField = $data['name'] !== null || $data['price'] !== null || $data['image_url'] !== null;

        if (! $hasAnyCoreField) {
            return [
                'success' => false,
                'partial' => false,
                'message' => 'Data produk tidak ditemukan pada halaman tersebut (kemungkinan memerlukan login atau verifikasi anti-bot marketplace). Silakan isi secara manual.',
                'data' => $data,
            ];
        }

        $missing = [];
        if ($data['name'] === null) {
            $missing[] = 'nama produk';
        }
        if ($data['price'] === null) {
            $missing[] = 'harga';
        }
        if ($data['image_url'] === null) {
            $missing[] = 'foto produk';
        }

        if ($missing !== []) {
            return [
                'success' => true,
                'partial' => true,
                'message' => 'Sebagian data berhasil diambil, tetapi '.implode(', ', $missing).' tidak ditemukan otomatis. Silakan lengkapi secara manual.',
                'data' => $data,
            ];
        }

        return [
            'success' => true,
            'partial' => false,
            'message' => 'Data produk berhasil diambil otomatis. Periksa kembali sebelum menyimpan.',
            'data' => $data,
        ];
    }

    /**
     * Parse HTML document for OpenGraph, meta tags, and JSON-LD Product schema.
     *
     * @return array{name: ?string, price: ?int, description: ?string, image_url: ?string}
     */
    private function parseHtml(string $html, string $baseUrl): array
    {
        $previousErrorState = libxml_use_internal_errors(true);

        $dom = new DOMDocument;
        $dom->loadHTML('<?xml encoding="utf-8" ?>'.$html, LIBXML_NOERROR | LIBXML_NOWARNING);
        libxml_clear_errors();
        libxml_use_internal_errors($previousErrorState);

        $xpath = new DOMXPath($dom);

        $jsonLd = $this->extractFromJsonLd($xpath);

        $name = $jsonLd['name']
            ?? $this->metaContent($xpath, 'property', 'og:title')
            ?? $this->metaContent($xpath, 'name', 'twitter:title')
            ?? $this->titleText($xpath);

        $description = $jsonLd['description']
            ?? $this->metaContent($xpath, 'property', 'og:description')
            ?? $this->metaContent($xpath, 'name', 'description');

        $rawPrice = $jsonLd['price']
            ?? $this->metaContent($xpath, 'property', 'product:price:amount')
            ?? $this->metaContent($xpath, 'property', 'og:price:amount')
            ?? $this->metaContent($xpath, 'itemprop', 'price');

        $imageUrl = $jsonLd['image_url']
            ?? $this->metaContent($xpath, 'property', 'og:image')
            ?? $this->metaContent($xpath, 'name', 'twitter:image');

        return [
            'name' => $this->cleanText($name, 255),
            'price' => $this->normalizePrice($rawPrice),
            'description' => $this->cleanText($description, 2000),
            'image_url' => $this->resolveImageUrl($imageUrl, $baseUrl),
        ];
    }

    /**
     * @return array{name: ?string, price: ?string, description: ?string, image_url: ?string}
     */
    private function extractFromJsonLd(DOMXPath $xpath): array
    {
        $result = [
            'name' => null,
            'price' => null,
            'description' => null,
            'image_url' => null,
        ];

        $scripts = $xpath->query('//script[@type="application/ld+json"]');
        if ($scripts === false) {
            return $result;
        }

        foreach ($scripts as $script) {
            $decoded = json_decode(trim($script->textContent), true);
            if (! is_array($decoded)) {
                continue;
            }

            $product = $this->findProductNode($decoded);
            if ($product === null) {
                continue;
            }

            $result['name'] = is_string($product['name'] ?? null) ? $product['name'] : null;
            $result['description'] = is_string($product['description'] ?? null) ? $product['description'] : null;

            $image = $product['image'] ?? null;
            if (is_string($image)) {
                $result['image_url'] = $image;
            } elseif (is_array($image) && is_string($image[0] ?? null)) {
                $result['image_url'] = $image[0];
            }

            $offers = $product['offers'] ?? null;
            if (is_array($offers)) {
                $offer = isset($offers[0]) && is_array($offers[0]) ? $offers[0] : $offers;
                $priceCandidate = $offer['price'] ?? $offer['lowPrice'] ?? null;
                if (is_numeric($priceCandidate) || is_string($priceCandidate)) {
                    $result['price'] = (string) $priceCandidate;
                }
            }

            break;
        }

        return $result;
    }

    /**
     * @param  array<mixed>  $node
     * @return ?array<string, mixed>
     */
    private function findProductNode(array $node): ?array
    {
        $type = $node['@type'] ?? null;
        if ($type === 'Product' || (is_array($type) && in_array('Product', $type, true))) {
            return $node;
        }

        if (isset($node['@graph']) && is_array($node['@graph'])) {
            foreach ($node['@graph'] as $item) {
                if (is_array($item)) {
                    $found = $this->findProductNode($item);
                    if ($found !== null) {
                        return $found;
                    }
                }
            }
        }

        if (array_is_list($node)) {
            foreach ($node as $item) {
                if (is_array($item)) {
                    $found = $this->findProductNode($item);
                    if ($found !== null) {
                        return $found;
                    }
                }
            }
        }

        return null;
    }

    private function metaContent(DOMXPath $xpath, string $attribute, string $value): ?string
    {
        $nodes = $xpath->query(sprintf('//meta[@%s="%s"]/@content', $attribute, $value));
        if ($nodes === false || $nodes->length === 0) {
            return null;
        }

        $content = trim((string) $nodes->item(0)?->nodeValue);

        return $content !== '' ? $content : null;
    }

    private function titleText(DOMXPath $xpath): ?string
    {
        $nodes = $xpath->query('//title');
        if ($nodes === false || $nodes->length === 0) {
            return null;
        }

        $title = trim((string) $nodes->item(0)?->textContent);

        return $title !== '' ? $title : null;
    }

    private function cleanText(?string $text, int $maxLength): ?string
    {
        if ($text === null) {
            return null;
        }

        $normalized = trim(preg_replace('/\s+/', ' ', html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?? '');
        if ($normalized === '') {
            return null;
        }

        return Str::limit($normalized, $maxLength, '');
    }

    private function normalizePrice(?string $rawPrice): ?int
    {
        if ($rawPrice === null) {
            return null;
        }

        $trimmed = trim($rawPrice);
        if ($trimmed === '') {
            return null;
        }

        if (preg_match('/^\d+(\.\d{1,2})?$/', $trimmed) === 1) {
            $value = (int) round((float) $trimmed);

            return $value > 0 ? $value : null;
        }

        $digitsOnly = preg_replace('/[^\d]/', '', $trimmed) ?? '';
        if ($digitsOnly === '') {
            return null;
        }

        $value = (int) $digitsOnly;

        return $value > 0 ? $value : null;
    }

    private function resolveImageUrl(?string $imageUrl, string $baseUrl): ?string
    {
        if ($imageUrl === null || trim($imageUrl) === '') {
            return null;
        }

        $trimmed = trim($imageUrl);
        if (Str::startsWith($trimmed, '//')) {
            return 'https:'.$trimmed;
        }

        if (filter_var($trimmed, FILTER_VALIDATE_URL) !== false) {
            return $trimmed;
        }

        if (Str::startsWith($trimmed, '/')) {
            $parts = parse_url($baseUrl);
            if (isset($parts['scheme'], $parts['host'])) {
                return $parts['scheme'].'://'.$parts['host'].$trimmed;
            }
        }

        return null;
    }

    private function detectStoreFromUrl(string $url): ?string
    {
        $host = Str::lower((string) parse_url($url, PHP_URL_HOST));
        if ($host === '') {
            return null;
        }

        $storeMap = [
            'shopee.co.id' => 'Shopee',
            'shope.ee' => 'Shopee',
            'tokopedia.com' => 'Tokopedia',
            'tokopedia.link' => 'Tokopedia',
            'lazada.co.id' => 'Lazada',
            'blibli.com' => 'Blibli',
            'tiktok.com' => 'TikTok Shop',
            'bukalapak.com' => 'Bukalapak',
        ];

        foreach ($storeMap as $domain => $storeName) {
            if ($host === $domain || Str::endsWith($host, '.'.$domain)) {
                return $storeName;
            }
        }

        $cleanHost = Str::replaceFirst('www.', '', $host);
        $firstSegment = Str::before($cleanHost, '.');

        return $firstSegment !== '' ? Str::title($firstSegment) : null;
    }
}
