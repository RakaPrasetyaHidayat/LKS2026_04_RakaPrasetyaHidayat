<?php

namespace App\Services\AI;

use App\Services\AI\Contracts\AIProviderInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class GeminiService implements AIProviderInterface
{
    private string $apiKey;
    private string $model;
    private string $baseUrl = 'https://generativelanguage.googleapis.com/v1beta/models';

    public function __construct()
    {
        $this->apiKey = config('services.gemini.api_key', '');
        $this->model  = config('services.gemini.model', 'gemini-2.0-flash');
    }

    /**
     * Send a prompt to Gemini and return the text response.
     *
     * @throws RuntimeException
     */
    public function generate(string $prompt): string
    {
        if (empty($this->apiKey)) {
            Log::error('[GeminiService] API key is not configured.');
            throw new RuntimeException('Gemini API key is not configured.');
        }

        $url = "{$this->baseUrl}/{$this->model}:generateContent?key={$this->apiKey}";

        $startTime = microtime(true);

        Log::info('[GeminiService] Sending request', [
            'model'         => $this->model,
            'prompt_length' => strlen($prompt),
        ]);

        try {
            $response = Http::timeout(30)
                ->retry(2, 500, function ($exception) {
                    return $exception instanceof \Illuminate\Http\Client\ConnectionException;
                })
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])
                ->post($url, [
                    'contents' => [
                        [
                            'parts' => [
                                ['text' => $prompt],
                            ],
                        ],
                    ],
                    'generationConfig' => [
                        'temperature'     => 0.7,
                        'maxOutputTokens' => 1024,
                    ],
                ]);

            $elapsed = round((microtime(true) - $startTime) * 1000);

            Log::info('[GeminiService] Response received', [
                'status'      => $response->status(),
                'elapsed_ms'  => $elapsed,
            ]);

            if ($response->status() === 401) {
                Log::error('[GeminiService] Invalid API key.');
                throw new RuntimeException('Invalid Gemini API key. Please check your GEMINI_API_KEY configuration.');
            }

            if ($response->status() === 429) {
                Log::warning('[GeminiService] Quota exceeded.');
                throw new RuntimeException('Gemini API quota exceeded. Please try again later.');
            }

            if ($response->failed()) {
                $body = $response->json();
                $errorMessage = $body['error']['message'] ?? 'Unknown Gemini API error';
                Log::error('[GeminiService] API error', [
                    'status'  => $response->status(),
                    'message' => $errorMessage,
                ]);
                throw new RuntimeException("Gemini API error: {$errorMessage}");
            }

            $data = $response->json();

            $text = $data['candidates'][0]['content']['parts'][0]['text'] ?? null;

            if ($text === null) {
                Log::error('[GeminiService] Malformed response', ['body' => $data]);
                throw new RuntimeException('Malformed response from Gemini API.');
            }

            return trim($text);

        } catch (RuntimeException $e) {
            throw $e;
        } catch (\Illuminate\Http\Client\RequestException $e) {
            $status = $e->response?->status();
            if ($status === 429) {
                Log::warning('[GeminiService] Quota exceeded (RequestException).');
                throw new RuntimeException('Gemini API quota exceeded. Please try again later.');
            }
            if ($status === 401) {
                Log::error('[GeminiService] Invalid API key (RequestException).');
                throw new RuntimeException('Invalid Gemini API key. Please check your configuration.');
            }
            Log::error('[GeminiService] HTTP error', ['status' => $status, 'error' => $e->getMessage()]);
            throw new RuntimeException('Gemini API returned an error: ' . $e->getMessage());
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::error('[GeminiService] Connection timeout', ['error' => $e->getMessage()]);
            throw new RuntimeException('Connection to Gemini API timed out. Please try again.');
        } catch (\Exception $e) {
            Log::error('[GeminiService] Unexpected error', ['error' => $e->getTraceAsString(), 'message' => $e->getMessage()]);
            throw new RuntimeException('An unexpected error occurred while contacting the AI service.');
        }
    }

    public function getProviderName(): string
    {
        return 'gemini';
    }
}
