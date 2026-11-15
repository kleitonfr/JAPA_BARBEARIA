<?php

use App\Models\Barbearia;
use App\Models\HorarioFuncionamento;
use Illuminate\Database\UniqueConstraintViolationException;

it('não permite dois horários no mesmo dia da semana para a mesma barbearia', function () {
    $barbearia = Barbearia::factory()->create();

    HorarioFuncionamento::factory()->for($barbearia)->create([
        'dia_semana' => 1,
        'abre_as' => '10:00:00',
        'fecha_as' => '12:00:00',
    ]);

    expect(fn () => HorarioFuncionamento::factory()->for($barbearia)->create([
        'dia_semana' => 1,
        'abre_as' => '10:00:00',
        'fecha_as' => '12:00:00',
    ]))->toThrow(UniqueConstraintViolationException::class);
});

it('permite o mesmo dia da semana em barbearias diferentes', function () {
    $barbearia1 = Barbearia::factory()->create();
    $barbearia2 = Barbearia::factory()->create();

    HorarioFuncionamento::factory()->for($barbearia1)->create([
        'dia_semana' => 1,
        'abre_as' => '10:00:00',
        'fecha_as' => '12:00:00',
    ]);

    HorarioFuncionamento::factory()->for($barbearia2)->create([
        'dia_semana' => 1,
        'abre_as' => '10:00:00',
        'fecha_as' => '12:00:00',
    ]);

    expect(HorarioFuncionamento::where('dia_semana', 1)->count())->toBe(2);
});
