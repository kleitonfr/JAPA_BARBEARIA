<?php

it('Verificar normalização de telefone', function (string $entrada, string $esperado) {
    $normalizedPhone = App\Support\PhoneNormalizer::normalize($entrada);
    expect($normalizedPhone)->toBe($esperado);
})->with([
    'de acordo com a regra' => ['12999999999', '12999999999'],
    'com +55 e traço' => ['+55 12-94567-8901', '12945678901'],
    'com a mascara de telefone' => ['(12) 94567-8901', '12945678901'],
    'sem +55 e traço' => ['12-84567-8901', '12845678901'],
    'caso em branco' => ['', ''],
]);