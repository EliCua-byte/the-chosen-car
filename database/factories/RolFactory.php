<?php

namespace Database\Factories;

use App\Models\Rol;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Rol>
 */
class RolFactory extends Factory
{
    protected $model = Rol::class;

    public function definition(): array
    {
        return [
            'Nombre' => fake()->unique()->randomElement(['admin', 'vendedor', 'comprador', 'mecanico']),
            'Descripcion' => fake()->sentence(6),
        ];
    }
}
