<?php

use App\Actions\Clientes\IdentificarCliente;
use App\Models\Barbearia;
use App\Models\Cliente;

it('cria um cliente novo quando o telefone não existe na barbearia', function () {
    $barbearia = Barbearia::factory()->create();
    Cliente::factory()->for($barbearia)->count(3)->create();

    $cliente = (new IdentificarCliente())->handle($barbearia, 'Novo cliente', '12945678901');

    expect(Cliente::count())->toBe(4)
        ->and($cliente->nome)->toBe('Novo cliente')
        ->and($cliente->telefone)->toBe('12945678901')
        ->and($cliente->barbearia->is($barbearia))->toBeTrue();
});

it('reutiliza o cliente existente quando o telefone já existe', function () {
    $barbearia = Barbearia::factory()->create();
    $existente = Cliente::factory()->for($barbearia)->create();
    Cliente::factory()->for($barbearia)->count(2)->create();

    $cliente = (new IdentificarCliente())->handle($barbearia, 'Outro nome', $existente->telefone);

    expect($cliente->id)->toBe($existente->id)
        ->and(Cliente::count())->toBe(3);
});

it('encontra o cliente mesmo com o telefone digitado em outro formato', function () {
    $barbearia = Barbearia::factory()->create();
    Cliente::factory()->for($barbearia)->count(3)->create();
    $existente = Cliente::factory()->for($barbearia)->create(['telefone' => '+5512945678901']);

    $cliente = (new IdentificarCliente())->handle($barbearia, 'Novo cliente', '(12) 94567-8901');

    expect($cliente->id)->toBe($existente->id)
        ->and(Cliente::count())->toBe(4);
});

it('não reutiliza um cliente de outra barbearia com o mesmo telefone', function () {
    $barbearia = Barbearia::factory()->create();
    $outraBarbearia = Barbearia::factory()->create();
    $clienteDaOutra = Cliente::factory()->for($outraBarbearia)->create(['telefone' => '12945678901']);

    $cliente = (new IdentificarCliente())->handle($barbearia, 'Novo cliente', '12945678901');

    expect($cliente->id)->not->toBe($clienteDaOutra->id)
        ->and($cliente->barbearia->is($barbearia))->toBeTrue()
        ->and($barbearia->clientes()->count())->toBe(1);
});

it('não reutiliza um cliente excluído e cria um novo', function () {
    $barbearia = Barbearia::factory()->create();
    $excluido = Cliente::factory()->for($barbearia)->create(['telefone' => '12945678901']);
    $excluido->delete();

    $cliente = (new IdentificarCliente())->handle($barbearia, 'Novo cliente', '12945678901');

    expect($cliente->id)->not->toBe($excluido->id)
        ->and($cliente->trashed())->toBeFalse()
        ->and($excluido->fresh()->trashed())->toBeTrue()
        ->and(Cliente::withTrashed()->where('telefone', '12945678901')->count())->toBe(2);
});

it('retorna o cliente ativo quando também existe um excluído com o mesmo telefone', function () {
    $barbearia = Barbearia::factory()->create();
    $excluido = Cliente::factory()->for($barbearia)->create(['telefone' => '12945678901']);
    $excluido->delete();
    $ativo = Cliente::factory()->for($barbearia)->create(['telefone' => '12945678901']);

    $cliente = (new IdentificarCliente())->handle($barbearia, 'Novo cliente', '12945678901');

    expect($cliente->id)->toBe($ativo->id);
});

// Decisão: o nome cadastrado é mantido. Quem já é cliente pode digitar um apelido
// ("Zé") no portal público, e isso não deve sobrescrever o cadastro feito pelo barbeiro.
it('mantém o nome cadastrado quando o cliente informa outro nome', function () {
    $barbearia = Barbearia::factory()->create();
    $existente = Cliente::factory()->for($barbearia)->create([
        'nome' => 'José Silva',
        'telefone' => '12945678901',
    ]);

    $cliente = (new IdentificarCliente())->handle($barbearia, 'Zé', '12945678901');

    expect($cliente->id)->toBe($existente->id)
        ->and($cliente->nome)->toBe('José Silva')
        ->and($existente->fresh()->nome)->toBe('José Silva');
});
