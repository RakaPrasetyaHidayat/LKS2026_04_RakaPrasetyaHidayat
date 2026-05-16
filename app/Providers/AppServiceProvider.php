<?php

namespace App\Providers;

use App\Services\AI\AIService;
use App\Services\AI\GeminiService;
use App\Services\AI\Contracts\AIProviderInterface;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(AIProviderInterface::class, GeminiService::class);

        $this->app->singleton(AIService::class, function ($app) {
            return new AIService(
                $app->make(AIProviderInterface::class),
                $app->make(\App\Repositories\ProductRepository::class),
                $app->make(\App\Repositories\CategoryRepository::class),
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
