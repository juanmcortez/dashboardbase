<?php

namespace Database\Factories\ActionLogs;

use App\Models\ActionLogs\ActionLog;
use App\Models\Demographics\Demographics;
use App\Models\Users\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ActionLog>
 */
class ActionLogFactory extends Factory
{
    protected $model = ActionLog::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'actor_id' => User::factory(),
            'action' => fake()->randomElement(['demographics.updated', 'profile.updated', 'settings.updated']),
            'subject_type' => Demographics::class,
            'subject_id' => Demographics::factory(),
            'properties' => ['field' => fake()->word()],
            'ip_address' => fake()->ipv4(),
            'user_agent' => fake()->userAgent(),
            'created_at' => now(),
        ];
    }

    public function forActor(?User $user): static
    {
        return $this->state(fn (array $attributes) => [
            'actor_id' => $user?->id,
        ]);
    }
}
