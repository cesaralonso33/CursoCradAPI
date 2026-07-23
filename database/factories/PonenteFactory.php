<?php

namespace Database\Factories;

use App\Models\Ponente;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ponente>
 */
class PonenteFactory extends Factory
{
    protected $model = Ponente::class;

    public function definition(): array
    {
        return [
            'nombre' => fake()->name(),
            'biografia' => fake()->paragraph(2),
            'especialidad' => fake()->randomElement([
                'Inteligencia Artificial',
                'Desarrollo Web',
                'Ciberseguridad',
                'Big Data',
                'Diseño UX',
                'Cloud Computing',
            ]),
            'email' => fake()->unique()->safeEmail(),
        ];
    }
}
