<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Makanan;

class MakananFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Makanan::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'nama' => fake()->word(),
            'kalori' => fake()->word(),
            'protein' => fake()->word(),
            'lemak' => fake()->word(),
            'karbohidrat' => fake()->word(),
        ];
    }
}
