<?php

namespace Database\Factories;

use App\Models\Alert;
use App\Models\Client;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

class AlertFactory extends Factory
{
    protected $model = Alert::class;

    public function definition(): array
    {
        return [
            'tenant_id' => function (array $attributes) {
                // If client_id is provided and is numeric, use the client's tenant_id
                if (isset($attributes['client_id']) && is_numeric($attributes['client_id'])) {
                    $client = Client::find($attributes['client_id']);
                    return $client ? $client->tenant_id : Tenant::factory();
                }
                return Tenant::factory();
            },
            'client_id' => Client::factory(),
            'alert_type' => fake()->randomElement(['health_drop', 'commitment_missed', 'no_interaction', 'contract_expiry']),
            'severity' => fake()->randomElement(['info', 'warning', 'critical']),
            'title' => fake()->sentence(),
            'message' => fake()->paragraph(),
            'acknowledged_at' => function (array $attributes) {
                return fake()->boolean(30) ? fake()->dateTimeBetween('-7 days', 'now') : null;
            },
            'acknowledged_by' => null,
            'is_read' => fake()->boolean(30),
        ];
    }

    public function critical(): static
    {
        return $this->state(fn (array $attributes) => [
            'severity' => 'critical',
            'alert_type' => 'health_drop',
        ]);
    }

    public function acknowledged(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_read' => true,
            'acknowledged_at' => fake()->dateTimeBetween('-7 days', 'now'),
        ]);
    }

    public function unacknowledged(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_read' => false,
            'acknowledged_at' => null,
        ]);
    }
}
