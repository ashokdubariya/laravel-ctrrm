<?php

namespace App\Services\HealthScore;

use App\Models\Client;
use App\Models\HealthScoreHistory;
use App\Models\ScoringRule;
use App\Services\HealthScore\ScoringFactors\CommitmentPerformanceFactor;
use App\Services\HealthScore\ScoringFactors\CommunicationCadenceFactor;
use App\Services\HealthScore\ScoringFactors\SentimentFactor;

/**
 * HealthScoreCalculator
 * 
 * Main service for calculating client relationship health scores.
 * Uses configurable weighted factors for transparent scoring.
 */
class HealthScoreCalculator
{
    protected array $factors = [];
    protected Client $client;

    public function __construct()
    {
        // Register all available scoring factors
        $this->registerFactors();
    }

    /**
     * Register all scoring factors.
     */
    protected function registerFactors(): void
    {
        $this->factors = [
            'commitment' => new CommitmentPerformanceFactor(),
            'communication' => new CommunicationCadenceFactor(),
            'sentiment' => new SentimentFactor(),
            // Additional factors can be added here
        ];
    }

    /**
     * Calculate health score for a client.
     */
    public function calculateScore(Client $client): array
    {
        $this->client = $client;

        // Get scoring rules for this tenant
        $rules = ScoringRule::where('tenant_id', $client->tenant_id)
            ->where('is_active', true)
            ->get();

        // If no custom rules, use defaults
        if ($rules->isEmpty()) {
            return $this->calculateWithDefaults();
        }

        return $this->calculateWithRules($rules);
    }

    /**
     * Calculate score using default weights.
     */
    protected function calculateWithDefaults(): array
    {
        $totalScore = 0;
        $totalWeight = 0;
        $factorDetails = [];

        foreach ($this->factors as $key => $factor) {
            $factorScore = $factor->calculate($this->client);
            $weight = $factor->getDefaultWeight();

            $weightedScore = ($factorScore * $weight) / 100;
            $totalScore += $weightedScore;
            $totalWeight += $weight;

            $factorDetails[$key] = [
                'raw_score' => round($factorScore, 2),
                'weight' => $weight,
                'weighted_score' => round($weightedScore, 2),
                'explanation' => $factor->getExplanation($this->client, $factorScore),
            ];
        }

        // Normalize to 0-100
        $finalScore = $totalWeight > 0 ? ($totalScore / $totalWeight) * 100 : 100;

        return [
            'score' => round($finalScore),
            'factors' => $factorDetails,
            'calculated_at' => now()->toISOString(),
        ];
    }

    /**
     * Calculate score using custom tenant rules.
     */
    protected function calculateWithRules($rules): array
    {
        $totalScore = 0;
        $totalWeight = 0;
        $factorDetails = [];

        foreach ($rules as $rule) {
            $factorKey = $rule->category;

            if (!isset($this->factors[$factorKey])) {
                continue; // Skip unknown factors
            }

            $factor = $this->factors[$factorKey];
            $factorScore = $factor->calculate($this->client, $rule->configuration ?? []);
            $weight = $rule->weight;

            $weightedScore = ($factorScore * $weight) / 100;
            $totalScore += $weightedScore;
            $totalWeight += $weight;

            $factorDetails[$factorKey] = [
                'raw_score' => round($factorScore, 2),
                'weight' => $weight,
                'weighted_score' => round($weightedScore, 2),
                'explanation' => $factor->getExplanation($this->client, $factorScore),
            ];
        }

        // Normalize to 0-100
        $finalScore = $totalWeight > 0 ? ($totalScore / $totalWeight) * 100 : 100;

        return [
            'score' => round($finalScore),
            'factors' => $factorDetails,
            'calculated_at' => now()->toISOString(),
        ];
    }

    /**
     * Calculate and save score to client.
     */
    public function calculateAndSave(Client $client): int
    {
        $result = $this->calculateScore($client);
        $newScore = $result['score'];
        $previousScore = $client->health_score;

        // Update client score
        $client->update(['health_score' => $newScore]);

        // Save to history
        HealthScoreHistory::create([
            'tenant_id' => $client->tenant_id,
            'client_id' => $client->id,
            'score' => $newScore,
            'previous_score' => $previousScore,
            'factors' => $result['factors'],
        ]);

        return $newScore;
    }

    /**
     * Get health status from score.
     */
    public static function getHealthStatus(int $score): string
    {
        return match(true) {
            $score >= 80 => 'healthy',
            $score >= 60 => 'warning',
            $score >= 40 => 'high_risk',
            default => 'critical',
        };
    }

    /**
     * Check if score change should trigger alert.
     */
    public static function shouldTriggerAlert(int $oldScore, int $newScore): bool
    {
        $drop = $oldScore - $newScore;

        // Alert if drop is 20+ points
        if ($drop >= 20) {
            return true;
        }

        // Alert if crossing critical threshold
        if ($oldScore >= 60 && $newScore < 60) {
            return true;
        }

        return false;
    }
}
