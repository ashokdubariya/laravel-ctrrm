<?php

namespace Database\Factories;

use App\Models\HealthScore;
use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;

class HealthScoreFactory extends Factory
{
    protected $model = HealthScore::class;

    public function definition(): array
    {
        $score = fake()->numberBetween(0, 100);
        $client = Client::factory()->create();
        
        return [
            'tenant_id' => $client->tenant_id,
            'client_id' => $client->id,
            'score' => $score,
            'previous_score' => fake()->numberBetween(max(0, $score - 20), min(100, $score + 20)),
            'factors' => [
                'commitment_performance' => fake()->numberBetween(0, 100),
                'communication_cadence' => fake()->numberBetween(0, 100),
                'sentiment' => fake()->numberBetween(0, 100),
            ],
        ];
    }

    public function forClient(Client $client): static
    {
        return $this->state(fn (array $attributes) => [
            'tenant_id' => $client->tenant_id,
            'client_id' => $client->id,
        ]);
    }
}
