<?php

namespace App\Services\HealthScore\ScoringFactors;

use App\Models\Client;
use App\Services\HealthScore\ScoringFactorInterface;

/**
 * CommunicationCadenceFactor
 * 
 * Evaluates client health based on communication frequency and recency.
 * Detects silent disengagement.
 */
class CommunicationCadenceFactor implements ScoringFactorInterface
{
    public function calculate(Client $client, array $configuration = []): float
    {
        $silenceThresholdDays = $configuration['silence_threshold_days'] ?? 14;
        $severeSilenceDays = $configuration['severe_silence_days'] ?? 30;
        $expectedInteractionsPerMonth = $configuration['expected_interactions_per_month'] ?? 4;

        $daysSinceLastInteraction = $client->days_since_last_interaction;

        // No interaction data
        if ($daysSinceLastInteraction === null) {
            return 50; // Neutral/unknown
        }

        // Recent interaction - full score
        if ($daysSinceLastInteraction < $silenceThresholdDays) {
            return 100;
        }

        // Moderate silence - gradual penalty
        if ($daysSinceLastInteraction < $severeSilenceDays) {
            $penalty = (($daysSinceLastInteraction - $silenceThresholdDays) / 
                       ($severeSilenceDays - $silenceThresholdDays)) * 50;
            return 100 - $penalty;
        }

        // Severe silence - heavy penalty
        $excessDays = $daysSinceLastInteraction - $severeSilenceDays;
        $additionalPenalty = min(40, $excessDays * 2);
        
        return max(0, 50 - $additionalPenalty);
    }

    public function getDefaultWeight(): float
    {
        return 25.0; // 25% of total score
    }

    public function getExplanation(Client $client, float $score): string
    {
        $daysSince = $client->days_since_last_interaction;

        if ($daysSince === null) {
            return 'No communication history recorded.';
        }

        if ($daysSince === 0) {
            return 'Recent communication today.';
        }

        if ($daysSince <= 7) {
            return "Last interaction {$daysSince} days ago - healthy cadence.";
        }

        if ($daysSince <= 14) {
            return "Last interaction {$daysSince} days ago - monitor closely.";
        }

        if ($daysSince <= 30) {
            return "Warning: {$daysSince} days since last interaction - client may be disengaging.";
        }

        return "Critical: No contact for {$daysSince} days - immediate outreach recommended.";
    }

    public function getCategory(): string
    {
        return 'communication';
    }
}
