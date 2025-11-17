<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MLPricingService
{
    protected string $baseUrl;

    public function __construct()
    {
        // خليه في env
        $this->baseUrl = config('services.ml_pricing.url', 'http://127.0.0.1:8000');
    }

    public function predict(array $product): ?array
    {
        try {
            $response = Http::timeout(60)->post("{$this->baseUrl}/predict", $product);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error("Prediction failed", [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return null;
        } catch (\Exception $e) {
            Log::error("MLPricingService error: " . $e->getMessage());
            return null;
        }
    }

    public function predictBatch(array $products): ?array
    {
        try {
            $response = Http::timeout(60)->post("{$this->baseUrl}/predict-batch", $products);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error("Batch prediction failed", [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return null;
        } catch (\Exception $e) {
            Log::error("MLPricingService error: " . $e->getMessage());
            return null;
        }
    }

    public function health(): ?array
    {
        try {
            $response = Http::get("{$this->baseUrl}/health");
            return $response->json();
        } catch (\Exception $e) {
            Log::error("Health check failed: " . $e->getMessage());
            return null;
        }
    }
}
