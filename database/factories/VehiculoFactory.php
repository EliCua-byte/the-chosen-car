<?php

namespace Database\Factories;

use App\Models\Modelo;
use App\Models\Usuario;
use App\Models\Vehiculo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vehiculo>
 */
class VehiculoFactory extends Factory
{
    protected $model = Vehiculo::class;

    public function definition(): array
    {
        return [
            'VendedorID' => Usuario::factory(),
            'ModeloID' => Modelo::factory(),
            'Anio' => fake()->numberBetween(2005, 2026),
            'VIN' => strtoupper(fake()->bothify('??#??#??#??#?????')),
            'Kilometraje' => fake()->numberBetween(0, 180000),
            'Color' => fake()->safeColorName(),
            'Transmision' => fake()->randomElement(['manual', 'automatica']),
            'Combustible' => fake()->randomElement(['gasolina', 'diesel', 'hibrido', 'electrico']),
            'Precio' => fake()->randomFloat(2, 45000, 950000),
            'Descripcion' => fake()->paragraph(),
            'Estado' => 'registrado',
            'FechaRegistro' => now(),
        ];
    }

    public function publicado(): static
    {
        return $this->state(fn (array $attributes) => [
            'Estado' => 'publicado',
        ]);
    }
}
