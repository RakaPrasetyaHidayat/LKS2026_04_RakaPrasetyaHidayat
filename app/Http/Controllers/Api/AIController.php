<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AIChatRequest;
use App\Http\Requests\AIRecommendCategoryRequest;
use App\Http\Requests\AISearchRequest;
use App\Http\Requests\GenerateCaptionRequest;
use App\Http\Requests\GenerateDescriptionRequest;
use App\Http\Requests\GenerateSeoRequest;
use App\Services\AI\AIService;
use Illuminate\Http\JsonResponse;
use RuntimeException;

class AIController extends Controller
{
    public function __construct(private AIService $aiService) {}
    public function generateDescription(GenerateDescriptionRequest $request): JsonResponse
    {
        try {
            $result = $this->aiService->generateDescription(
                productName: $request->input('product_name'),
                category:    $request->input('category'),
                keywords:    $request->input('keywords'),
            );

            return response()->json([
                'success' => true,
                'message' => 'Deskripsi produk berhasil dibuat',
                'data'    => [
                    'description' => $result,
                ],
            ]);
        } catch (RuntimeException $e) {
            return $this->aiError($e->getMessage());
        }
    }


    public function generateSeo(GenerateSeoRequest $request): JsonResponse
    {
        try {
            $result = $this->aiService->generateSeo(
                productName: $request->input('product_name'),
                category:    $request->input('category'),
                description: $request->input('description'),
            );

            return response()->json([
                'success' => true,
                'message' => 'Konten SEO berhasil dibuat',
                'data'    => $result,
            ]);
        } catch (RuntimeException $e) {
            return $this->aiError($e->getMessage());
        }
    }

    public function generateCaption(GenerateCaptionRequest $request): JsonResponse
    {
        try {
            $result = $this->aiService->generateCaption(
                productName: $request->input('product_name'),
                category:    $request->input('category'),
                price:       $request->input('price'),
                description: $request->input('description'),
            );

            return response()->json([
                'success' => true,
                'message' => 'Caption promosi berhasil dibuat',
                'data'    => $result,
            ]);
        } catch (RuntimeException $e) {
            return $this->aiError($e->getMessage());
        }
    }

    
    public function recommendCategory(AIRecommendCategoryRequest $request): JsonResponse
    {
        try {
            $result = $this->aiService->recommendCategory(
                productName: $request->input('product_name'),
            );

            return response()->json([
                'success' => true,
                'message' => 'Rekomendasi kategori berhasil dibuat',
                'data'    => $result,
            ]);
        } catch (RuntimeException $e) {
            return $this->aiError($e->getMessage());
        }
    }

   
    public function search(AISearchRequest $request): JsonResponse
    {
        try {
            $result = $this->aiService->smartSearch(
                query: $request->input('query'),
            );

            return response()->json([
                'success' => true,
                'message' => 'Pencarian AI berhasil diproses',
                'data'    => $result,
            ]);
        } catch (RuntimeException $e) {
            return $this->aiError($e->getMessage());
        }
    }

    public function chat(AIChatRequest $request): JsonResponse
    {
        try {
            $reply = $this->aiService->chat(
                message: $request->input('message'),
            );

            return response()->json([
                'success' => true,
                'message' => 'Pesan berhasil diproses',
                'data'    => [
                    'reply' => $reply,
                ],
            ]);
        } catch (RuntimeException $e) {
            return $this->aiError($e->getMessage());
        }
    }

    private function aiError(string $message): JsonResponse
    {
        $userMessage = match (true) {
            str_contains($message, 'API key')    => 'Konfigurasi AI tidak valid. Hubungi administrator.',
            str_contains($message, 'quota')      => 'Kuota AI telah habis. Coba lagi nanti.',
            str_contains($message, 'timed out')  => 'Layanan AI tidak merespons. Coba lagi.',
            str_contains($message, 'Malformed')  => 'Respons AI tidak valid. Coba lagi.',
            default                              => 'Layanan AI sedang tidak tersedia. Coba lagi nanti.',
        };

        return response()->json([
            'success' => false,
            'message' => $userMessage,
            'errors'  => ['ai' => [$message]],
        ], 503);
    }
}
