<?php

use App\Models\Barbearia;
use App\Models\Servico;

it('um serviço pertence a uma barbearia e uma barbearia tem vários serviços', function () {
    $barbearia = Barbearia::factory()->create();
    $servico1 = Servico::factory()->for($barbearia)->create();
    $servico2 = Servico::factory()->for($barbearia)->create();

    expect($servico1->barbearia->is($barbearia))->toBeTrue();
    expect($servico2->barbearia->is($barbearia))->toBeTrue();
    expect($barbearia->servicos()->count())->toBe(2);
});

it('nasce ativo quando o status não é informado', function () {
    $barbearia = Barbearia::factory()->create();
    $servico = Servico::factory()->for($barbearia)->create();

    expect($servico->ativo)->toBeTrue();
});

it('o escopo ativo retorna apenas os serviços ativos', function () {
    $barbearia = Barbearia::factory()->create();
    Servico::factory()->for($barbearia)->count(3)->create();
    Servico::factory()->for($barbearia)->create(['ativo' => false]);

    expect(Servico::retornaAtivos())->count()->toBe(3);
});

it('não retorna serviços ativos de outras barbearias', function () {
    $barbearia1 = Barbearia::factory()->create();
    $barbearia2 = Barbearia::factory()->create();
    $servicoBarbearia1 = Servico::factory()->for($barbearia1)->count(3)->create();

    $servicoBarbearia1[0]->update(['ativo' => false]);

    Servico::factory()->for($barbearia2)->create();

    expect($barbearia1->servicos()->retornaAtivos())->count()->toBe(2);
});

it('duracao_minutos e preco_centavos voltam como inteiros(casts)', function () {
    $barbearia = Barbearia::factory()->create();
    $servico = Servico::factory()->for($barbearia)->create([
        'duracao_minutos' => '30',
        'preco_centavos' => '500',
    ]);

    expect($servico->duracao_minutos)->toBe(30);
    expect($servico->preco_centavos)->toBe(500);
});

it('o atributo preco_formatado exibe o preco em reais', function (int $centavos, string $precoEmReais) {
    $barbearia = Barbearia::factory()->create();
    $servico = Servico::factory()->for($barbearia)->create([
        'preco_centavos' => $centavos,
    ]);

    expect($servico->preco_formatado)->toBe($precoEmReais);
})
    ->with([
        [4000, 'R$ 40,00'],
        [4550, 'R$ 45,50'],
        [100000, 'R$ 1.000,00'],
        [5, 'R$ 0,05'],
    ]);

it('cria serviço sem um campo no fillable', function () {
    $barbearia = Barbearia::factory()->create();

    $servico = $barbearia->servicos()->create([
        'nome' => 'Corte',
        'descricao' => 'Tesoura e máquina',
        'duracao_minutos' => 30,
        'preco_centavos' => 4000,
    ]);

    expect($servico->fresh()->descricao)->toBe('Tesoura e máquina');
});