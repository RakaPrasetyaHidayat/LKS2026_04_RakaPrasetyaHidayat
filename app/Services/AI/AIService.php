<?php

namespace App\Services\AI;

use App\Services\AI\Contracts\AIProviderInterface;
use App\Repositories\ProductRepository;
use App\Repositories\CategoryRepository;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class AIService
{
    public function __construct(
        private AIProviderInterface $provider,
        private ProductRepository   $productRepository,
        private CategoryRepository  $categoryRepository,
    ) {}

    public function generate(string $prompt): string
    {
        return $this->callProvider($prompt, 'genericGenerate');
    }

    public function generateDescription(string $productName, string $category, ?string $keywords = null): string
    {
        $keywordPart = $keywords
            ? "Kata kunci tambahan: {$keywords}."
            : '';

        $prompt = <<<PROMPT
Kamu adalah copywriter profesional untuk marketplace UMKM Indonesia.

Buatkan deskripsi produk yang profesional, menarik, dan natural dalam Bahasa Indonesia untuk:
- Nama Produk: {$productName}
- Kategori: {$category}
{$keywordPart}

Ketentuan:
- Panjang 3–5 paragraf
- Gaya penulisan marketplace (Tokopedia/Shopee)
- Tonjolkan keunggulan dan manfaat produk
- Gunakan bahasa yang persuasif namun natural
- Jangan gunakan bullet point, tulis dalam paragraf
- Jangan tambahkan judul atau label apapun, langsung tulis deskripsinya

Tulis deskripsi produk sekarang:
PROMPT;

        return $this->callProvider($prompt, 'generateDescription');
    }

    /**
     * @return array{seo_title: string, meta_description: string, keywords: string}
     */
    public function generateSeo(string $productName, string $category, ?string $description = null): array
    {
        $descPart = $description ? "Deskripsi singkat: {$description}" : '';

        $prompt = <<<PROMPT
Kamu adalah SEO specialist untuk marketplace UMKM Indonesia.

Buatkan konten SEO untuk produk berikut:
- Nama Produk: {$productName}
- Kategori: {$category}
{$descPart}

Hasilkan dalam format JSON yang valid (tanpa markdown, tanpa kode blok) seperti ini:
{"seo_title":"...","meta_description":"...","keywords":"..."}

Ketentuan:
- seo_title: maksimal 60 karakter, mengandung nama produk dan kategori
- meta_description: 120–160 karakter, deskriptif dan mengandung kata kunci utama
- keywords: 5–8 kata kunci dipisahkan koma, relevan dengan produk

Tulis hanya JSON, tidak ada teks lain:
PROMPT;

        $raw = $this->callProvider($prompt, 'generateSeo');
        $raw = $this->stripMarkdownFences($raw);

        $decoded = json_decode($raw, true);

        if (json_last_error() !== JSON_ERROR_NONE || ! is_array($decoded)) {
            Log::warning('[AIService] SEO response was not valid JSON', ['raw' => $raw]);
            return [
                'seo_title'        => $productName,
                'meta_description' => $raw,
                'keywords'         => $category,
            ];
        }

        return [
            'seo_title'        => $decoded['seo_title']        ?? $productName,
            'meta_description' => $decoded['meta_description'] ?? '',
            'keywords'         => $decoded['keywords']         ?? '',
        ];
    }

    /**
     * @return array{instagram: string, whatsapp: string, marketplace: string}
     */
    public function generateCaption(
        string  $productName,
        string  $category,
        ?float  $price       = null,
        ?string $description = null
    ): array {
        $pricePart = $price
            ? 'Harga: Rp ' . number_format($price, 0, ',', '.')
            : '';
        $descPart = $description ? "Deskripsi: {$description}" : '';

        $prompt = <<<PROMPT
Kamu adalah social media specialist untuk UMKM Indonesia.

Buatkan caption promosi untuk produk berikut:
- Nama Produk: {$productName}
- Kategori: {$category}
{$pricePart}
{$descPart}

Hasilkan dalam format JSON yang valid (tanpa markdown, tanpa kode blok) seperti ini:
{"instagram":"...","whatsapp":"...","marketplace":"..."}

Ketentuan:
- instagram: caption Instagram dengan emoji yang relevan, hashtag di akhir, maksimal 300 karakter
- whatsapp: teks promosi WhatsApp yang personal dan persuasif, maksimal 200 karakter
- marketplace: judul promosi marketplace yang menarik, maksimal 100 karakter

Tulis hanya JSON, tidak ada teks lain:
PROMPT;

        $raw     = $this->callProvider($prompt, 'generateCaption');
        $raw     = $this->stripMarkdownFences($raw);
        $decoded = json_decode($raw, true);

        if (json_last_error() !== JSON_ERROR_NONE || ! is_array($decoded)) {
            Log::warning('[AIService] Caption response was not valid JSON', ['raw' => $raw]);
            return [
                'instagram'   => $raw,
                'whatsapp'    => $raw,
                'marketplace' => $productName,
            ];
        }

        return [
            'instagram'   => $decoded['instagram']   ?? '',
            'whatsapp'    => $decoded['whatsapp']     ?? '',
            'marketplace' => $decoded['marketplace']  ?? '',
        ];
    }

    /**
     * @return array{recommended_category: string, reason: string, alternatives: array}
     */
    public function recommendCategory(string $productName): array
    {
        $names        = $this->categoryRepository->getAllNames();
        $categoryList = $names->isNotEmpty()
            ? $names->implode(', ')
            : 'Makanan, Minuman, Kerajinan, Fashion, Elektronik, Pertanian';

        $prompt = <<<PROMPT
Kamu adalah sistem rekomendasi kategori produk untuk katalog UMKM Indonesia.

Daftar kategori yang tersedia: {$categoryList}

Tentukan kategori terbaik untuk produk berikut:
- Nama Produk: {$productName}

Hasilkan dalam format JSON yang valid (tanpa markdown, tanpa kode blok) seperti ini:
{"recommended_category":"...","reason":"...","alternatives":["...","..."]}

Ketentuan:
- recommended_category: pilih dari daftar kategori yang tersedia, atau buat kategori baru jika tidak ada yang cocok
- reason: alasan singkat mengapa kategori ini dipilih (1–2 kalimat)
- alternatives: 2 kategori alternatif lainnya

Tulis hanya JSON, tidak ada teks lain:
PROMPT;

        $raw     = $this->callProvider($prompt, 'recommendCategory');
        $raw     = $this->stripMarkdownFences($raw);
        $decoded = json_decode($raw, true);

        if (json_last_error() !== JSON_ERROR_NONE || ! is_array($decoded)) {
            Log::warning('[AIService] Category recommendation was not valid JSON', ['raw' => $raw]);
            return [
                'recommended_category' => 'Umum',
                'reason'               => $raw,
                'alternatives'         => [],
            ];
        }

        return [
            'recommended_category' => $decoded['recommended_category'] ?? 'Umum',
            'reason'               => $decoded['reason']               ?? '',
            'alternatives'         => $decoded['alternatives']         ?? [],
        ];
    }

    /**
     * @return array{keywords: string, category_hint: string|null, sort_hint: string, ai_summary: string}
     */
    public function smartSearch(string $query): array
    {
        $names        = $this->categoryRepository->getAllNames();
        $categoryList = $names->isNotEmpty()
            ? $names->implode(', ')
            : 'Makanan, Minuman, Kerajinan, Fashion, Elektronik, Pertanian';

        $prompt = <<<PROMPT
Kamu adalah asisten pencarian produk untuk katalog UMKM Indonesia.

Daftar kategori yang tersedia: {$categoryList}

Pengguna mencari dengan kalimat natural: "{$query}"

Analisis query tersebut dan hasilkan dalam format JSON yang valid (tanpa markdown, tanpa kode blok):
{"keywords":"...","category_hint":"...","sort_hint":"...","ai_summary":"..."}

Ketentuan:
- keywords: kata kunci utama untuk pencarian produk (1–3 kata)
- category_hint: kategori yang paling relevan dari daftar yang tersedia, atau null jika tidak ada
- sort_hint: "latest", "price_asc", atau "price_desc"
- ai_summary: ringkasan singkat apa yang dicari pengguna dalam 1 kalimat Bahasa Indonesia

Tulis hanya JSON, tidak ada teks lain:
PROMPT;

        $raw     = $this->callProvider($prompt, 'smartSearch');
        $raw     = $this->stripMarkdownFences($raw);
        $decoded = json_decode($raw, true);

        if (json_last_error() !== JSON_ERROR_NONE || ! is_array($decoded)) {
            Log::warning('[AIService] Smart search response was not valid JSON', ['raw' => $raw]);
            return [
                'keywords'      => $query,
                'category_hint' => null,
                'sort_hint'     => 'latest',
                'ai_summary'    => "Mencari produk: {$query}",
            ];
        }

        return [
            'keywords'      => $decoded['keywords']      ?? $query,
            'category_hint' => $decoded['category_hint'] ?? null,
            'sort_hint'     => $decoded['sort_hint']      ?? 'latest',
            'ai_summary'    => $decoded['ai_summary']     ?? '',
        ];
    }

    public function chat(string $message): string
    {
        $totalProducts = $this->productRepository->countActive();
        $productSummary = $this->productRepository->getSummaryForAI(15);
        $names         = $this->categoryRepository->getAllNames();
        $categoryList  = $names->isNotEmpty()
            ? $names->implode(', ')
            : 'berbagai kategori';

        $prompt = <<<PROMPT
Kamu adalah asisten virtual untuk katalog produk UMKM Smart Umkm catalog.

Informasi katalog:
- Total produk aktif: {$totalProducts} produk
- Kategori tersedia: {$categoryList}
- Beberapa Daftar Produk:
{$productSummary}

Tugas kamu:
- Menjawab pertanyaan tentang produk UMKM
- Memberikan rekomendasi produk berdasarkan kebutuhan pengguna
- Membantu navigasi katalog
- Mempromosikan produk UMKM lokal terpilih

Aturan:
- Jawab dalam Bahasa Indonesia yang ramah dan natural
- Jika ditanya produk spesifik yang tidak kamu ketahui detailnya, arahkan pengguna untuk melihat katalog
- Jangan membuat informasi harga atau stok yang tidak akurat
- Maksimal 3 paragraf per jawaban
- Selalu positif dan membantu

Pertanyaan pengguna: {$message}

Jawaban:
PROMPT;

        return $this->callProvider($prompt, 'chat');
    }

    private function callProvider(string $prompt, string $feature): string
    {
        try {
            return $this->provider->generate($prompt);
        } catch (RuntimeException $e) {
            Log::error("[AIService] Feature '{$feature}' failed", ['error' => $e->getMessage()]);
            throw $e;
        }
    }

    private function stripMarkdownFences(string $text): string
    {
        $text = preg_replace('/```(?:json)?\s*/i', '', $text);
        $text = preg_replace('/```/', '', $text);
        return trim($text);
    }
}
