<?php

namespace Database\Factories;

use App\Models\Interaction;
use App\Models\Tenant;
use App\Models\Client;
use App\Models\User;
use App\Models\Commitment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Interaction>
 */
class InteractionFactory extends Factory
{
    protected $model = Interaction::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = fake()->randomElement(['call', 'email', 'meeting', 'support_ticket', 'chat', 'other']);
        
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
            'logged_by' => User::factory(),
            'type' => $type,
            'interaction_date' => fake()->dateTimeBetween('-60 days', 'now'),
            'duration_minutes' => in_array($type, ['meeting', 'call']) 
                ? fake()->numberBetween(15, 180) 
                : null,
            'summary' => fake()->paragraph(),
            'participants' => in_array($type, ['meeting']) 
                ? fake()->words(fake()->numberBetween(2, 5)) 
                : null,
            'response_time_hours' => in_array($type, ['email', 'chat', 'support_ticket']) 
                ? fake()->randomFloat(2, 0.5, 48) 
                : null,
            'sentiment' => fake()->randomElement(['positive', 'neutral', 'negative', 'mixed']),
            'follow_up_required' => fake()->boolean(30),
            'commitment_id' => fake()->boolean(20) ? Commitment::factory() : null,
        ];
    }

    /**
     * Indicate that the interaction is a meeting.
     */
    public function meeting(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'meeting',
            'duration_minutes' => fake()->numberBetween(30, 120),
            'participants' => fake()->words(fake()->numberBetween(2, 5)),
            'response_time_hours' => null,
        ]);
    }

    /**
     * Indicate that the interaction is an email.
     */
    public function email(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'email',
            'duration_minutes' => null,
            'participants' => null,
            'response_time_hours' => fake()->randomFloat(2, 0.5, 24),
        ]);
    }

    /**
     * Indicate that the interaction has positive sentiment.
     */
    public function positive(): static
    {
        return $this->state(fn (array $attributes) => [
            'sentiment' => 'positive',
        ]);
    }

    /**
     * Indicate that the interaction has negative sentiment.
     */
    public function negative(): static
    {
        return $this->state(fn (array $attributes) => [
            'sentiment' => 'negative',
            'follow_up_required' => true,
        ]);
    }

    /**
     * Indicate that the interaction requires follow-up.
     */
    public function requiresFollowUp(): static
    {
        return $this->state(fn (array $attributes) => [
            'follow_up_required' => true,
        ]);
    }
}
