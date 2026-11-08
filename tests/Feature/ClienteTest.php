<?php

use App\Models\Barbearia;
use App\Models\Cliente;
use App\Rules\CelularBrasileiro;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\Validator;

it('gera um UUID como identificador do cliente', function () {
    $cliente = Cliente::factory()->create();

    expect($cliente->fresh()->id)->toBeUuid();
});

it('normaliza o telefone antes de gravar no banco', function () {
    $cliente = Cliente::factory()->create([
        'telefone' => '+55 (12) 94567-8901',
    ]);

    expect($cliente->fresh()->telefone)->toBe('12945678901');
});

it('preenche a data de cadastro automaticamente', function () {
    $cliente = Cliente::factory()->create();

    expect($cliente->fresh()->created_at)->not->toBeNull();
});

it('gera telefones que passam na regra CelularBrasileiro', function () {
    Cliente::factory()->count(30)->make()->each(function ($cliente) {
        $validator = Validator::make(
            ['telefone' => $cliente->telefone],  //dados a serem validados
            ['telefone' => [new CelularBrasileiro()]], //regras de validação
        );

        expect($validator->passes())->toBeTrue();
    });
});

it('associa o cliente à barbearia informada', function () {
    $barbearia = Barbearia::factory()->create();

    $cliente = Cliente::factory()->for($barbearia)->create();

    expect($cliente->barbearia->is($barbearia))->toBeTrue();
});

it('permite que uma barbearia tenha vários clientes', function () {
    $barbearia = Barbearia::factory()->create();

    Cliente::factory()->count(3)->for($barbearia)->create();

    expect($barbearia->clientes)->toHaveCount(3);
});

it('não permite o mesmo telefone na mesma barbearia', function () {
    $barbearia = Barbearia::factory()->create();
    $telefone = '12945678901';

    Cliente::factory()->for($barbearia)->create(['telefone' => $telefone]);

    expect(fn () => Cliente::factory()->for($barbearia)->create(['telefone' => $telefone]))
        ->toThrow(UniqueConstraintViolationException::class);
});

it('permite o mesmo telefone em barbearias diferentes', function () {
    $barbearia1 = Barbearia::factory()->create();
    $barbearia2 = Barbearia::factory()->create();
    $telefone = '12945678901';

    Cliente::factory()->for($barbearia1)->create(['telefone' => $telefone]);
    Cliente::factory()->for($barbearia2)->create(['telefone' => $telefone]);

    expect(Cliente::where('telefone', $telefone)->count())->toBe(2);
});

it('permite registro de cliente com telefone igual a conta softdeletada', function () {
    $barbearia = Barbearia::factory()->create();
    $telefone = '12945678901';

    $cliente1 = Cliente::factory()->for($barbearia)->create(['telefone' => $telefone]);
    $cliente1->delete();

    expect(fn () => Cliente::factory()->for($barbearia)->create(['telefone' => $telefone]))
        ->not->toThrow(UniqueConstraintViolationException::class);
});

it('não permite o "restore" de um cliente softdeletado com telefone igual a de um cliente ativo', function () {
    $barbearia = Barbearia::factory()->create();
    $telefone = '12945678901';

    $cliente1 = Cliente::factory()->for($barbearia)->create(['telefone' => $telefone]);
    $cliente1->delete();
    

    Cliente::factory()->for($barbearia)->create(['telefone' => $telefone]);    

    expect(fn () => $cliente1->restore())->toThrow(UniqueConstraintViolationException::class);
});

