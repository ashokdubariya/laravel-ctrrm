<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ScoringRule;
use App\Models\Tenant;

class DefaultScoringRulesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tenants = Tenant::all();

        foreach ($tenants as $tenant) {
            // Delete existing rules for this tenant to avoid duplicates
            ScoringRule::where('tenant_id', $tenant->id)->delete();

            // Commitment Success Rate (30%)
            ScoringRule::create([
                'tenant_id' => $tenant->id,
                'rule_name' => 'Commitment Success Rate',
                'factor_key' => 'commitment_success_rate',
                'weight' => 30,
                'thresholds' => [
                    'excellent' => 95,  // >= 95% = 100 points
                    'good' => 85,       // >= 85% = 80 points
                    'warning' => 70,    // >= 70% = 60 points
                    'critical' => 50,   // < 50% = 40 points
                ],
                'is_active' => true,
            ]);

            // Interaction Frequency (25%)
            ScoringRule::create([
                'tenant_id' => $tenant->id,
                'rule_name' => 'Interaction Frequency',
                'factor_key' => 'interaction_frequency',
                'weight' => 25,
                'thresholds' => [
                    'excellent' => 7,   // <= 7 days since last interaction = 100 points
                    'good' => 14,       // <= 14 days = 80 points
                    'warning' => 30,    // <= 30 days = 60 points
                    'critical' => 45,   // > 45 days = 30 points
                ],
                'is_active' => true,
            ]);

            // Response Time (20%)
            ScoringRule::create([
                'tenant_id' => $tenant->id,
                'rule_name' => 'Response Time',
                'factor_key' => 'response_time',
                'weight' => 20,
                'thresholds' => [
                    'excellent' => 4,   // <= 4 hours avg response = 100 points
                    'good' => 12,       // <= 12 hours = 80 points
                    'warning' => 24,    // <= 24 hours = 60 points
                    'critical' => 48,   // > 48 hours = 40 points
                ],
                'is_active' => true,
            ]);

            // Relationship Duration (15%)
            ScoringRule::create([
                'tenant_id' => $tenant->id,
                'rule_name' => 'Relationship Duration',
                'factor_key' => 'relationship_duration',
                'weight' => 15,
                'thresholds' => [
                    'excellent' => 365, // >= 365 days = 100 points
                    'good' => 180,      // >= 180 days = 80 points
                    'fair' => 90,       // >= 90 days = 60 points
                    'new' => 30,        // < 30 days = 50 points
                ],
                'is_active' => true,
            ]);

            // Sentiment Score (10%)
            ScoringRule::create([
                'tenant_id' => $tenant->id,
                'rule_name' => 'Sentiment Score',
                'factor_key' => 'sentiment_score',
                'weight' => 10,
                'thresholds' => [
                    'positive' => 100,  // Majority positive = 100 points
                    'neutral' => 70,    // Neutral = 70 points
                    'mixed' => 50,      // Mixed = 50 points
                    'negative' => 30,   // Negative = 30 points
                ],
                'is_active' => true,
            ]);
        }
    }
}
