<?php

it('não permite dois horários no mesmo dia da semana para a mesma barbearia', function () {
    $barbearia = Barbearia::factory()->create();
    
    HorarioFuncionamento::factory()->for($barbearia)->create([
        'dia_semana' => 'segunda-feira',
        'horario' => '10:00 - 12:00',
    ]);
    
    expect(fn () => HorarioFuncionamento::factory()->for($barbearia)->create(['dia_semana' => 'segunda-feira', 'horario' => '10:00 - 12:00']))->toThrow(UniqueConstraintViolationException::class);
});

it('permite o mesmo dia da semana em barbearias diferentes', function () {
    $barbearia1 = Barbearia::factory()->create();
    $barbearia2 = Barbearia::factory()->create();
    
    HorarioFuncionamento::factory()->for($barbearia1)->create([
        'dia_semana' => 'segunda-feira',
        'horario' => '10:00 - 12:00',
    ]);
    
    HorarioFuncionamento::factory()->for($barbearia2)->create([
        'dia_semana' => 'segunda-feira',
        'horario' => '10:00 - 12:00',
    ]);
    
    expect(HorarioFuncionamento::where('dia_semana', 'segunda-feira')->count())->toBe(2);
});

