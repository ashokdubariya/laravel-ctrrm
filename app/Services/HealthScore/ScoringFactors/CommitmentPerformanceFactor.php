<?php

namespace App\Services\HealthScore\ScoringFactors;

use App\Models\Client;
use App\Services\HealthScore\ScoringFactorInterface;

/**
 * CommitmentPerformanceFactor
 * 
 * Evaluates client health based on commitment success rate.
 * This is often the most important factor for relationship trust.
 */
class CommitmentPerformanceFactor implements ScoringFactorInterface
{
    public function calculate(Client $client, array $configuration = []): float
    {
        $timeWindow = $configuration['time_window_days'] ?? 90;
        $missedPenalty = $configuration['missed_penalty'] ?? 20;
        $latePenalty = $configuration['late_penalty'] ?? 10;
        $highImpactMultiplier = $configuration['high_impact_multiplier'] ?? 2.0;

        // Get commitments within time window
        $commitments = $client->commitments()
            ->where('created_at', '>=', now()->subDays($timeWindow))
            ->whereIn('status', ['completed_on_time', 'completed_late', 'missed'])
            ->get();

        if ($commitments->isEmpty()) {
            return 100; // No commitments = neutral score
        }

        $score = 100;
        $penalties = 0;

        foreach ($commitments as $commitment) {
            $penalty = 0;

            if ($commitment->status === 'missed') {
                $penalty = $missedPenalty;
            } elseif ($commitment->status === 'completed_late') {
                $penalty = $latePenalty;
            }

            // Apply multiplier for high-impact commitments
            if ($commitment->impact_level === 'high') {
                $penalty *= $highImpactMultiplier;
            }

            $penalties += $penalty;
        }

        // Calculate final score
        $score -= $penalties;

        return max(0, min(100, $score));
    }

    public function getDefaultWeight(): float
    {
        return 30.0; // 30% of total score
    }

    public function getExplanation(Client $client, float $score): string
    {
        $totalCommitments = $client->commitments()
            ->whereIn('status', ['completed_on_time', 'completed_late', 'missed'])
            ->count();

        $missedCount = $client->commitments()
            ->where('status', 'missed')
            ->count();

        $lateCount = $client->commitments()
            ->where('status', 'completed_late')
            ->count();

        if ($totalCommitments === 0) {
            return 'No commitment history available.';
        }

        if ($score >= 90) {
            return "Excellent commitment performance. {$totalCommitments} commitments tracked with minimal issues.";
        }

        if ($score >= 70) {
            return "Good commitment performance with {$lateCount} late deliveries out of {$totalCommitments}.";
        }

        if ($score >= 50) {
            return "Concerning: {$missedCount} missed and {$lateCount} late commitments out of {$totalCommitments}.";
        }

        return "Critical: Multiple missed commitments ({$missedCount}) impacting trust.";
    }

    public function getCategory(): string
    {
        return 'commitment';
    }
}
