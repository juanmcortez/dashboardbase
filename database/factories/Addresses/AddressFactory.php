<?php

namespace Database\Factories\Addresses;

use App\Models\Addresses\Address;
use App\Models\Demographics\Demographics;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Address>
 */
class AddressFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'line1' => fake()->streetAddress(),
            'line2' => fake()->optional()->secondaryAddress(),
            'city' => fake()->city(),
            'state' => fake()->state(),
            'postal_code' => fake()->postcode(),
            'country' => fake()->countryCode(),
        ];
    }

    public function forDemographics(Demographics $demographics): static
    {
        return $this->state(fn (array $attributes) => [
            'demographics_id' => $demographics->id,
        ]);
    }
}
