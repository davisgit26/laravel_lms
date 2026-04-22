<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PredictionService
{
    private string $baseUrl;

    public function __construct()
    {
        // Python API runs on port 8001
        $this->baseUrl = config('services.prediction_api.url', 'http://localhost:8001');
    }

    // ─── Check if Python API is running ──────────────────────────────────────
    public function isReady(): bool
    {
        try {
            $response = Http::timeout(5)->get("{$this->baseUrl}/api/v1/status");
            return $response->successful() &&
                   $response->json('status') === 'ready';
        } catch (\Exception $e) {
            return false;
        }
    }

    // ─── Get model status ─────────────────────────────────────────────────────
    public function getStatus(): array
    {
        try {
            $response = Http::timeout(5)->get("{$this->baseUrl}/api/v1/status");
            if ($response->successful()) {
                return $response->json();
            }
            return ['status' => 'error', 'message' => 'API returned error'];
        } catch (\Exception $e) {
            return ['status' => 'offline', 'message' => $e->getMessage()];
        }
    }

    // ─── Predict for a single student ────────────────────────────────────────
    public function predictStudent(int $studentId, string $model = null): ?array
    {
        try {
            $url = "{$this->baseUrl}/api/v1/predict/{$studentId}";
            if ($model) {
                $url .= "?model=" . urlencode($model);
            }

            $response = Http::timeout(30)->post($url);

            if ($response->successful()) {
                return $response->json();
            }

            Log::warning("[PredictionService] Failed for student {$studentId}: " .
                         $response->body());
            return null;

        } catch (\Exception $e) {
            Log::error("[PredictionService] Error for student {$studentId}: " .
                       $e->getMessage());
            return null;
        }
    }

    // ─── Predict for all active students ─────────────────────────────────────
    public function predictBatch(string $model = null): array
    {
        try {
            $url = "{$this->baseUrl}/api/v1/predict/batch";
            if ($model) {
                $url .= "?model=" . urlencode($model);
            }

            // Batch prediction can take a while — 120 second timeout
            $response = Http::timeout(120)->post($url);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error("[PredictionService] Batch prediction failed: " .
                       $response->body());
            return ['total' => 0, 'predictions' => [], 'error' => $response->body()];

        } catch (\Exception $e) {
            Log::error("[PredictionService] Batch error: " . $e->getMessage());
            return ['total' => 0, 'predictions' => [], 'error' => $e->getMessage()];
        }
    }

    // ─── Get model comparison results ────────────────────────────────────────
    public function getResults(): array
    {
        try {
            $response = Http::timeout(10)->get("{$this->baseUrl}/api/v1/results");
            if ($response->successful()) {
                return $response->json();
            }
            return [];
        } catch (\Exception $e) {
            return [];
        }
    }
}
