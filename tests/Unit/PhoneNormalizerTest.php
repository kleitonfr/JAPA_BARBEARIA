<?php

use App\Support\PhoneNormalizer;


it('Verificar normalização de telefone', function (string $input, string $output) {
    $normalizedPhone = PhoneNormalizer::normalize($input);
    expect($normalizedPhone)->toBe($output);
})->with([
    'de acordo com a regra' => ['12999999999', '12999999999'],
    'espaço soltos' => [' 12 99999 9999 ', '12999999999'],
    'com +55 e traço' => ['+55 12-94567-8901', '12945678901'],
    'com +55 e sem espaco' => ['+5512945678901', '12945678901'],
    'com a mascara de telefone' => ['(12) 94567-8901', '12945678901'],
    'uso de numero verificador diferente de 9' => ['12-84567-8901', '12845678901'],
    'bug: 12 dígitos com espaço e traço' => ['12 99999-99991', '129999999991'],
    'letras misturadas' => ['12a94567b8901', '12945678901'],
    'string vazia' => ['', ''],
]);