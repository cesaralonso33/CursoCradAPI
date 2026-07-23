<?php

namespace Database\Factories;

use App\Models\Asistente;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Asistente>
 */
class AsistenteFactory extends Factory
{
    protected $model = Asistente::class;

    public function definition(): array
    {
        return [
            'nombre' => fake()->name(),
            'telefono' => fake()->optional()->phoneNumber(),
            'email' => fake()->unique()->safeEmail(),
        ];
    }
}
