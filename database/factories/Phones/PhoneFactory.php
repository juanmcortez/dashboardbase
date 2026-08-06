<?php

namespace Database\Factories\Phones;

use App\Models\Demographics\Demographics;
use App\Models\Phones\Phone;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Phone>
 */
class PhoneFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'country_code' => '+1',
            'number' => fake()->numerify('##########'),
            'type' => fake()->randomElement(['mobile', 'home', 'work']),
        ];
    }

    public function forDemographics(Demographics $demographics): static
    {
        return $this->state(fn (array $attributes) => [
            'demographics_id' => $demographics->id,
        ]);
    }
}
