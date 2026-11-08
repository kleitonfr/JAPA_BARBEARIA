<?php

namespace Database\Factories;

use App\Models\Barbearia;
use App\Models\Cliente;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Cliente>
 */
class ClienteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nome' => $this->faker->name(),
            'barbearia_id' => Barbearia::factory(),
            'telefone' => $this->faker->unique()->numerify('129########'),
            'ultima_visita' => null,
        ];
    }
}
