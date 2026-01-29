<?php

namespace App\Services;

use App\Models\Client;
use App\Models\Commitment;
use App\Models\Interaction;
use App\Models\HealthScore;
use App\Models\ScoringRule;
use Illuminate\Support\Facades\DB;

class HealthScoreService
{
    /**
     * Get scoring weights for the client's tenant.
     */
    protected function getWeights(int $tenantId): array
    {
        $rules = ScoringRule::where('tenant_id', $tenantId)
            ->where('is_active', true)
            ->get()
            ->pluck('weight', 'factor_key')
            ->toArray();
            
        // Default weights if not configured
        return array_merge([
            'commitment_fulfillment' => 30,
            'interaction_frequency' => 25,
            'interaction_sentiment' => 20,
            'engagement_level' => 15,
            'response_time' => 10,
        ], $rules);
    }

    /**
     * Calculate health score for a client based on commitments and interactions.
     */
    public function calculateHealthScore(Client $client): int
    {
        $weights = $this->getWeights($client->tenant_id);
        $score = 100; // Start with perfect score
        
        // Factor 1: Commitment Fulfillment (weighted)
        $missedCommitments = $client->commitments()
            ->where('status', 'missed')
            ->get();
            
        foreach ($missedCommitments as $commitment) {
            $impact = $this->getMissedCommitmentImpact($commitment->priority);
            $weightedImpact = ($impact * ($weights['commitment_fulfillment'] ?? 30)) / 30;
            $score -= $weightedImpact;
        }
        
        // Factor 2: Interaction Frequency (weighted - inactivity decreases score)
        if ($client->last_interaction_at) {
            $daysSinceLastInteraction = now()->diffInDays($client->last_interaction_at);
            $inactivityImpact = 0;
            
            if ($daysSinceLastInteraction >= 90) {
                $inactivityImpact = 30;
            } elseif ($daysSinceLastInteraction >= 60) {
                $inactivityImpact = 20;
            } elseif ($daysSinceLastInteraction >= 30) {
                $inactivityImpact = 10;
            }
            
            $weightedImpact = ($inactivityImpact * ($weights['interaction_frequency'] ?? 25)) / 25;
            $score -= $weightedImpact;
        }
        
        // Factor 3: Interaction Sentiment (weighted - negative interactions)
        $negativeInteractions = $client->interactions()
            ->where('sentiment', 'negative')
            ->where('interaction_date', '>=', now()->subDays(90))
            ->count();
            
        $sentimentImpact = $negativeInteractions * 5;
        $weightedImpact = ($sentimentImpact * ($weights['interaction_sentiment'] ?? 20)) / 20;
        $score -= $weightedImpact;
        
        // Factor 4: Positive Interactions (weighted - maintain/increase score)
        $recentPositiveInteractions = $client->interactions()
            ->where('sentiment', 'positive')
            ->where('interaction_date', '>=', now()->subDays(30))
            ->count();
            
        $positiveBoost = $recentPositiveInteractions * 2;
        $weightedBoost = ($positiveBoost * ($weights['engagement_level'] ?? 15)) / 15;
        $score += $weightedBoost;
        
        // Ensure score stays within 0-100 range
        $score = max(0, min(100, $score));
        
        // Save to history
        $previousScore = $client->current_health_score ?? $client->health_score ?? 75;
        
        HealthScore::create([
            'tenant_id' => $client->tenant_id,
            'client_id' => $client->id,
            'score' => $score,
            'previous_score' => $previousScore,
            'factors' => [
                'missed_commitments' => $missedCommitments->count(),
                'days_since_interaction' => $client->last_interaction_at ? now()->diffInDays($client->last_interaction_at) : null,
                'negative_interactions' => $negativeInteractions,
                'positive_interactions' => $recentPositiveInteractions,
                'weights_applied' => $weights,
            ],
        ]);
        
        // Update client's current score
        $client->update(['current_health_score' => $score]);
        
        return $score;
    }
    
    /**
     * Get the impact of a missed commitment based on priority.
     */
    protected function getMissedCommitmentImpact(string $priority): int
    {
        return match($priority) {
            'critical' => 25,
            'high' => 15,
            'medium' => 10,
            'low' => 5,
            default => 10,
        };
    }
    
    /**
     * Get risk level based on health score.
     */
    public function getRiskLevel(int $score): string
    {
        if ($score >= 85) {
            return 'low';
        } elseif ($score >= 65) {
            return 'medium';
        } elseif ($score >= 45) {
            return 'high';
        } else {
            return 'critical';
        }
    }
    
    /**
     * Manually set a client's health score.
     */
    public function setManualScore(Client $client, int $score, string $reason): void
    {
        $score = max(0, min(100, $score));
        $previousScore = $client->current_health_score ?? $client->health_score ?? 75;
        
        HealthScore::create([
            'tenant_id' => $client->tenant_id,
            'client_id' => $client->id,
            'score' => $score,
            'previous_score' => $previousScore,
            'notes' => 'Manual override: ' . $reason,
        ]);
        
        $client->update(['current_health_score' => $score]);
    }
}
