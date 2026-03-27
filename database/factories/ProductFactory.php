<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Genera un nombre de producto falso (ej. "Mesa de madera")
            'product_name' => fake()->words(3, true), 
            
            // Genera un párrafo de texto para la descripción
            'product_description' => fake()->paragraph(), 
            
            // Genera un precio con 2 decimales, entre 10 y 1000
            'product_price' => fake()->randomFloat(2, 10, 1000), 
            
            // Genera un número entero entre 0 y 200 para el stock
            'product_stock' => fake()->numberBetween(0, 200), 
            
            // Genera un booleano (true o false) para el estado
            'product_status' => fake()->boolean() 
        ];
    }
}