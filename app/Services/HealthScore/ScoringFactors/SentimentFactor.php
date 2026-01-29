<?php

namespace App\Services\HealthScore\ScoringFactors;

use App\Models\Client;
use App\Services\HealthScore\ScoringFactorInterface;

/**
 * SentimentFactor
 * 
 * Evaluates client health based on interaction sentiment.
 * Tracks negativity trends.
 */
class SentimentFactor implements ScoringFactorInterface
{
    public function calculate(Client $client, array $configuration = []): float
    {
        $timeWindow = $configuration['time_window_days'] ?? 60;
        $negativePenalty = $configuration['negative_penalty'] ?? 15;
        $mixedPenalty = $configuration['mixed_penalty'] ?? 5;

        $interactions = $client->interactions()
            ->where('interaction_date', '>=', now()->subDays($timeWindow))
            ->get();

        if ($interactions->isEmpty()) {
            return 100; // Neutral if no data
        }

        $score = 100;
        $negativeCount = $interactions->where('sentiment', 'negative')->count();
        $mixedCount = $interactions->where('sentiment', 'mixed')->count();

        // Apply penalties
        $score -= ($negativeCount * $negativePenalty);
        $score -= ($mixedCount * $mixedPenalty);

        return max(0, min(100, $score));
    }

    public function getDefaultWeight(): float
    {
        return 20.0; // 20% of total score
    }

    public function getExplanation(Client $client, float $score): string
    {
        $recentInteractions = $client->interactions()
            ->where('interaction_date', '>=', now()->subDays(60))
            ->get();

        $negativeCount = $recentInteractions->where('sentiment', 'negative')->count();
        $positiveCount = $recentInteractions->where('sentiment', 'positive')->count();

        if ($recentInteractions->isEmpty()) {
            return 'No sentiment data available.';
        }

        if ($negativeCount === 0 && $positiveCount > 0) {
            return 'All recent interactions were positive.';
        }

        if ($negativeCount > 0) {
            return "{$negativeCount} negative interaction(s) detected - client satisfaction may be declining.";
        }

        return 'Sentiment is mostly neutral or positive.';
    }

    public function getCategory(): string
    {
        return 'sentiment';
    }
}
