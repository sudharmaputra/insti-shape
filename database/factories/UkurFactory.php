<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Kategori;
use App\Models\Ukur;
use App\Models\User;

class UkurFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Ukur::class;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        $tinggi = $this->faker->numberBetween(150, 190);
        $berat = $this->faker->numberBetween(45, 90);
        $bmi = round($berat / (($tinggi / 100) ** 2), 1);

        return [
            'user_id' => 1,
            'kategori_id' => 1,
            'bmi' => $bmi,
            'tinggi' => $tinggi,
            'berat' => $berat,
            'sistolik' => $this->faker->numberBetween(100, 140),
            'diastolik' => $this->faker->numberBetween(60, 90),
        ];
    }
}
