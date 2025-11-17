<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CompetitorDataService
{
    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = config('app.url', 'http://127.0.0.1:8000'); // ده اللينك الأساسي للـ Laravel
    }

    public function getCompetitorData(array $payload): ?array
    {
        try {
            $response = Http::timeout(30)->post("{$this->baseUrl}/competitor-data", $payload);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error("CompetitorData API failed", [
                'status' => $response->status(),
                'body'   => $response->body(),
            ]);

            return null;
        } catch (\Exception $e) {
            Log::error("CompetitorDataService error: " . $e->getMessage());
            return null;
        }
    }
}
