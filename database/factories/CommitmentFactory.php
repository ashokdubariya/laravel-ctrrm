<?php

namespace Database\Factories;

use App\Models\Commitment;
use App\Models\Tenant;
use App\Models\Client;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Commitment>
 */
class CommitmentFactory extends Factory
{
    protected $model = Commitment::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $status = fake()->randomElement(['pending', 'in_progress', 'completed_on_time', 'completed_late', 'missed']);
        $dueDate = fake()->dateTimeBetween('-30 days', '+30 days');
        
        // For completed statuses, ensure due date is in the past
        if (in_array($status, ['completed_on_time', 'completed_late', 'missed'])) {
            $dueDate = fake()->dateTimeBetween('-30 days', '-1 day');
        }
        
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
            'owner_id' => User::factory(),
            'title' => fake()->sentence(6),
            'description' => fake()->boolean(70) ? fake()->paragraph() : null,
            'commitment_type' => fake()->randomElement(['delivery', 'support', 'meeting', 'documentation', 'review', 'custom']),
            'due_date' => $dueDate,
            'completed_at' => in_array($status, ['completed_on_time', 'completed_late']) 
                ? fake()->dateTimeBetween($dueDate, 'now') 
                : null,
            'status' => $status,
            'impact_level' => fake()->randomElement(['low', 'medium', 'high']),
            'delay_days' => $status === 'completed_late' ? fake()->numberBetween(1, 15) : 
                          ($status === 'missed' ? fake()->numberBetween(1, 30) : 0),
            'tags' => fake()->boolean(30) ? fake()->words(3) : null,
            'created_by' => User::factory(),
        ];
    }

    /**
     * Indicate that the commitment is pending.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
            'due_date' => fake()->dateTimeBetween('now', '+30 days'),
            'completed_at' => null,
            'delay_days' => 0,
        ]);
    }

    /**
     * Indicate that the commitment is in progress.
     */
    public function inProgress(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'in_progress',
            'due_date' => fake()->dateTimeBetween('now', '+15 days'),
            'completed_at' => null,
            'delay_days' => 0,
        ]);
    }

    /**
     * Indicate that the commitment is completed on time.
     */
    public function completedOnTime(): static
    {
        $dueDate = fake()->dateTimeBetween('-30 days', '-1 day');
        
        return $this->state(fn (array $attributes) => [
            'status' => 'completed_on_time',
            'due_date' => $dueDate,
            'completed_at' => fake()->dateTimeBetween($dueDate, $dueDate),
            'delay_days' => 0,
        ]);
    }

    /**
     * Indicate that the commitment is completed late.
     */
    public function completedLate(): static
    {
        $dueDate = fake()->dateTimeBetween('-60 days', '-10 days');
        $delayDays = fake()->numberBetween(1, 15);
        
        return $this->state(fn (array $attributes) => [
            'status' => 'completed_late',
            'due_date' => $dueDate,
            'completed_at' => (clone $dueDate)->modify("+{$delayDays} days"),
            'delay_days' => $delayDays,
        ]);
    }

    /**
     * Indicate that the commitment is missed.
     */
    public function missed(): static
    {
        $dueDate = fake()->dateTimeBetween('-30 days', '-1 day');
        
        return $this->state(fn (array $attributes) => [
            'status' => 'missed',
            'due_date' => $dueDate,
            'completed_at' => null,
            'delay_days' => now()->diffInDays($dueDate),
        ]);
    }

    /**
     * Indicate that the commitment is overdue.
     */
    public function overdue(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
            'due_date' => fake()->dateTimeBetween('-15 days', '-1 day'),
            'completed_at' => null,
        ]);
    }

    /**
     * Indicate that the commitment is due soon.
     */
    public function dueSoon(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'in_progress',
            'due_date' => fake()->dateTimeBetween('now', '+3 days'),
            'completed_at' => null,
            'delay_days' => 0,
        ]);
    }
}
