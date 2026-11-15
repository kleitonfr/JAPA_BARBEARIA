<?php

beforeEach(function () {
    $barbearia = Barbearia::factory()->create();

    HorarioFuncionamento::factory()
        ->for($barbearia)
        ->create([
            'dia_semana' => '2', // segunda 16/11
            'hora_abertura' => '09:00',
            'hora_fechamento' => '19:00',
        ]);

    Fechamento::factory()
        ->for($barbearia)
        ->create([
            'data_inicio' => '20/11/2026', //feriado
            'data_fim' => '20/11/2026'
        ], [
           'data_inicio' => '28/12/2026', // férias
           'data_fim' => '08/01/2027'
        ]);
});

it('na segunda, 16/11, devolve o horário das 09:00 a 19:00', function () {
    expect(ObterExpediente::execute($this->barbearia, '16/11/2026'))->toBe('09:00 - 19:00');
});

it('no domingo, 15/11, devolver null', function () {
    expect(ObterExpediente::execute($this->barbearia, '15/11/2026'))->toBeNull();
});

it('no feriado de 20/11, devolver null', function () {
    expect(ObterExpediente::execute($this->barbearia, '20/11/2026'))->toBeNull();
});

it('durante as férias, devolve null', function(string $dia) {
    expect(ObterExpediente::execute($this->barbearia ,$dia))->toBeNull();
})->with([
    '28/12/2026',
    '05/01/2027',
    '08/01/2027',
]);

it('em 11/01/2027, logo depois das férias, devolve o horário normal', function () {
    expect(ObterExpediente::execute($this->barbearia, '11/01/2027'))->toBe('09:00 - 19:00');
});

it('um fechamento de outra barbearia em 16/11 não fecha esta', function () {
    $barbearia2 = Barbearia::factory()->create();

    Fechamento::factory()
        ->for($barbearia2)
        ->create([
            'data_inicio' => '16/11/2026',
            'data_fim' => '16/11/2026'
        ]);

    expect(ObterExpediente::execute($this->barbearia, '16/11/2026'))->toBe('09:00 - 19:00');
});
