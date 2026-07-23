<?php

namespace Database\Factories;

use App\Models\Evento;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Evento>
 */
class EventoFactory extends Factory
{
    protected $model = Evento::class;

    public function definition(): array
    {
        return [
            'titulo' => fake()->sentence(4),
            'descripcion' => fake()->paragraph(),
            'fecha_hora' => fake()->dateTimeBetween('now', '+1 month'),
            'lugar' => fake()->city() . ', ' . fake()->country(),
        ];
    }
}
