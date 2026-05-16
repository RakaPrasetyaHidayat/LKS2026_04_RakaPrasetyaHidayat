<?php

namespace App\Services\AI\Contracts;

interface AIProviderInterface
{
    /**
     * Send a prompt to the AI provider and get a response.
     */
    public function generate(string $prompt): string;

    /**
     * Get the provider name.
     */
    public function getProviderName(): string;
}
