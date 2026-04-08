<?php

namespace Database\Factories;

use App\Models\Motorcycle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Motorcycle>
 */
class MotorcycleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $brands = ['Yamaha', 'Honda', 'Kawasaki', 'Suzuki', 'Ducati', 'BMW'];
        
        $models = [
            'R15', 'MT-07', 'CBR150R', 'Ninja 400', 
            'GSX-R600', 'Panigale V4', 'S1000RR'
        ];

        $colors = ['Red', 'Black', 'Blue', 'White', 'Gray'];

        return [
            'brand' => $this->faker->randomElement($brands),
            'model' => $this->faker->randomElement($models),
            'year' => $this->faker->numberBetween(2015, 2024),
            'price' => $this->faker->numberBetween(80000, 1200000),
            'engine_size' => $this->faker->randomElement(['150cc', '300cc', '400cc', '600cc', '1000cc']),
            'color' => $this->faker->randomElement($colors),
            'mileage' => $this->faker->optional()->numberBetween(0, 50000),
            'description' => $this->faker->sentence(12),
            
            // AUTO IMAGE
            'image' => 'https://picsum.photos/seed/' . $this->faker->unique()->numberBetween(1, 1000) . '/400/200',
            
            'is_featured' => $this->faker->boolean(30),
            'is_available' => $this->faker->boolean(80),
        ];
    }
}