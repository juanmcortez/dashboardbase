<?php

namespace Database\Factories\Settings;

use App\Models\Settings\AppSetting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AppSetting>
 */
class AppSettingFactory extends Factory
{
    protected $model = AppSetting::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'key' => fake()->unique()->slug(2),
            'value' => fake()->word(),
            'type' => 'string',
            'is_overridable' => true,
            'description' => fake()->optional()->sentence(),
        ];
    }

    public function notOverridable(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_overridable' => false,
        ]);
    }

    public function typed(string $type, mixed $value): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => $type,
            'value' => match ($type) {
                'bool' => $value ? '1' : '0',
                'json' => is_string($value) ? $value : json_encode($value),
                default => (string) $value,
            },
        ]);
    }
}
