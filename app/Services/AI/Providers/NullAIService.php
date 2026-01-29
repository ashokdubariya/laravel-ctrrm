<?php

namespace App\Services\AI\Providers;

use App\Models\Client;
use App\Services\AI\AIServiceInterface;

/**
 * NullAIService
 * 
 * Null Object Pattern implementation for AI services.
 * Allows system to function perfectly without AI.
 * Returns safe default values.
 */
class NullAIService implements AIServiceInterface
{
    public function predictChurn(Client $client): array
    {
        return [
            'probability' => null,
            'confidence' => 0,
            'factors' => [],
            'message' => 'AI insights are not enabled for this account.',
        ];
    }

    public function explainScoreChange(Client $client, int $oldScore, int $newScore, array $factors): string
    {
        return 'AI-powered explanations are not enabled. Review the scoring factors tab for detailed breakdown.';
    }

    public function summarizeRelationship(Client $client): string
    {
        return 'AI-powered summaries are not enabled. Review the timeline and interactions for relationship history.';
    }

    public function suggestRecoveryActions(Client $client): array
    {
        return [
            'message' => 'AI-powered recovery suggestions are not enabled.',
            'actions' => [],
        ];
    }

    public function detectPatterns(Client $client): array
    {
        return [
            'message' => 'AI-powered pattern detection is not enabled.',
            'patterns' => [],
        ];
    }

    public function isAvailable(): bool
    {
        return false;
    }
}
