<?php

namespace App\Services\HealthScore;

/**
 * ScoringFactorInterface
 * 
 * Contract for all health score calculation factors.
 * Allows pluggable scoring logic.
 */
interface ScoringFactorInterface
{
    /**
     * Calculate the score contribution for this factor.
     * 
     * @param \App\Models\Client $client
     * @param array $configuration Factor-specific configuration
     * @return float Score between 0-100
     */
    public function calculate(\App\Models\Client $client, array $configuration = []): float;

    /**
     * Get the default weight for this factor.
     * 
     * @return float Weight percentage (e.g., 30.0 for 30%)
     */
    public function getDefaultWeight(): float;

    /**
     * Get human-readable explanation of the score.
     * 
     * @param \App\Models\Client $client
     * @param float $score
     * @return string
     */
    public function getExplanation(\App\Models\Client $client, float $score): string;

    /**
     * Get the category this factor belongs to.
     * 
     * @return string
     */
    public function getCategory(): string;
}
