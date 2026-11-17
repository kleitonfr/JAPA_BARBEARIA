<?php

beforeEach(function () {
    $this->barbearia = Barbearia::factory()->create();

    BloqueioRecorrente::factory()
    ->for($this->barbearia)
    ->count(5)
    ->sequence([
        'dia_semana' => 1,
        'horario_inicio' => '12:00',    
        'horario_fim' => '13:00',
    ],
    [
        'dia_semana' => 2,
        'horario_inicio' => '14:00',    
        'horario_fim' => '15:00',
    ],
    [
        'dia_semana' => 3,
        'horario_inicio' => '12:00',    
        'horario_fim' => '13:00',
    ],
    [
        'dia_semana' => 4,
        'horario_inicio' => '12:00',    
        'horario_fim' => '13:00',
    ],
    [
        'dia_semana' => 5,
        'horario_inicio' => '12:00',    
        'horario_fim' => '13:00',
    ])
    ->create();


    BloqueioPontual::factory()
    ->for($this->barbearia)
    ->count(3)
    ->sequence([
        
        'inicio' => '2026-11-16 15:00:00',    
        'fim' => '2026-11-16 17:00:00',
    ],
    [
        'inicio' => '2026-11-16 14:00:00',    
        'fim' => '2026-11-18 12:00:00',
    ],
    [
        'inicio' => '2026-11-17 10:00:00',    
        'fim' => '2026-11-17 13:00:00',
    ],
    [
        'inicio' => '2026-11-18 16:00:00',    
        'fim' => '2026-11-18 16:30:00',
    ])
    ->create();
});


it('o almoço recorrente de segunda (12:00 às 13:00) aparece na segunda, 16/11, como 16/11 12:00 até 16/11 13:00', function () {
    expect(ObterBloqueio::handle($this->barbearia, '2026-11-16'))->toBe('16/11 12:00 até 16/11 13:00',);
});

it('o almoço de segunda não aparece na terça, 17/11', function () {
    $almocoSegunda = ObterBloqueio::handle($this->barbearia, '2026-11-16');
    $almocoTerca = ObterBloqueio::handle($this->barbearia, '2026-11-17');

    expect($almocoSegunda)->not->toBe($almocoTerca);
});

it('o bloqueio pontual de 16/11, das 15:00 às 17:00, aparece em 16/11 e não aparece em 17/11', function () {
    $bloqueio16 = ObterBloqueio::handle($this->barbearia, '2026-11-16');
    $bloqueio17 = ObterBloqueio::handle($this->barbearia, '2026-11-17');

    expect($bloqueio16)->toBe('16/11 15:00 até 16/11 17:00');
    expect($bloqueio17)->not->toBe('16/11 15:00 até 16/11 17:00');
});

it('um curso de 16/11 14:00 até 18/11 12:00 é recortado ao dia', function ($data, $faixaBloqueada) {
    expect(ObterBloqueio::handle($this->barbearia, $data))->toBe($faixaBloqueada);
})->with(
    [
        ['2026-11-16','16/11 14:00 até 17/11 00:00'],
        ['2026-11-17','17/11 00:00 até 18/11 00:00'],
        ['2026-11-18','18/11 00:00 até 18/11 00:00'],
    ]
);

it('o fim não pertence ao intervalo: um bloqueio que termina  17/11 00:00 não aparece em 17/11', function() {
    expect(ObterBloqueio::handle($this->barbearia, '2026-11-17'))->not->toContain('até 17/11 00:00');
});

it('bloqueios recorrentes e pontuais no mesmo dia voltam juntos, ordenados pelo início', function () {
    expect(ObterBloqueio::handle($this->barbearia, '2026-11-16'))->toBe('16/11 12:00 até 16/11 13:00, 16/11 15:00 até 16/11 17:00');
});

it('os bloqueios de outra barbearia não aparecem', function () {
    $barbearia2 = Barbearia::factory()->create([
        'dia_semana' => 4,
        'horario_inicio' => '14:00',    
        'horario_fim' => '14:30',]);

    expect(ObterBloqueio::handle($this->barbearia, '2026-11-19'))->toBe('19/11 14:00 até 19/11 14:30');
    expect(ObterBloqueio::handle($barbearia2, '2026-11-19'))->toBe('19/11 14:00 até 19/11 14:30');
});