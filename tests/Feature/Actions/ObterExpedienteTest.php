<?php

use App\Actions\Agenda\ObterExpediente;
use App\Models\Barbearia;
use App\Models\DiaFechado;
use App\Models\HorarioFuncionamento;
use Illuminate\Support\Carbon;

beforeEach(function () {
    $this->barbearia = Barbearia::factory()->create();

    HorarioFuncionamento::factory()
        ->count(5)
        ->for($this->barbearia)
        ->sequence(
            [
                'dia_semana' => 1,
                'abre_as' => '09:00:00',
                'fecha_as' => '19:00:00',
            ],
            [
                'dia_semana' => 2,
                'abre_as' => '09:00:00',
                'fecha_as' => '19:00:00',
            ],
            [
                'dia_semana' => 3,
                'abre_as' => '09:00:00',
                'fecha_as' => '19:00:00',
            ],
            [
                'dia_semana' => 4,
                'abre_as' => '09:00:00',
                'fecha_as' => '19:00:00',
            ],
            [
                'dia_semana' => 5,
                'abre_as' => '09:00:00',
                'fecha_as' => '19:00:00',
            ]
        )
        ->create();

    DiaFechado::factory()
        ->count(2)
        ->for($this->barbearia)
        ->sequence(
            [
                'data_inicio' => '2026-11-20',
                'data_fim' => '2026-11-20',
            ],
            [
                'data_inicio' => '2026-12-28',
                'data_fim' => '2027-01-08',
            ]
        )
        ->create();
});

it('na segunda, 16/11, devolve o horário das 09:00 a 19:00', function () {
    $expediente = ObterExpediente::handle($this->barbearia, Carbon::createFromFormat('d/m/Y', '16/11/2026'));
    
    expect($expediente->horario)->toBe('09:00 - 19:00');
});

it('no domingo, 15/11, devolver null', function () {
    expect(ObterExpediente::handle($this->barbearia, Carbon::createFromFormat('d/m/Y', '15/11/2026')))->toBeNull();
});

it('no feriado de 20/11, devolver null', function () {
    expect(ObterExpediente::handle($this->barbearia, Carbon::createFromFormat('d/m/Y', '20/11/2026')))->toBeNull();
});

it('durante as férias, devolve null', function(string $dia) {
    expect(ObterExpediente::handle($this->barbearia , Carbon::createFromFormat('d/m/Y', $dia)))->toBeNull();
})->with([
    '28/12/2026',
    '05/01/2027',
    '08/01/2027',
]);

it('em 11/01/2027, logo depois das férias, devolve o horário normal', function () {
    $expediente = ObterExpediente::handle($this->barbearia, Carbon::createFromFormat('d/m/Y', '11/01/2027'));

    expect($expediente->horario)->toBe('09:00 - 19:00');
});

it('um fechamento de outra barbearia em 16/11 não fecha esta', function () {
    $barbearia2 = Barbearia::factory()->create();

    DiaFechado::factory()
        ->for($barbearia2)
        ->create([

            'data_inicio' => Carbon::createFromFormat('d/m/Y', '16/11/2026')->format('Y-m-d'),

            'data_fim' => Carbon::createFromFormat('d/m/Y', '16/11/2026')->format('Y-m-d'),
        ]);

    $expediente = ObterExpediente::handle($this->barbearia, Carbon::createFromFormat('d/m/Y', '16/11/2026'));

    expect($expediente->horario)->toBe('09:00 - 19:00');
});
