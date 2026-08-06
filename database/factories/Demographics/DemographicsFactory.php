<?php

namespace Database\Factories\Demographics;

use App\Models\Demographics\Demographics;
use App\Models\Users\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Demographics>
 */
class DemographicsFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'birthdate' => fake()->date(),
            'middle_name' => fake()->optional()->firstName(),
            'gender' => fake()->optional()->randomElement(['male', 'female', 'other']),
            'education_level' => fake()->optional()->randomElement(['high_school', 'bachelor', 'master', 'doctorate']),
        ];
    }

    public function forUser(User $user): static
    {
        return $this->state(fn (array $attributes) => [
            'demographicable_id' => $user->id,
            'demographicable_type' => $user::class,
        ]);
    }

    public function blank(): static
    {
        return $this->state(fn (array $attributes) => [
            'first_name' => null,
            'last_name' => null,
            'birthdate' => null,
            'middle_name' => null,
            'social_security' => null,
            'gender' => null,
            'education_level' => null,
            'avatar' => null,
        ]);
    }
}
