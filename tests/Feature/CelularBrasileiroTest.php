<?php

use App\Rules\CelularBrasileiro;
use Illuminate\Support\Facades\Validator;

it('Aceita números de celulares válidos', function (string $input, string $output) {
    $isBrazilian = Validator::make(['phone' => $input], ['phone' => [new CelularBrasileiro()]]);
    expect($isBrazilian->passes())->toBeTrue($output);
})->with([
    'de acordo com a regra' => ['12999999999', '12999999999'],
    'com +55 e traço' => ['+55 12-94567-8901', '12945678901'],
    'com DDD e espaco' => ['(12) 94567-8901', '12945678901'],
    'com +55 e sem espaco' => ['+5512945678901', '12945678901'],
]);

it('Rejeita números de celulares inválidos', function (string $input) {
    $isBrazilian = Validator::make(['phone' => $input], ['phone' => [new CelularBrasileiro()]]);
    expect($isBrazilian->fails())->toBeTrue();
})->with([
    'menos de 11 dígitos' => ['1299999999'],
    'mais de 11 dígitos' => ['129999999999'],
    'terceiro digito diferente de 9' => ['12888888888'],
    'não é um número' => ['abcdefghijk'],
    'DDD começando com zero' => ['01293456789'],
]);

// Comportamento intencional: o Laravel não executa regras não-implícitas em string vazia.
// A obrigatoriedade do campo é responsabilidade de `required`, não desta Rule.
it('Aceita string vazia, pois a obrigatoriedade é responsabilidade do required', function () {
    $validator = Validator::make(['phone' => ''], ['phone' => [new CelularBrasileiro()]]);
    expect($validator->passes())->toBeTrue();
});