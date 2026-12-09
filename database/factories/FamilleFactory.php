<?php

namespace Database\Factories;

use App\Models\Famille;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Famille>
 */
class FamilleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'name' => ucfirst($name),
            'slug' => Str::slug($name),
        ];
    }

    public function camping(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Camping',
            'slug' => 'camping',
        ]);
    }
}
