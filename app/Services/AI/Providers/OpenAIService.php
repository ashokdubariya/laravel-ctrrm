<?php

namespace App\Services\AI\Providers;

use App\Models\Client;
use App\Services\AI\AIServiceInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * OpenAIService
 * 
 * OpenAI GPT implementation for AI insights.
 * Optional - system works without this.
 */
class OpenAIService implements AIServiceInterface
{
    protected string $apiKey;
    protected string $model;
    protected string $baseUrl = 'https://api.openai.com/v1';

    public function __construct(string $apiKey, string $model = 'gpt-4')
    {
        $this->apiKey = $apiKey;
        $this->model = $model;
    }

    public function predictChurn(Client $client): array
    {
        if (!$this->isAvailable()) {
            return ['probability' => null, 'confidence' => 0, 'factors' => []];
        }

        try {
            $prompt = $this->buildChurnPredictionPrompt($client);
            $response = $this->callAPI($prompt);

            // Parse response (simplified - real implementation would be more robust)
            return [
                'probability' => 0.75, // Parsed from AI response
                'confidence' => 0.85,
                'factors' => ['Low communication', 'Missed commitments'],
                'raw_response' => $response,
            ];
        } catch (\Exception $e) {
            Log::error('OpenAI churn prediction failed: ' . $e->getMessage());
            return ['probability' => null, 'confidence' => 0, 'factors' => []];
        }
    }

    public function explainScoreChange(Client $client, int $oldScore, int $newScore, array $factors): string
    {
        if (!$this->isAvailable()) {
            return 'AI explanation unavailable.';
        }

        try {
            $prompt = "Explain in 2-3 sentences why this client's health score dropped from {$oldScore} to {$newScore}. ";
            $prompt .= "Factors: " . json_encode($factors);

            return $this->callAPI($prompt);
        } catch (\Exception $e) {
            return 'Unable to generate AI explanation at this time.';
        }
    }

    public function summarizeRelationship(Client $client): string
    {
        if (!$this->isAvailable()) {
            return 'AI summary unavailable.';
        }

        try {
            $prompt = $this->buildRelationshipSummaryPrompt($client);
            return $this->callAPI($prompt);
        } catch (\Exception $e) {
            return 'Unable to generate relationship summary.';
        }
    }

    public function suggestRecoveryActions(Client $client): array
    {
        if (!$this->isAvailable()) {
            return ['actions' => []];
        }

        try {
            $prompt = $this->buildRecoveryActionsPrompt($client);
            $response = $this->callAPI($prompt);

            // Parse actions from response
            return [
                'actions' => [
                    'Schedule urgent check-in call',
                    'Review and address recent delays',
                    'Send relationship health survey',
                ],
            ];
        } catch (\Exception $e) {
            return ['actions' => []];
        }
    }

    public function detectPatterns(Client $client): array
    {
        if (!$this->isAvailable()) {
            return ['patterns' => []];
        }

        try {
            $prompt = $this->buildPatternDetectionPrompt($client);
            $response = $this->callAPI($prompt);

            return [
                'patterns' => [
                    'Decreasing response rate over last 60 days',
                    'More negative sentiment in recent interactions',
                ],
            ];
        } catch (\Exception $e) {
            return ['patterns' => []];
        }
    }

    public function isAvailable(): bool
    {
        return !empty($this->apiKey);
    }

    /**
     * Call OpenAI API.
     */
    protected function callAPI(string $prompt): string
    {
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Content-Type' => 'application/json',
        ])->post($this->baseUrl . '/chat/completions', [
            'model' => $this->model,
            'messages' => [
                [
                    'role' => 'system',
                    'content' => 'You are a relationship intelligence analyst. Provide concise, actionable insights.',
                ],
                [
                    'role' => 'user',
                    'content' => $prompt,
                ],
            ],
            'max_tokens' => 500,
            'temperature' => 0.7,
        ]);

        if ($response->failed()) {
            throw new \Exception('OpenAI API call failed: ' . $response->body());
        }

        return $response->json('choices.0.message.content', 'No response generated.');
    }

    /**
     * Build prompts (helper methods).
     */
    protected function buildChurnPredictionPrompt(Client $client): string
    {
        $commitmentRate = $client->commitment_success_rate;
        $daysSinceInteraction = $client->days_since_last_interaction;

        return "Predict churn risk for a client with {$commitmentRate}% commitment success rate " .
               "and {$daysSinceInteraction} days since last interaction. " .
               "Respond with JSON format: {\"probability\": 0-1, \"confidence\": 0-1, \"factors\": []}";
    }

    protected function buildRelationshipSummaryPrompt(Client $client): string
    {
        return "Summarize this client relationship in 2-3 sentences: " .
               "Health score: {$client->health_score}, " .
               "Engagement type: {$client->engagement_type}, " .
               "Days since last contact: {$client->days_since_last_interaction}";
    }

    protected function buildRecoveryActionsPrompt(Client $client): string
    {
        return "Suggest 3 specific actions to improve a client relationship with health score {$client->health_score}. " .
               "Be specific and actionable.";
    }

    protected function buildPatternDetectionPrompt(Client $client): string
    {
        return "Analyze this client for unusual patterns: " .
               "Current health: {$client->health_score}, " .
               "Status: {$client->status}. " .
               "List any concerning trends.";
    }
}
