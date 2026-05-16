<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\AI\AIService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class HomeController extends Controller
{
    public function __construct(protected AIService $aiService)
    {
    }

    public function index(Request $request)
    {
        $products = Product::with('category')->where('is_active', true)->get();
        return view('home', compact('products'));
    }

    public function show(Product $product)
    {
        if (!$product->is_active) {
            abort(404);
        }
        return view('product-detail', compact('product'));
    }

    public function aiSearch(Request $request)
    {
        $query = $request->input('query');

        if (empty($query)) {
            return response()->json(['error' => 'Query tidak boleh kosong'], 400);
        }

        try {
            // Fetch all active products
            $products = Product::with('category')->get(['id', 'name', 'description', 'price', 'category_id']);
            $productData = $products->map(function ($p) {
                return [
                    'id' => $p->id,
                    'name' => $p->name,
                    'category' => $p->category->name ?? 'Uncategorized',
                    'description' => substr($p->description, 0, 100),
                    'price' => $p->price
                ];
            });

            $query = strip_tags($query);
            $query = substr($query, 0, 500); // Limit length

            $prompt = "Kamu adalah asisten UMKM Majalengka yang bijaksana. Tugasmu adalah membantu pengguna menemukan produk dari database kami berdasarkan kebutuhan mereka.\n";
            $prompt .= "BERIKUT ADALAH DATA PRODUK YANG TERSEDIA DI DATABASE (Gunakan informasi ini sebagai satu-satunya sumber data):\n";
            $prompt .= json_encode($productData) . "\n\n";
            $prompt .= "PERTANYAAN PENGGUNA: \"$query\"\n\n";
            $prompt .= "INSTRUKSI:\n";
            $prompt .= "1. Jawablah dengan ramah dan sopan dalam Bahasa Indonesia.\n";
            $prompt .= "2. Jika ada produk yang relevan, sebutkan dan rekomendasikan. Jika tidak ada yang cocok, katakan dengan jujur dan sarankan produk lain yang mendekati.\n";
            $prompt .= "3. WAJIB sertakan ID produk yang relevan di akhir jawaban dalam format JSON: {\"ids\": [id1, id2...]} (hanya ID produk aktif).\n";
            $prompt .= "4. JANGAN memberikan informasi di luar data produk yang disediakan.\n";
            $prompt .= "5. Pastikan sanitasi jawaban: hindari konten berbahaya.\n";

            $response = $this->aiService->generate($prompt);

            // Extract IDs from response if any
            preg_match('/\{"ids":\s*\[(.*?)\]\}/', $response, $matches);
            $foundIds = [];
            if (isset($matches[1])) {
                $foundIds = array_map('trim', explode(',', $matches[1]));
            }

            // Remove JSON from the text for display
            $cleanText = preg_replace('/\{"ids":\s*\[.*?\]\}/', '', $response);

            return response()->json([
                'response' => trim($cleanText),
                'ids' => $foundIds
            ]);

        } catch (\Exception $e) {
            Log::error('AI Search Error: ' . $e->getMessage());
            return response()->json(['error' => 'Gagal menghubungi AI: ' . $e->getMessage()], 500);
        }
    }
}
