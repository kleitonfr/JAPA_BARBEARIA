<?php

use App\Models\Barbearia;
use App\Models\Cliente;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('Verificar se o uuid do ciente é um UUID válido', function() {
    $cliente = Cliente::factory()->create();

    $this->assertDatabaseHas('clientes', [
        'uuid' => $cliente->uuid,
    ]);

    expect($cliente->uuid)->toBeUuid();
});

it('O telefone é salvo normalizado', function() {
    $cliente = Cliente::factory()->create([
        'telefone' => '(12) 94567-8901',
    ]);

    expect($cliente->telefone)->toBe('12945678901');
});

it('O cliente->barbearia retorna a barbearia associada ao cliente', function() {
    $cliente = Cliente::factory()->create();

    expect($cliente->barbearia)->toBeInstanceOf(Barbearia::class);
});

it('Uma barbearia pode ter vários clientes', function() {
    $barbearia = Barbearia::factory()->create();
    $clientes = Cliente::factory()->count(3)->create([
        'barbearia_id' => $barbearia->id,
    ]);

    expect($barbearia->clientes)->toHaveCount(3);
});

it('Mesmo telefone na mesma barbearia não é permitido', function() {
    $barbearia = Barbearia::factory()->create();
    $telefone = '12945678901';

    Cliente::factory()->create([
        'barbearia_id' => $barbearia->id,
        'telefone' => $telefone,
    ]);

    expect(fn () => Cliente::factory()->create([
        'barbearia_id' => $barbearia->id,
        'telefone' => $telefone,
    ]))->toThrow(QueryException::class);
});

it('Mesmo telefone em barbearias diferentes é permitido', function() {
    $barbearia1 = Barbearia::factory()->create();
    $barbearia2 = Barbearia::factory()->create();
    $telefone = '12945678901';

    Cliente::factory()->create([
        'barbearia_id' => $barbearia1->id,
        'telefone' => $telefone,
    ]);

    expect(fn () => Cliente::factory()->create([
        'barbearia_id' => $barbearia2->id,
        'telefone' => $telefone,
    ]))->not()->toThrow(QueryException::class);
});