<?php

namespace Database\Factories;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Producto>
 */
class ProductoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'categoria_id' => Categoria::factory(),
            'nombre'       => fake()->words(3, true),
            'descripcion'  => fake()->sentence(),
            'precio'       => fake()->randomFloat(2, 1, 500),
            'stock'        => fake()->numberBetween(0, 100),
        ];
    }
}
