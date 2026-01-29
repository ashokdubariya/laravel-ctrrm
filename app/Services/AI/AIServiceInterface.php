<?php

namespace App\Services\AI;

use App\Models\Client;

/**
 * AIServiceInterface
 * 
 * Contract for all AI service providers.
 * Ensures system works without AI (via NullAIService).
 */
interface AIServiceInterface
{
    /**
     * Predict churn probability for a client.
     * 
     * @param Client $client
     * @return array ['probability' => float, 'confidence' => float, 'factors' => array]
     */
    public function predictChurn(Client $client): array;

    /**
     * Generate explanation for health score change.
     * 
     * @param Client $client
     * @param int $oldScore
     * @param int $newScore
     * @param array $factors
     * @return string Plain English explanation
     */
    public function explainScoreChange(Client $client, int $oldScore, int $newScore, array $factors): string;

    /**
     * Generate relationship summary.
     * 
     * @param Client $client
     * @return string Executive summary
     */
    public function summarizeRelationship(Client $client): string;

    /**
     * Suggest recovery actions for at-risk client.
     * 
     * @param Client $client
     * @return array List of suggested actions
     */
    public function suggestRecoveryActions(Client $client): array;

    /**
     * Detect unusual patterns in client behavior.
     * 
     * @param Client $client
     * @return array Detected patterns
     */
    public function detectPatterns(Client $client): array;

    /**
     * Check if AI service is available and configured.
     * 
     * @return bool
     */
    public function isAvailable(): bool;
}
