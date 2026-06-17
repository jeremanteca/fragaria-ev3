<?php

namespace Database\Factories;

use App\Models\Resena;
use Illuminate\Database\Eloquent\Factories\Factory;

use App\Models\User;
use App\Models\Perfume;

/**
 * @extends Factory<Resena>
 */
class ResenaFactory extends Factory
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
            'perfume_id' => Perfume::factory(),
            'calificacion' => fake()->numberBetween(1, 5),
            'comentario' => fake()->paragraph(),
            'duracion' => fake()->numberBetween(4, 12),
            'proyeccion' => fake()->randomElement(['Leve', 'Moderado', 'Intenso']),
        ];
    }
}
