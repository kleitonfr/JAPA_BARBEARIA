<?php

use App\Rules\CelularBrasileiro;
use Illuminate\Support\Facades\Validator;

it('Aceita números de celulares válidos', function (string $input) {
    $isBrazilian = Validator::make(['phone' => $input], ['phone' => [new CelularBrasileiro()]]);
    expect($isBrazilian->passes())->toBeTrue();
})->with([
    'de acordo com a regra' => ['12999999999'],
]);

it('Rejeita números de celulares inválidos', function (string $input) {
    $isBrazilian = Validator::make(['phone' => $input], ['phone' => ['required', new CelularBrasileiro()]]);
    expect($isBrazilian->fails())->toBeTrue();
})->with([
    'menos de 11 dígitos' => ['1299999999'],
    'mais de 11 dígitos' => ['129999999999'],
    'terceiro digito diferente de 9' => ['12888888888'],
    'não é um número' => ['abcdefghijk'],
    'número vazio' => [''],
    'DDD começando com zero' => ['01293456789'],
]);