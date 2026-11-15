<?php

namespace Database\Factories;

use App\Models\Barbearia;
use App\Models\Servico;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Servico>
 */
class ServicoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'barbearia_id' => Barbearia::factory(),
            'nome' => $this->faker->randomElement(['Corte', 'Barba', 'Corte + Barba', 'Sobrancelha']),
            'descricao' => $this->faker->text(),
            'duracao_minutos' => $this->faker->randomElement([15, 30, 45, 60]),
            'preco_centavos' => $this->faker->numberBetween(2000, 15000),
        ];
    }
}
