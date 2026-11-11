<?php

use App\Models\Barbearia;
use App\Models\Servico;

it('Um serviço pertence a uma barbearia e uma barbearia tem vários serviços', function () {
    $barbearia = Barbearia::factory()->create();
    $servico1 = Servico::factory()->for($barbearia)->create();
    $servico2 = Servico::factory()->for($barbearia)->create();

    expect($servico1->barbearia->is($barbearia))->toBeTrue();
    expect($servico2->barbearia->is($barbearia))->toBeTrue();
});

it('Um serviço novo nasce ativo verificado no objeto retornado pelo create(), sem fresh()', function () {
    $barbearia = Barbearia::factory()->create();
    $servico = Servico::factory()->for($barbearia)->create();

     expect($servico->ativo)->toBeTrue();
});

it('O escopo ativo retorna apenas os serviços ativos', function () {
    $barbearia = Barbearia::factory()->create();
    Servico::factory()->for($barbearia)->count(3)->create();
    Servico::factory()->for($barbearia)->create(['ativo' => false]);

    expect(Servico::retornaAtivos())->count()->toBe(3);
});

it('Não retorna serviços ativos de outras barbearias', function () {
    $barbearia1 = Barbearia::factory()->create();
    $barbearia2 = Barbearia::factory()->create();
    Servico::factory()->for($barbearia1)->count(3)->create();
    Servico::factory()->for($barbearia2)->create();

    expect($barbearia1->servicos()->retornaAtivos())->count()->toBe(3);
});

it('duracao_minutos e preco_centavos voltam como inteiros(casts)', function () {
    $barbearia = Barbearia::factory()->create();
    $servico = Servico::factory()->for($barbearia)->create();

    expect($servico->duracao_minutos)->toBeInt();
    expect($servico->preco_centavos)->toBeInt();
});

it('O atributo preco_formatado exibe o preco em reais', function (int $centavos, string $precoEmReais) {
    $barbearia = Barbearia::factory()->create();
    $servico =Servico::factory()->for($barbearia)->create([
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