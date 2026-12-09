<?php

namespace Database\Factories;

use App\Models\Famille;
use App\Models\Materiel;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Materiel>
 */
class MaterielFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'famille_id' => Famille::factory(),
            'nom' => fake()->words(3, true),
            'description' => fake()->paragraph(),
            'prix_par_jour' => fake()->numberBetween(5, 80),
            'quantite' => fake()->numberBetween(1, 20),
            'date_achat' => fake()->date(),
            'disponible' => fake()->boolean(),
        ];
    }

    public function disponible(): static
    {
        return $this->state(fn (array $attributes) => [
            'disponible' => true,
        ]);
    }
}
