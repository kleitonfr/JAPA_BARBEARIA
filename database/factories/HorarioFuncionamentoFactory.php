<?php

namespace Database\Factories;

use App\Models\HorarioFuncionamento;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<HorarioFuncionamento>
 */
class HorarioFuncionamentoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $abreAs = $this->faker->randomElement([
            '09:00:00',
            '10:00:00',
            '11:00:00',
            '12:00:00',
            '13:00:00',
            '14:00:00',
            '15:00:00',
            '16:00:00',
        ]);

        $fechaAs = $this->faker->time('H:i:s', '23:59:59');

        while ($fechaAs <= $abreAs) {
            $fechaAs = $this->faker->time('H:i:s', '23:59:59');
        }

        return [
            'dia_semana' => 1, // se eu não passar o dia ao criar a factory, eu garanto que ele falhe. 
            'abre_as' => $abreAs,
            'fecha_as' => $fechaAs,
        ];
    }
}
