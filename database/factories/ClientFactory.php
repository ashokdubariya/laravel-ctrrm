<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Client>
 */
class ClientFactory extends Factory
{
    protected $model = Client::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $companyName = fake()->company();
        
        return [
            'tenant_id' => Tenant::factory(),
            'name' => $companyName,
            'company_name' => $companyName,
            'primary_contact_name' => fake()->name(),
            'email' => fake()->companyEmail(),
            'tier' => fake()->randomElement(['bronze', 'silver', 'gold', 'platinum']),
            'primary_contact_phone' => fake()->phoneNumber(),
            'owner_id' => User::factory(),
            'engagement_type' => fake()->randomElement(['retainer', 'project', 'support', 'consulting', 'custom']),
            'relationship_start_date' => fake()->dateTimeBetween('-2 years', '-1 month'),
            'contract_value' => fake()->randomFloat(2, 5000, 200000),
            'industry' => fake()->randomElement([
                'Technology', 'Finance', 'Healthcare', 'E-commerce', 
                'Manufacturing', 'Education', 'Real Estate', 'Media'
            ]),
            'status' => fake()->randomElement(['active', 'active', 'active', 'paused', 'at_risk']),
            'health_score' => fake()->numberBetween(40, 100),
            'current_health_score' => fake()->numberBetween(40, 100),
            'last_interaction_at' => fake()->dateTimeBetween('-30 days', 'now'),
            'notes' => fake()->boolean(30) ? fake()->paragraph() : null,
        ];
    }

    /**
     * Indicate that the client is active.
     */
    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'active',
            'health_score' => fake()->numberBetween(70, 100),
        ]);
    }

    /**
     * Indicate that the client is at risk.
     */
    public function atRisk(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'at_risk',
            'health_score' => fake()->numberBetween(30, 60),
            'last_interaction_date' => fake()->dateTimeBetween('-60 days', '-30 days'),
        ]);
    }

    /**
     * Indicate that the client has churned.
     */
    public function churned(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'churned',
            'health_score' => fake()->numberBetween(0, 40),
            'last_interaction_date' => fake()->dateTimeBetween('-120 days', '-60 days'),
        ]);
    }

    /**
     * Indicate that the client is paused.
     */
    public function paused(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'paused',
        ]);
    }
}
