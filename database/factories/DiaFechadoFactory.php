<?php

namespace Database\Factories;

use App\Models\DiaFechado;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DiaFechado>
 */
class DiaFechadoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $inicio = $this->faker->date();

        return [
            'data_inicio' => $inicio,
            'data_fim' => $this->faker->dateTimeBetween($inicio, '+1 year')->format('Y-m-d'),
            'motivo' => $this->faker->sentence(),
        ];
    }
}
